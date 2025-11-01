 <?php
// index.php - Single-file NGO website with Programs CRUD + contact/volunteer saving + admin login
// Save this file to C:\xampp\htdocs\naveen\index.php and open http://localhost/naveen/
// Default DB: ngo_db (will be created automatically if not exists)
// Default admin: username: admin  password: admin123
// IMPORTANT: For production change DB creds and admin password, delete install hints.

session_start();

/* ----------------------------- CONFIG ----------------------------- */
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';      // change if your MySQL has a password
$db_name = 'ngo_db';

$site_name = 'Helping Hands'; // shown in header
$admin_default_user = 'admin';
$admin_default_pass = 'admin123'; // change after first login

$messages = []; // user-facing notices
/* ------------------------------------------------------------------ */

/* Create DB + tables if not exist (simple installer inside page) */
$mysqli = new mysqli($db_host, $db_user, '', '');
if ($mysqli->connect_error) {
    die("MySQL connect error: " . $mysqli->connect_error);
}
$mysqli->query("CREATE DATABASE IF NOT EXISTS {$db_name} CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$mysqli->select_db($db_name);

/* create required tables */
$mysqli->query("CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$mysqli->query("CREATE TABLE IF NOT EXISTS programs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  date DATE DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$mysqli->query("CREATE TABLE IF NOT EXISTS volunteers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(40),
  role VARCHAR(80),
  motivation TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$mysqli->query("CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  email VARCHAR(120),
  subject VARCHAR(200),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

/* ensure default admin exists */
$check = $mysqli->prepare("SELECT id FROM admins WHERE username=? LIMIT 1");
$check->bind_param('s', $admin_default_user);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    $hash = password_hash($admin_default_pass, PASSWORD_DEFAULT);
    $ins = $mysqli->prepare("INSERT INTO admins (username,password) VALUES (?,?)");
    $ins->bind_param('ss', $admin_default_user, $hash);
    $ins->execute();
    $ins->close();
}
$check->close();

/* Use $conn as active connection */
$conn = $mysqli;

/* --------------------------- AUTH HANDLING ------------------------ */
// login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'admin_login') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u && $p) {
        $st = $conn->prepare("SELECT id,password FROM admins WHERE username=? LIMIT 1");
        $st->bind_param('s', $u);
        $st->execute();
        $st->store_result();
        if ($st->num_rows === 1) {
            $st->bind_result($aid, $ahash);
            $st->fetch();
            if (password_verify($p, $ahash)) {
                $_SESSION['admin_id'] = $aid;
                $_SESSION['admin_user'] = $u;
                $messages[] = "Welcome admin.";
            } else { $messages[] = "Invalid admin credentials."; }
        } else { $messages[] = "Invalid admin credentials."; }
        $st->close();
    } else { $messages[] = "Enter username & password."; }
}
// logout
if (isset($_GET['admin_logout'])) {
    session_unset();
    session_destroy();
    session_start();
    $messages[] = "Logged out.";
}

/* --------------------------- FORMS HANDLING ------------------------ */
/* Volunteer form (public) */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'volunteer') {
    $name = trim($_POST['vname'] ?? '');
    $email = trim($_POST['vemail'] ?? '');
    $phone = trim($_POST['vphone'] ?? '');
    $role = trim($_POST['vrole'] ?? '');
    $mot = trim($_POST['vmot'] ?? '');
    if ($name && $email) {
        $stmt = $conn->prepare("INSERT INTO volunteers (name,email,phone,role,motivation) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssss', $name, $email, $phone, $role, $mot);
        if ($stmt->execute()) {
            $messages[] = "Volunteer application received. Thank you!";
        } else {
            $messages[] = "Error saving volunteer: " . $conn->error;
        }
        $stmt->close();
    } else {
        $messages[] = "Please enter name and email to apply.";
    }
}

/* Contact form (public) */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'contact') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sub = trim($_POST['subject'] ?? '');
    $msg = trim($_POST['message'] ?? '');
    if ($name && $email && $msg) {
        $stmt = $conn->prepare("INSERT INTO contacts (name,email,subject,message) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $sub, $msg);
        if ($stmt->execute()) {
            $messages[] = "Message sent. Thank you!";
        } else {
            $messages[] = "Error saving message: " . $conn->error;
        }
        $stmt->close();
    } else {
        $messages[] = "Please fill name, email and message.";
    }
}

/* Programs CRUD - admin only */
$admin = isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);

/* Add program */
if ($admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crud_action']) && $_POST['crud_action'] === 'add_program') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $date = $_POST['date'] ?? null;
    if ($title) {
        $stmt = $conn->prepare("INSERT INTO programs (title,description,date) VALUES (?,?,?)");
        $stmt->bind_param('sss', $title, $desc, $date);
        if ($stmt->execute()) {
            $messages[] = "Program added.";
        } else {
            $messages[] = "Error adding program: " . $conn->error;
        }
        $stmt->close();
    } else { $messages[] = "Program title is required."; }
}

/* Edit program */
if ($admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crud_action']) && $_POST['crud_action'] === 'edit_program') {
    $id = intval($_POST['pid'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $date = $_POST['date'] ?: null;
    if ($id && $title) {
        $stmt = $conn->prepare("UPDATE programs SET title=?,description=?,date=? WHERE id=?");
        $stmt->bind_param('sssi', $title, $desc, $date, $id);
        if ($stmt->execute()) {
            $messages[] = "Program updated.";
        } else {
            $messages[] = "Error updating: " . $conn->error;
        }
        $stmt->close();
    } else { $messages[] = "Invalid program data."; }
}

/* Delete program */
if ($admin && isset($_GET['delete_program'])) {
    $did = intval($_GET['delete_program']);
    if ($did) {
        $stmt = $conn->prepare("DELETE FROM programs WHERE id=?");
        $stmt->bind_param('i', $did);
        if ($stmt->execute()) {
            $messages[] = "Program deleted.";
        } else {
            $messages[] = "Error deleting: " . $conn->error;
        }
        $stmt->close();
    }
}

/* ------------------------- FETCH DATA FROM DB ---------------------- */
$programs = [];
$res = $conn->query("SELECT * FROM programs ORDER BY created_at DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) { $programs[] = $r; }
}

/* For admin edit modal, optionally fetch program by id (via ?edit_program=ID) */
$editing_program = null;
if ($admin && isset($_GET['edit_program'])) {
    $eid = intval($_GET['edit_program']);
    if ($eid) {
        $stmt = $conn->prepare("SELECT * FROM programs WHERE id=? LIMIT 1");
        $stmt->bind_param('i', $eid);
        $stmt->execute();
        $result = $stmt->get_result();
        $editing_program = $result->fetch_assoc();
        $stmt->close();
    }
}

/* ----------------------------- HTML BELOW -------------------------- */
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($site_name); ?> — NGO</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --accent:#0b74de;
      --dark:#0b2540;
      --muted:#6b7280;
      --card:#ffffff;
      --bg:linear-gradient(180deg,#f7fbff 0%, #ffffff 100%);
      --maxw:1100px;
    }
    *{box-sizing:border-box}
    body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial; margin:0; background:var(--bg); color:var(--dark); line-height:1.5}
    .container{max-width:var(--maxw); margin:0 auto; padding:28px}

/* NAV */
header{background:transparent; position:sticky; top:0; z-index:40; backdrop-filter:blur(6px)}
.nav-inner{display:flex; align-items:center; justify-content:space-between; gap:16px}
.brand{display:flex; align-items:center; gap:10px}
.logo{width:48px; height:48px; border-radius:10px; background:var(--accent); display:grid; place-items:center; color:#fff; font-weight:700}
nav ul{display:flex; gap:14px; list-style:none; margin:0; padding:0}
nav a{color:var(--dark); text-decoration:none; padding:8px 12px; border-radius:8px}
nav a.cta{background:var(--accent); color:#fff}

/* HERO */
.hero{display:grid; grid-template-columns:1fr 420px; gap:32px; align-items:center; margin-top:28px}
.hero h1{font-size:34px; margin:0 0 10px}
.lead{color:var(--muted); margin-bottom:18px}
.cta-row{display:flex; gap:12px}
.card{background:var(--card); border-radius:14px; padding:18px; box-shadow:0 8px 30px rgba(12,34,60,0.06)}

/* Programs */
.grid-3{display:grid; grid-template-columns:repeat(3,1fr); gap:16px}
.program-card{padding:14px;border-radius:12px;background:linear-gradient(180deg,#ffffff,#f8fbff);box-shadow:0 6px 20px rgba(10,30,60,0.05)}

/* Sections */
section{margin:36px 0}
.section-title{display:flex; align-items:end; gap:12px}
.section-title h2{margin:0}
.muted{color:var(--muted)}

/* Team */
.team-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:16px}
.avatar{width:100%; border-radius:10px; height:180px; object-fit:cover}

/* Events list */
.events{display:flex; flex-direction:column; gap:12px}

/* Footer */
footer{padding:26px 0; text-align:center; color:var(--muted)}

/* Responsive */
@media (max-width:980px){
  .hero{grid-template-columns:1fr;}
  .team-grid{grid-template-columns:repeat(2,1fr)}
  .grid-3{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:520px){
  nav ul{display:none}
  .team-grid{grid-template-columns:1fr}
  .grid-3{grid-template-columns:1fr}
  .logo{width:40px;height:40px}
  .hero h1{font-size:26px}
}

/* Simple form styles */
input, textarea, select{width:100%; padding:10px 12px; border-radius:8px; border:1px solid #e6edf7; outline:none; font-family:inherit}
button{cursor:pointer; border:0; padding:10px 14px; border-radius:10px}
.btn-primary{background:var(--accent); color:#fff}
.btn-outline{background:transparent; border:1px solid #d6e8ff}

/* messages */
.msg {padding:12px;border-radius:10px;margin-bottom:12px}
.msg.info{background:#eef6ff;color:#064a8a;border:1px solid #d4edff}
.msg.success{background:#e6ffef;color:#045a2b;border:1px solid #c8f0db}
.msg.error{background:#fff1f0;color:#7a1b1b;border:1px solid #f8d7da}

/* admin badge */
.admin-badge{font-size:12px;color:#fff;background:#0b74de;padding:6px 8px;border-radius:8px}

/* small table for admin list */
.table{width:100%;border-collapse:collapse;margin-top:8px}
.table th,.table td{padding:8px;border:1px solid #eef6ff;text-align:left}
.table th{background:#f1f8ff}

/* modal */
.modal{position:fixed;left:0;top:0;width:100%;height:100%;display:none;align-items:center;justify-content:center;background:rgba(8,16,30,0.45);z-index:201}
.modal .box{width:100%;max-width:720px;background:#fff;padding:18px;border-radius:12px;box-shadow:0 10px 40px rgba(2,12,34,0.4)}
.modal.show{display:flex}

/* tiny helpers */
.row{display:flex;gap:12px}
.flex-end{display:flex;justify-content:flex-end}
.kv{font-size:13px;color:var(--muted)}
.center{text-align:center}
  </style>
</head>
<body>
  <header>
    <div class="container nav-inner">
      <div class="brand">
        <div class="logo">HH</div>
        <div>
          <div style="font-weight:700"><?php echo htmlspecialchars($site_name); ?></div>
          <div style="font-size:12px;color:var(--muted)">Non-profit • Community service</div>
        </div>
      </div>
      <nav>
        <ul>
          <li><a href="#about">About</a></li>
          <li><a href="#programs">Programs</a></li>
          <li><a href="#events">Events</a></li>
          <li><a href="#team">Team</a></li>
          <li><a class="cta" href="#donate">Donate</a></li>
          <li style="margin-left:10px">
            <?php if ($admin): ?>
              <a href="?admin_logout=1" class="admin-badge">Admin</a>
            <?php else: ?>
              <a href="#" onclick="openAdminModal()">Admin</a>
            <?php endif; ?>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php foreach($messages as $m): ?>
      <div class="msg info"><?php echo htmlspecialchars($m); ?></div>
    <?php endforeach; ?>

    <section class="hero">
      <div>
        <h1>We empower communities — one program at a time</h1>
        <p class="lead">Helping Hands is a community-focused NGO working on education, health camps, and sustainable livelihood programs. We work with local partners to create lasting impact.</p>
        <div class="cta-row">
          <a class="card btn-primary" href="#volunteer" style="display:inline-block">Become a Volunteer</a>
          <a class="card btn-outline" href="#programs" style="display:inline-block">Our Programs</a>
        </div>
        <div style="margin-top:20px; display:flex; gap:12px;">
          <div class="card" style="flex:1">
            <strong>Active projects</strong>
            <div class="muted" style="font-size:13px">Mobile health camps • Adult literacy • Skill training</div>
          </div>
          <div class="card" style="width:160px; display:flex; flex-direction:column; gap:8px; align-items:flex-start; justify-content:center">
            <div style="font-size:18px; font-weight:700">₹ 45,320</div>
            <div class="muted" style="font-size:13px">Funds raised this month</div>
          </div>
        </div>
      </div>

      <aside>
        <div class="card">
          <h3 style="margin-top:0">Quick Donate</h3>
          <p class="muted" style="font-size:14px">Your contribution helps run health camps and education drives.</p>
          <!-- donation is mailto fallback -->
          <form id="donateForm" onsubmit="handleDonate(event)">
            <label>Amount (INR)</label>
            <input type="number" id="amount" min="10" value="500" required />
            <label>Your name</label>
            <input type="text" id="donorName" placeholder="Full name" />
            <label>Email</label>
            <input type="email" id="donorEmail" placeholder="you@example.com" />
            <div style="display:flex; gap:8px; margin-top:10px">
              <button class="btn-primary" type="submit">Donate</button>
              <button class="btn-outline" type="button" onclick="openBank()">Bank Details</button>
            </div>
          </form>
        </div>

        <div style="height:18px"></div>
        <div class="card">
          <h4 style="margin:6px 0">Contact</h4>
          <div class="muted" style="font-size:14px">Phone: +91 98765 43210<br/>Email: info@helpinghands.org</div>
        </div>
      </aside>
    </section>

    <section id="about">
      <div class="section-title"><h2>About Us</h2><div class="muted"> · Who we are</div></div>
      <p class="muted">Founded in 2015, Helping Hands works in rural and semi-urban areas to provide health, education and livelihood support. We partner with local leaders and volunteers to design culturally appropriate programs.</p>
    </section>

    <section id="programs">
      <div class="section-title">
        <h2>Our Programs</h2>
        <div class="muted"> · What we do</div>
      </div>

      <?php if ($admin): ?>
        <div style="display:flex;gap:8px;align-items:center;margin-bottom:12px">
          <button class="btn-primary" onclick="openAddModal()">+ Add Program</button>
          <div class="kv">You are logged in as <strong><?php echo htmlspecialchars($_SESSION['admin_user']); ?></strong></div>
        </div>
      <?php endif; ?>

      <div class="grid-3">
        <?php if (count($programs)===0): ?>
          <div class="card">No programs yet. <?php if($admin) echo 'Add one using the button above.'; ?></div>
        <?php endif; ?>
        <?php foreach($programs as $p): ?>
          <div class="program-card">
            <h3><?php echo htmlspecialchars($p['title']); ?></h3>
            <div class="muted" style="font-size:13px;margin-bottom:8px"><?php echo $p['date'] ? date('d M Y', strtotime($p['date'])) : ''; ?></div>
            <p class="muted"><?php echo nl2br(htmlspecialchars(mb_strimwidth($p['description'], 0, 250, "..."))); ?></p>
            <?php if ($admin): ?>
              <div style="margin-top:10px">
                <a href="?edit_program=<?php echo $p['id']; ?>">Edit</a> |
                <a href="?delete_program=<?php echo $p['id']; ?>" onclick="return confirm('Delete this program?')">Delete</a>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if ($admin): ?>
        <div style="margin-top:18px">
          <h4>All programs (admin)</h4>
          <table class="table">
            <thead><tr><th>ID</th><th>Title</th><th>Date</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach($programs as $p): ?>
                <tr>
                  <td><?php echo $p['id']; ?></td>
                  <td><?php echo htmlspecialchars($p['title']); ?></td>
                  <td><?php echo $p['date']; ?></td>
                  <td><?php echo $p['created_at']; ?></td>
                  <td><a href="?edit_program=<?php echo $p['id']; ?>">Edit</a> | <a href="?delete_program=<?php echo $p['id']; ?>" onclick="return confirm('Delete?')">Delete</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

    </section>

    <section id="events">
      <div class="section-title"><h2>Upcoming Events</h2><div class="muted"> · Join us</div></div>
      <div class="events">
        <div class="card">
          <strong>Free Eye Camp</strong> <div class="muted">• Nov 15, 2025 • Village Panchayat Grounds</div>
        </div>
        <div class="card">
          <strong>Adult Literacy Drive</strong> <div class="muted">• Dec 2, 2025 • Community Center</div>
        </div>
      </div>
    </section>

    <section id="team">
      <div class="section-title"><h2>Our Team</h2><div class="muted"> · Volunteers & staff</div></div>
      <div class="team-grid">
        <div class="card">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=800&q=60" alt="" class="avatar"/>
          <h4 style="margin:10px 0 0">Anita Sharma</h4>
          <div class="muted" style="font-size:13px">Program Lead</div>
        </div>
        <div class="card">
          <img src="https://images.unsplash.com/photo-1545996124-1f6f9b9b9b9b?w=800&q=60" alt="" class="avatar"/>
          <h4 style="margin:10px 0 0">Ravi Kumar</h4>
          <div class="muted" style="font-size:13px">Field Coordinator</div>
        </div>
        <div class="card">
          <img src="https://images.unsplash.com/photo-1547425260-76bcadfb4f2c?w=800&q=60" alt="" class="avatar"/>
          <h4 style="margin:10px 0 0">Dr. Meera Patil</h4>
          <div class="muted" style="font-size:13px">Medical Advisor</div>
        </div>
        <div class="card">
          <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=800&q=60" alt="" class="avatar"/>
          <h4 style="margin:10px 0 0">Volunteer Team</h4>
          <div class="muted" style="font-size:13px">Support staff & volunteers</div>
        </div>
      </div>
    </section>

    <section id="volunteer">
      <div class="section-title"><h2>Volunteer</h2><div class="muted"> · Join our cause</div></div>
      <div class="card">
        <form id="volForm" method="post">
          <input type="hidden" name="form_type" value="volunteer">
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px">
            <input type="text" id="vname" name="vname" placeholder="Full name" required />
            <input type="email" id="vemail" name="vemail" placeholder="Email" required />
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px">
            <input type="tel" id="vphone" name="vphone" placeholder="Phone" />
            <select id="vrole" name="vrole">
              <option>Field Volunteer</option>
              <option>Medical Volunteer</option>
              <option>Teacher</option>
              <option>Fundraising</option>
            </select>
          </div>
          <label style="margin-top:12px">Why do you want to volunteer?</label>
          <textarea id="vmot" name="vmot" rows="3" placeholder="A short note"></textarea>
          <div style="margin-top:12px; display:flex; gap:8px">
            <button class="btn-primary" type="submit">Apply</button>
            <button type="button" class="btn-outline" onclick="scrollToContact()">Contact Team</button>
          </div>
        </form>
      </div>
    </section>

    <section id="donate">
      <div class="section-title"><h2>Donate</h2><div class="muted"> · Support our work</div></div>
      <div class="card">
        <p class="muted">You can donate via bank transfer or UPI. For quick assistance, email us or use the donate button.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:8px">
          <button class="btn-primary" onclick="handleDonateQuick()">Donate ₹500</button>
          <button class="btn-outline" onclick="handleDonateQuick(1000)">Donate ₹1000</button>
        </div>
      </div>
    </section>

    <section id="contact">
      <div class="section-title"><h2>Contact</h2><div class="muted"> · Get in touch</div></div>
      <div class="card">
        <form id="contactForm" method="post">
          <input type="hidden" name="form_type" value="contact">
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px">
            <input type="text" id="name" name="name" placeholder="Full name" required />
            <input type="email" id="email" name="email" placeholder="Email" required />
          </div>
          <input type="text" id="subject" name="subject" placeholder="Subject" style="margin-top:12px" />
          <textarea id="message" name="message" rows="5" placeholder="Your message" style="margin-top:12px" required></textarea>
          <div style="display:flex; gap:8px; margin-top:12px">
            <button class="btn-primary" type="submit">Send Message</button>
            <button type="reset" class="btn-outline">Reset</button>
          </div>
        </form>
      </div>
    </section>

  </main>

  <footer>
    <div class="container">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap">
        <div style="text-align:left">
          <strong><?php echo htmlspecialchars($site_name); ?></strong>
          <div class="muted">Reg. no: HR/12345 • Address: 12 Community Lane, City</div>
        </div>
        <div class="muted">© <span id="year"></span> <?php echo htmlspecialchars($site_name); ?>. All rights reserved.</div>
      </div>
    </div>
  </footer>

  <!-- Admin login modal -->
  <div id="adminModal" class="modal">
    <div class="box">
      <h3 class="center">Admin Login</h3>
      <form method="post" style="max-width:420px;margin:0 auto">
        <input type="hidden" name="action" value="admin_login">
        <label>Username</label>
        <input name="username" required>
        <label>Password</label>
        <input name="password" type="password" required>
        <div style="margin-top:12px; display:flex; justify-content:flex-end; gap:8px">
          <button type="button" onclick="closeAdminModal()" class="btn-outline">Cancel</button>
          <button class="btn-primary" type="submit">Login</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Add/Edit Program modal -->
  <div id="programModal" class="modal">
    <div class="box">
      <h3 id="modalTitle">Add Program</h3>
      <form method="post" id="programForm" style="max-width:720px;margin:0 auto">
        <input type="hidden" name="crud_action" value="add_program" id="crud_action">
        <input type="hidden" name="pid" id="pid" value="">
        <label>Title</label>
        <input name="title" id="ptitle" required>
        <label>Description</label>
        <textarea name="description" id="pdesc" rows="5"></textarea>
        <label>Date</label>
        <input type="date" name="date" id="pdate">
        <div style="margin-top:12px; display:flex; justify-content:flex-end; gap:8px">
          <button type="button" onclick="closeProgramModal()" class="btn-outline">Cancel</button>
          <button class="btn-primary" type="submit">Save</button>
        </div>
      </form>
    </div>
  </div>

<script>
  document.getElementById('year').textContent = new Date().getFullYear();

  function openBank(){
    alert('Bank: State Bank of India\nA/C: 1234567890\nIFSC: SBIN000000\nUPI: helpinghands@upi');
  }

  function handleDonate(event){
    event.preventDefault();
    const amt = document.getElementById('amount').value;
    const name = document.getElementById('donorName').value || 'Donor';
    const email = document.getElementById('donorEmail').value || '';
    const subject = encodeURIComponent('Donation from ' + name);
    const body = encodeURIComponent('Hi Helping Hands team,\n\nI would like to donate INR ' + amt + '\n\nName: ' + name + '\nEmail: ' + email + '\n\nPlease share next steps.\n');
    window.location.href = 'mailto:donations@helpinghands.org?subject=' + subject + '&body=' + body;
  }

  function handleDonateQuick(val){
    const amount = val || 500;
    const subject = encodeURIComponent('Quick donation of INR ' + amount);
    const body = encodeURIComponent('I want to donate INR ' + amount + '. Please contact me.');
    window.location.href = 'mailto:donations@helpinghands.org?subject=' + subject + '&body=' + body;
  }

  function handleVolunteer(e){
    // default form submit will do POST to same page; no JS required
    return true;
  }

  function handleContact(e){
    // default submit
    return true;
  }

  function scrollToContact(){
    document.getElementById('contact').scrollIntoView({behavior:'smooth'});
  }

  /* Admin modal controls */
  function openAdminModal(){ document.getElementById('adminModal').classList.add('show'); }
  function closeAdminModal(){ document.getElementById('adminModal').classList.remove('show'); }

  /* Program modal */
  function openAddModal(){
    document.getElementById('modalTitle').textContent = 'Add Program';
    document.getElementById('crud_action').value = 'add_program';
    document.getElementById('pid').value = '';
    document.getElementById('ptitle').value = '';
    document.getElementById('pdesc').value = '';
    document.getElementById('pdate').value = '';
    document.getElementById('programModal').classList.add('show');
  }
  function openEditModal(id, title, desc, date){
    document.getElementById('modalTitle').textContent = 'Edit Program';
    document.getElementById('crud_action').value = 'edit_program';
    document.getElementById('pid').value = id;
    document.getElementById('ptitle').value = title;
    document.getElementById('pdesc').value = desc;
    document.getElementById('pdate').value = date;
    document.getElementById('programModal').classList.add('show');
  }
  function closeProgramModal(){ document.getElementById('programModal').classList.remove('show'); }

  // If admin clicked edit link with ?edit_program=ID, open modal prefilled
  <?php if ($admin && $editing_program): 
    $ep = $editing_program;
    $js_title = addslashes($ep['title']);
    $js_desc = addslashes($ep['description']);
    $js_date = $ep['date'] ?: '';
  ?>
    openEditModal(<?php echo (int)$ep['id']; ?>, '<?php echo $js_title; ?>', '<?php echo $js_desc; ?>', '<?php echo $js_date; ?>');
    history.replaceState(null, '', location.pathname + '#programs'); // clean URL
  <?php endif; ?>

  // Provide a helper: clicking edit links will call openEditModal through query params is also supported above
  // Attach event for inline edit links (progressive enhancement)
  document.addEventListener('DOMContentLoaded', function(){
    // convert edit links in program cards to open modal (if admin)
    <?php if ($admin): ?>
    document.querySelectorAll('a[href^="?edit_program="]').forEach(function(a){
      a.addEventListener('click', function(e){
        e.preventDefault();
        const url = new URL(a.href, location.href);
        const id = url.searchParams.get('edit_program');
        // find program data in DOM by walking up to program-card
        const card = a.closest('.program-card');
        if (card){
          const title = card.querySelector('h3') ? card.querySelector('h3').innerText.trim() : '';
          const desc = card.querySelector('p') ? card.querySelector('p').innerText.trim() : '';
          const date = card.querySelector('.muted') ? card.querySelector('.muted').innerText.trim().split('•')[0].trim() : '';
          // try to parse date if present in format e.g. 15 Nov 2025 -> convert to yyyy-mm-dd
          let isoDate = '';
          if (date){
            // best-effort parse using Date
            const d = new Date(date);
            if (!isNaN(d.getTime())) {
              isoDate = d.toISOString().split('T')[0];
            }
          }
        openEditModal(id, title, desc, isoDate);
        } else {
          // fallback: go to same URL which triggers server-side open
          window.location.href = a.href;
        }
      });
    });
    <?php endif; ?>
  });
</script>
</body>
</html>