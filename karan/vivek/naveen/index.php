<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Hospital Management - Frontend</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f6f8fb; --card:#ffffff; --muted:#6b7280; --accent:#0f766e; --accent-2:#06b6d4;
      --shadow: 0 6px 18px rgba(12, 17, 43, 0.06);
      --glass: rgba(255,255,255,0.6);
    }
    *{box-sizing:border-box}
    html,body{height:100%;margin:0;font-family:Inter,system-ui,Arial,sans-serif;background:var(--bg);color:#0f172a}

    /* layout */
    .app{display:flex;min-height:100vh}
    .sidebar{width:260px;background:linear-gradient(180deg,#024b4a 0%, #00796b 100%);color:#fff;padding:20px;display:flex;flex-direction:column;gap:18px}
    .brand{font-weight:700;font-size:20px;letter-spacing:0.2px}
    .nav{display:flex;flex-direction:column;gap:10px;margin-top:6px}
    .nav a{color:rgba(255,255,255,0.9);text-decoration:none;padding:10px;border-radius:8px;display:flex;gap:10px;align-items:center}
    .nav a.active, .nav a:hover{background:rgba(255,255,255,0.07)}
    .main{flex:1;padding:20px}
    .topbar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px}
    .search{display:flex;align-items:center;background:var(--card);padding:8px 12px;border-radius:10px;box-shadow:var(--shadow)}
    .card{background:var(--card);border-radius:12px;padding:16px;box-shadow:var(--shadow)}

    /* dashboard grid */
    .grid{display:grid;grid-template-columns:repeat(12,1fr);gap:16px}
    .col-3{grid-column:span 3}
    .col-6{grid-column:span 6}
    .col-4{grid-column:span 4}
    .col-8{grid-column:span 8}

    .stats{display:flex;flex-direction:column;gap:12px}
    .stat{display:flex;justify-content:space-between;align-items:center;padding:12px;border-radius:10px;background:linear-gradient(180deg,#fff,#fff);}
    .small{font-size:12px;color:var(--muted)}

    /* tables and forms */
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;text-align:left;border-bottom:1px solid #eef2f7}
    th{font-weight:600;color:#0f172a}
    .btn{display:inline-block;padding:8px 12px;border-radius:8px;background:var(--accent);color:#fff;text-decoration:none;border:none;cursor:pointer}
    .btn.secondary{background:#e6f6f5;color:var(--accent)}

    form{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
    input,select,textarea{padding:10px;border-radius:8px;border:1px solid #e6edf0;background:#fff}
    textarea{resize:vertical}

    /* responsive */
    @media (max-width:1000px){
      .sidebar{display:none}
      .app{flex-direction:column}
      .grid{grid-template-columns:repeat(6,1fr)}
      .col-3{grid-column:span 6}
      .col-6{grid-column:span 6}
      .col-4{grid-column:span 6}
      .col-8{grid-column:span 6}
    }

    @media (max-width:640px){
      form{grid-template-columns:1fr}
      .topbar{flex-direction:column;align-items:stretch}
    }

    /* small helpers */
    .flex{display:flex;gap:12px;align-items:center}
    .right{margin-left:auto}
    .badge{background:#eef2f7;padding:6px 8px;border-radius:999px;font-weight:600}
    .table-wrap{overflow:auto}
    .controls{display:flex;gap:8px;align-items:center}
    .muted{color:var(--muted)}

    /* modal */
    .modal-backdrop{position:fixed;inset:0;background:rgba(2,6,23,0.45);display:none;align-items:center;justify-content:center}
    .modal{width:100%;max-width:820px;padding:18px;border-radius:12px}
    .modal.show{display:flex}

    footer{margin-top:18px;color:var(--muted);font-size:13px}

  </style>
</head>
<body>
  <div class="app">
    <aside class="sidebar" id="sidebar">
      <div class="brand">ArogyaCare</div>
      <div class="small">Hospital Management System</div>
      <nav class="nav">
        <a href="#" class="active" data-section="dashboard">🏠 Dashboard</a>
        <a href="#" data-section="patients">🧾 Patients</a>
        <a href="#" data-section="appointments">📅 Appointments</a>
        <a href="#" data-section="doctors">🩺 Doctors</a>
        <a href="#" data-section="reports">📊 Reports</a>
        <a href="#" data-section="settings">⚙️ Settings</a>
      </nav>
      <div style="margin-top:auto">
        <div class="small">Logged in as</div>
        <div style="font-weight:600">Admin</div>
      </div>
    </aside>

    <main class="main">
      <div class="topbar">
        <div class="flex">
          <button class="btn secondary" id="toggleSidebar">☰</button>
          <div class="search card" style="display:flex;align-items:center;gap:8px">
            <input id="globalSearch" placeholder="Search patients, doctors, appointments..." style="border:none;outline:none;min-width:220px">
            <button class="btn" id="searchBtn">Search</button>
          </div>
        </div>
        <div class="flex right">
          <div class="muted">Nov 1, 2025</div>
          <button class="btn" id="addPatientBtn">+ New Patient</button>
        </div>
      </div>

      <!-- SECTIONS -->
      <section id="dashboard" class="section">
        <div class="grid">
          <div class="col-3">
            <div class="card stats">
              <div class="stat">
                <div>
                  <div class="small">Total Patients</div>
                  <div style="font-weight:700;font-size:20px" id="statPatients">0</div>
                </div>
                <div class="badge">+12%</div>
              </div>
              <div class="stat">
                <div>
                  <div class="small">Doctors</div>
                  <div style="font-weight:700;font-size:20px" id="statDoctors">0</div>
                </div>
                <div class="badge">Stable</div>
              </div>
              <div class="stat">
                <div>
                  <div class="small">Appointments Today</div>
                  <div style="font-weight:700;font-size:20px" id="statAppts">0</div>
                </div>
                <div class="badge">Today</div>
              </div>
            </div>
          </div>

          <div class="col-6">
            <div class="card">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                <div style="font-weight:700">Upcoming Appointments</div>
                <div class="small muted">Sorted by time</div>
              </div>
              <div class="table-wrap">
                <table id="upcomingTable">
                  <thead>
                    <tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Department</th><th>Status</th></tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-3">
            <div class="card">
              <div style="font-weight:700;margin-bottom:8px">Quick Actions</div>
              <div class="controls">
                <button class="btn" id="quickPatient">Add Patient</button>
                <button class="btn" id="quickAppt">Add Appointment</button>
              </div>
              <hr style="margin:12px 0">
              <div class="small muted">Notifications</div>
              <ul id="notifications" style="margin:8px 0 0 12px;line-height:1.6;color:var(--muted)"></ul>
            </div>
          </div>

          <div class="col-8">
            <div class="card">
              <div style="font-weight:700;margin-bottom:10px">Recent Patients</div>
              <div class="table-wrap">
                <table id="patientsTable">
                  <thead><tr><th>#</th><th>Name</th><th>Mobile</th><th>Gender</th><th>Last Visit</th><th>Action</th></tr></thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-4">
            <div class="card">
              <div style="font-weight:700;margin-bottom:10px">Top Doctors</div>
              <div id="doctorsList"></div>
            </div>
          </div>
        </div>
      </section>

      <section id="patients" class="section" style="display:none">
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <div style="font-weight:700">Patients</div>
            <div class="controls">
              <input id="filterPatient" placeholder="Filter by name or mobile" style="padding:8px;border-radius:8px;border:1px solid #e6edf0">
              <button class="btn" id="newPatientTop">+ New</button>
            </div>
          </div>
          <div class="table-wrap">
            <table id="allPatientsTable"><thead><tr><th>#</th><th>Name</th><th>Mobile</th><th>Gender</th><th>Address</th><th>Action</th></tr></thead><tbody></tbody></table>
          </div>
        </div>
      </section>

      <section id="appointments" class="section" style="display:none">
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <div style="font-weight:700">Appointments</div>
            <div class="controls">
              <button class="btn" id="newApptTop">+ New Appointment</button>
            </div>
          </div>
          <div class="table-wrap">
            <table id="allApptsTable"><thead><tr><th>#</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr></thead><tbody></tbody></table>
          </div>
        </div>
      </section>

      <section id="doctors" class="section" style="display:none">
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <div style="font-weight:700">Doctors</div>
            <div class="controls">
              <button class="btn" id="newDoctorTop">+ New Doctor</button>
            </div>
          </div>
          <div id="doctorsTableWrap" class="table-wrap">
            <table id="allDoctorsTable"><thead><tr><th>#</th><th>Name</th><th>Specialty</th><th>Phone</th><th>Action</th></tr></thead><tbody></tbody></table>
          </div>
        </div>
      </section>

      <section id="reports" class="section" style="display:none">
        <div class="card">
          <div style="font-weight:700;margin-bottom:12px">Reports</div>
          <div class="small muted">(Demo) Export and charts will be connected when backend is ready.</div>
          <div style="margin-top:12px;display:flex;gap:12px;flex-wrap:wrap">
            <div class="card" style="width:220px">Patients by month<span class="small" style="display:block;margin-top:8px;color:var(--muted)">Demo chart placeholder</span></div>
            <div class="card" style="width:220px">Appointments by dept<span class="small" style="display:block;margin-top:8px;color:var(--muted)">Demo chart placeholder</span></div>
          </div>
        </div>
      </section>

      <section id="settings" class="section" style="display:none">
        <div class="card">
          <div style="font-weight:700;margin-bottom:12px">Settings</div>
          <div class="small muted">Basic settings for demo</div>
          <form style="margin-top:12px;grid-template-columns:1fr">
            <label>Hospital Name<input placeholder="ArogyaCare"/></label>
            <label>Default timezone<select><option>Asia/Kolkata</option></select></label>
            <div style="margin-top:12px"><button class="btn">Save</button></div>
          </form>
        </div>
      </section>

      <footer>Made with care — front-end demo. Backend API integration can be added when you ask.</footer>
    </main>
  </div>

  <!-- MODAL BACKDROP -->
  <div id="modalBackdrop" class="modal-backdrop">
    <div class="modal card" id="modalContent">
      <!-- dynamic modal content -->
    </div>
  </div>

  <script>
    // Demo frontend logic: stores data in localStorage and simulates CRUD
    const defaultDoctors = [
      {id:1,name:'Dr. Meera Sharma',spec:'Cardiology',phone:'9876543210'},
      {id:2,name:'Dr. Rajiv Kumar',spec:'Orthopedics',phone:'9123456780'},
      {id:3,name:'Dr. Anita Verma',spec:'Pediatrics',phone:'9988776655'}
    ];

    // Utilities
    const $ = sel => document.querySelector(sel);
    const $$ = sel => Array.from(document.querySelectorAll(sel));

    function uid(prefix='id'){return prefix + Math.floor(Date.now() * Math.random()).toString(36).slice(-6)}

    // Initialize storage if empty
    if(!localStorage.getItem('h_doctors')) localStorage.setItem('h_doctors', JSON.stringify(defaultDoctors));
    if(!localStorage.getItem('h_patients')) localStorage.setItem('h_patients', JSON.stringify([]));
    if(!localStorage.getItem('h_appts')) localStorage.setItem('h_appts', JSON.stringify([]));

    // Routing (simple)
    $$('.nav a').forEach(a=>a.addEventListener('click', e=>{
      e.preventDefault();
      $$('.nav a').forEach(x=>x.classList.remove('active'));
      a.classList.add('active');
      showSection(a.dataset.section);
    }))

    function showSection(name){
      $$('.section').forEach(s=>s.style.display='none');
      const el = document.getElementById(name);
      if(el) el.style.display='block';
      // Update stats when showing
      renderStats();
      renderAll();
    }

    // Sidebar toggle for small screens
    $('#toggleSidebar').addEventListener('click', ()=>{
      const sb = document.getElementById('sidebar');
      sb.style.display = sb.style.display === 'none' ? 'flex' : 'none';
    })

    // Modal helpers
    function showModal(html){
      $('#modalContent').innerHTML = html;
      document.getElementById('modalBackdrop').classList.add('show');
      document.getElementById('modalBackdrop').style.display='flex';
    }
    function closeModal(){
      document.getElementById('modalBackdrop').classList.remove('show');
      setTimeout(()=>document.getElementById('modalBackdrop').style.display='none',200);
    }
    document.getElementById('modalBackdrop').addEventListener('click', (e)=>{ if(e.target.id==='modalBackdrop') closeModal(); })

    // Render functions
    function getDoctors(){return JSON.parse(localStorage.getItem('h_doctors')||'[]')}
    function getPatients(){return JSON.parse(localStorage.getItem('h_patients')||'[]')}
    function getAppts(){return JSON.parse(localStorage.getItem('h_appts')||'[]')}

    function saveDoctors(d){ localStorage.setItem('h_doctors', JSON.stringify(d)) }
    function savePatients(p){ localStorage.setItem('h_patients', JSON.stringify(p)) }
    function saveAppts(a){ localStorage.setItem('h_appts', JSON.stringify(a)) }

    function renderStats(){
      $('#statDoctors').innerText = getDoctors().length;
      $('#statPatients').innerText = getPatients().length;
      // appointments today count
      const today = new Date().toISOString().split('T')[0];
      const apptsToday = getAppts().filter(x=>x.date===today).length;
      $('#statAppts').innerText = apptsToday;
    }

    function renderAll(){ renderUpcoming(); renderPatientsTables(); renderDoctors(); renderRecentPatients(); }

    function renderUpcoming(){
      const tbody = $('#upcomingTable tbody'); tbody.innerHTML='';
      const appts = getAppts().sort((a,b)=> (a.time||'') > (b.time||'') ? 1:-1).slice(0,6);
      appts.forEach(a=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${a.time||'-'}</td><td>${a.patientName}</td><td>${a.doctorName}</td><td>${a.department||'-'}</td><td>${a.status||'Scheduled'}</td>`;
        tbody.appendChild(tr);
      })
    }

    function renderPatientsTables(){
      const list = getPatients();
      const tbody = $('#patientsTable tbody'); tbody.innerHTML='';
      const allTbody = $('#allPatientsTable tbody'); allTbody.innerHTML='';
      list.slice().reverse().forEach((p,i)=>{
        const r = document.createElement('tr');
        r.innerHTML = `<td>${i+1}</td><td>${p.name}</td><td>${p.mobile||'-'}</td><td>${p.gender||'-'}</td><td>${p.lastVisit||'-'}</td><td><button class='btn secondary' onclick="editPatient('${p.id}')">Edit</button> <button class='btn' onclick="deletePatient('${p.id}')">Delete</button></td>`;
        tbody.appendChild(r);
      });
      list.forEach((p,i)=>{
        const r = document.createElement('tr');
        r.innerHTML = `<td>${i+1}</td><td>${p.name}</td><td>${p.mobile||'-'}</td><td>${p.gender||'-'}</td><td>${p.address||'-'}</td><td><button class='btn secondary' onclick="editPatient('${p.id}')">Edit</button></td>`;
        allTbody.appendChild(r);
      })
    }

    function renderDoctors(){
      const list = getDoctors();
      const wrap = $('#doctorsList'); wrap.innerHTML='';
      const tbody = $('#allDoctorsTable tbody'); tbody.innerHTML='';
      list.forEach((d,i)=>{
        const card = document.createElement('div'); card.style.padding='8px 0'; card.innerHTML = `<div style='font-weight:700'>${d.name}</div><div class='small muted'>${d.spec}</div>`;
        wrap.appendChild(card);
        const r = document.createElement('tr'); r.innerHTML=`<td>${i+1}</td><td>${d.name}</td><td>${d.spec}</td><td>${d.phone}</td><td><button class='btn secondary' onclick="editDoctor('${d.id}')">Edit</button></td>`;
        tbody.appendChild(r);
      })
    }

    function renderRecentPatients(){ /* For extension */ }

    // CRUD actions
    window.editPatient = function(id){
      const p = getPatients().find(x=>x.id===id); if(!p) return alert('Patient not found');
      showModal(`<div><div style='display:flex;justify-content:space-between;align-items:center'><div style='font-weight:700'>Edit Patient</div><button class='btn secondary' onclick='closeModal()'>Close</button></div>
        <form id='editPatientForm' style='margin-top:12px'>
          <input type='hidden' name='id' value='${p.id}'>
          <label>Name<input name='name' value='${p.name}' required></label>
          <label>Mobile<input name='mobile' value='${p.mobile||''}'></label>
          <label>Gender<select name='gender'><option ${p.gender==='Male'?'selected':''}>Male</option><option ${p.gender==='Female'?'selected':''}>Female</option><option ${p.gender==='Other'?'selected':''}>Other</option></select></label>
          <label>Address<textarea name='address'>${p.address||''}</textarea></label>
          <div style='margin-top:12px'><button class='btn' type='submit'>Save</button></div>
        </form></div>`);

      document.getElementById('editPatientForm').addEventListener('submit', function(e){
        e.preventDefault(); const fd = new FormData(e.target); const obj = Object.fromEntries(fd.entries());
        const patients = getPatients().map(x=> x.id===obj.id ? {...x, ...obj} : x );
        savePatients(patients); closeModal(); renderAll();
      })
    }

    window.deletePatient = function(id){ if(!confirm('Delete patient?')) return; const arr = getPatients().filter(x=>x.id!==id); savePatients(arr); renderAll(); }

    window.editDoctor = function(id){ const d = getDoctors().find(x=>x.id===id); if(!d) return; showModal(`<div><div style='display:flex;justify-content:space-between;align-items:center'><div style='font-weight:700'>Edit Doctor</div><button class='btn secondary' onclick='closeModal()'>Close</button></div>
      <form id='editDoctorForm' style='margin-top:12px'>
        <input type='hidden' name='id' value='${d.id}'>
        <label>Name<input name='name' value='${d.name}' required></label>
        <label>Specialty<input name='spec' value='${d.spec||''}'></label>
        <label>Phone<input name='phone' value='${d.phone||''}'></label>
        <div style='margin-top:12px'><button class='btn' type='submit'>Save</button></div>
      </form></div>`);
      document.getElementById('editDoctorForm').addEventListener('submit', function(e){ e.preventDefault(); const fd=new FormData(e.target); const obj=Object.fromEntries(fd.entries()); const docs = getDoctors().map(x=> x.id===obj.id ? {...x,...obj} : x); saveDoctors(docs); closeModal(); renderAll(); }) }

    // New entities
    function openNewPatient(){
      showModal(`<div><div style='display:flex;justify-content:space-between;align-items:center'><div style='font-weight:700'>New Patient</div><button class='btn secondary' onclick='closeModal()'>Close</button></div>
        <form id='newPatientForm' style='margin-top:12px'>
          <label>Name<input name='name' required></label>
          <label>Mobile<input name='mobile'></label>
          <label>Gender<select name='gender'><option>Male</option><option>Female</option><option>Other</option></select></label>
          <label>Address<textarea name='address'></textarea></label>
          <div style='margin-top:12px'><button class='btn' type='submit'>Add Patient</button></div>
        </form></div>`);
      document.getElementById('newPatientForm').addEventListener('submit', function(e){ e.preventDefault(); const obj = Object.fromEntries(new FormData(e.target)); obj.id = uid('p'); obj.lastVisit = new Date().toISOString().split('T')[0]; const arr = getPatients(); arr.push(obj); savePatients(arr); closeModal(); renderAll(); })
    }

    function openNewDoctor(){
      showModal(`<div><div style='display:flex;justify-content:space-between;align-items:center'><div style='font-weight:700'>New Doctor</div><button class='btn secondary' onclick='closeModal()'>Close</button></div>
        <form id='newDoctorForm' style='margin-top:12px'>
          <label>Name<input name='name' required></label>
          <label>Specialty<input name='spec'></label>
          <label>Phone<input name='phone'></label>
          <div style='margin-top:12px'><button class='btn' type='submit'>Add Doctor</button></div>
        </form></div>`);
      document.getElementById('newDoctorForm').addEventListener('submit', function(e){ e.preventDefault(); const obj = Object.fromEntries(new FormData(e.target)); obj.id = uid('d'); const arr = getDoctors(); arr.push(obj); saveDoctors(arr); closeModal(); renderAll(); })
    }

    function openNewAppt(){
      const doctors = getDoctors();
      const patients = getPatients();
      showModal(`<div><div style='display:flex;justify-content:space-between;align-items:center'><div style='font-weight:700'>New Appointment</div><button class='btn secondary' onclick='closeModal()'>Close</button></div>
        <form id='newApptForm' style='margin-top:12px'>
          <label>Patient<select name='patientId'>${patients.map(p=>`<option value='${p.id}'>${p.name}</option>`).join('')}</select></label>
          <label>Doctor<select name='doctorId'>${doctors.map(d=>`<option value='${d.id}'>${d.name} - ${d.spec}</option>`).join('')}</select></label>
          <label>Date<input name='date' type='date' required></label>
          <label>Time<input name='time' type='time'></label>
          <label>Department<input name='department'></label>
          <div style='margin-top:12px'><button class='btn' type='submit'>Create</button></div>
        </form></div>`);

      document.getElementById('newApptForm').addEventListener('submit', function(e){
        e.preventDefault(); const obj = Object.fromEntries(new FormData(e.target)); const patients = getPatients(); const doctors = getDoctors(); const p = patients.find(x=>x.id===obj.patientId) || {};
        const d = doctors.find(x=>x.id===obj.doctorId) || {};
        const appt = {id:uid('a'), patientId:obj.patientId, doctorId:obj.doctorId, patientName:p.name, doctorName:d.name, date:obj.date, time:obj.time, department:obj.department, status:'Scheduled'};
        const arr = getAppts(); arr.push(appt); saveAppts(arr); closeModal(); renderAll();
      })
    }

    // BUTTON HOOKS
    $('#addPatientBtn').addEventListener('click', openNewPatient);
    $('#newPatientTop').addEventListener('click', openNewPatient);
    $('#newDoctorTop').addEventListener('click', openNewDoctor);
    $('#newApptTop').addEventListener('click', openNewAppt);
    $('#quickPatient').addEventListener('click', openNewPatient);
    $('#quickAppt').addEventListener('click', openNewAppt);

    // Search
    $('#searchBtn').addEventListener('click', ()=>{
      const q = $('#globalSearch').value.trim().toLowerCase(); if(!q) return alert('Enter search term');
      const patients = getPatients().filter(p=> (p.name||'').toLowerCase().includes(q) || (p.mobile||'').includes(q));
      const doctors = getDoctors().filter(d=> (d.name||'').toLowerCase().includes(q) || (d.spec||'').toLowerCase().includes(q));
      const appts = getAppts().filter(a=> (a.patientName||'').toLowerCase().includes(q) || (a.doctorName||'').toLowerCase().includes(q));
      // show results in modal
      showModal(`<div><div style='display:flex;justify-content:space-between;align-items:center'><div style='font-weight:700'>Search Results for "${q}"</div><button class='btn secondary' onclick='closeModal()'>Close</button></div>
        <div style='margin-top:12px'><div style='font-weight:600'>Patients (${patients.length})</div>${patients.map(p=>`<div style='padding:8px 0;border-bottom:1px solid #f1f5f9'>${p.name} — ${p.mobile||''}</div>`).join('')}</div>
        <div style='margin-top:12px'><div style='font-weight:600'>Doctors (${doctors.length})</div>${doctors.map(d=>`<div style='padding:8px 0;border-bottom:1px solid #f1f5f9'>${d.name} — ${d.spec||''}</div>`).join('')}</div>
        <div style='margin-top:12px'><div style='font-weight:600'>Appointments (${appts.length})</div>${appts.map(a=>`<div style='padding:8px 0;border-bottom:1px solid #f1f5f9'>${a.date} ${a.time||''} — ${a.patientName} with ${a.doctorName}</div>`).join('')}</div>
      </div>`)
    })

    // simple filter on patients page
    $('#filterPatient').addEventListener('input', (e)=>{
      const q = e.target.value.toLowerCase(); const rows = $('#allPatientsTable tbody').querySelectorAll('tr');
      rows.forEach(r=>{ r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none' })
    })

    // initial render
    renderAll(); renderStats();

    // Minor UX: sample notifications
    const nots = ['3 new lab reports ready','Dr. Rajiv on leave tomorrow','Inventory low: Paracetamol'];
    $('#notifications').innerHTML = nots.map(n=>`<li>${n}</li>`).join('');

    // Export/Import mock for backend handoff
    function exportData(){ const payload = {doctors:getDoctors(),patients:getPatients(),appointments:getAppts()}; const blob = new Blob([JSON.stringify(payload, null, 2)], {type:'application/json'}); const url = URL.createObjectURL(blob); const a = document.createElement('a'); a.href=url; a.download='arogya-data.json'; a.click(); URL.revokeObjectURL(url); }

    // Expose some functions for later backend integration
    window._hms = {getDoctors, getPatients, getAppts, exportData}

  </script>
</body>
</html>
