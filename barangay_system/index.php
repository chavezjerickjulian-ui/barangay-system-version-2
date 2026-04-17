<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barangay Integrated Portal – Prototype</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#F4F1EB;--white:#FFFFFF;--navy:#1A2B4A;--navy-light:#2E4270;
  --gold:#C9952A;--gold-light:#F5E6C8;--teal:#0F6E56;--teal-light:#E1F5EE;
  --red:#A32D2D;--red-light:#FCEBEB;--amber:#BA7517;--amber-light:#FAEEDA;
  --blue:#185FA5;--blue-light:#E6F1FB;
  --text:#1A2B4A;--muted:#6B7280;--border:#D8D3C9;--sidebar-w:220px;
}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);font-size:14px;min-height:100vh}
h1,h2,h3,.brand{font-family:'Playfair Display',serif}

.screen{display:none;min-height:100vh}
.screen.active{display:flex;flex-direction:column}

/* LANDING */
#s-landing{background:var(--navy);color:#fff;align-items:center;justify-content:center;text-align:center;padding:48px 24px;gap:0}
.landing-seal{width:88px;height:88px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:36px}
.landing-title{font-size:clamp(26px,5vw,42px);color:#fff;line-height:1.2;margin-bottom:8px}
.landing-sub{font-size:clamp(13px,2vw,16px);color:#9BB3D4;margin-bottom:8px;font-weight:300;max-width:480px}
.landing-brgy{font-size:12px;color:var(--gold);letter-spacing:2.5px;text-transform:uppercase;margin-bottom:40px}
.landing-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px;max-width:680px;width:100%;margin-bottom:32px}
.landing-card{background:rgba(255,255,255,0.07);border:0.5px solid rgba(255,255,255,0.15);border-radius:12px;padding:24px 20px;cursor:pointer;transition:all .2s;text-align:left}
.landing-card:hover{background:rgba(255,255,255,0.13);border-color:var(--gold);transform:translateY(-2px)}
.lc-icon{width:40px;height:40px;border-radius:8px;margin-bottom:12px;display:flex;align-items:center;justify-content:center;font-size:18px}
.lc-title{font-size:15px;font-weight:500;color:#fff;margin-bottom:4px}
.lc-desc{font-size:12px;color:#9BB3D4;line-height:1.5}
.landing-footer{font-size:11px;color:#3A5070;margin-top:12px}
.btn-ghost{background:transparent;color:#9BB3D4;border:0.5px solid rgba(255,255,255,0.2);border-radius:8px;padding:10px 24px;font-family:'DM Sans',sans-serif;font-size:13px;cursor:pointer;transition:all .2s}
.btn-ghost:hover{border-color:var(--gold);color:#fff}

/* AUTH */
#s-login,#s-register{background:var(--bg);align-items:center;justify-content:center;padding:40px 20px}
.auth-box{background:var(--white);border-radius:16px;border:0.5px solid var(--border);padding:36px;width:100%;max-width:420px}
.auth-header{text-align:center;margin-bottom:28px}
.auth-seal{width:52px;height:52px;border-radius:50%;background:var(--navy);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:22px}
.auth-title{font-size:22px;color:var(--navy);margin-bottom:4px}
.auth-sub{font-size:13px;color:var(--muted)}
.form-group{margin-bottom:16px}
.form-label{font-size:11px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;margin-bottom:6px;display:block}
.form-input{width:100%;padding:10px 12px;border:0.5px solid var(--border);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:14px;background:var(--white);color:var(--text);outline:none;transition:border-color .2s}
.form-input:focus{border-color:var(--navy)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.btn-primary{width:100%;padding:11px;background:var(--navy);color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:500;cursor:pointer;transition:background .2s}
.btn-primary:hover{background:var(--navy-light)}
.btn-secondary{width:100%;padding:11px;background:transparent;color:var(--navy);border:0.5px solid var(--border);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:14px;cursor:pointer;margin-top:10px;transition:all .2s}
.btn-secondary:hover{border-color:var(--navy)}
.auth-switch{text-align:center;margin-top:16px;font-size:13px;color:var(--muted)}
.auth-switch a{color:var(--navy);cursor:pointer;font-weight:500}
.role-tabs{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:20px}
.role-tab{padding:9px;border:0.5px solid var(--border);border-radius:8px;text-align:center;font-size:13px;cursor:pointer;transition:all .2s;background:transparent;font-family:'DM Sans',sans-serif;color:var(--text)}
.role-tab.active{background:var(--navy);color:#fff;border-color:var(--navy)}

/* MAIN LAYOUT */
#s-resident,#s-admin,#s-superadmin{flex-direction:row}
.sidebar{width:var(--sidebar-w);background:var(--navy);min-height:100vh;display:flex;flex-direction:column;flex-shrink:0;position:relative;z-index:10}
.sidebar-brand{padding:20px 16px 16px;border-bottom:0.5px solid rgba(255,255,255,0.1)}
.sb-seal{width:36px;height:36px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:8px}
.sb-name{font-size:13px;font-weight:500;color:#fff;line-height:1.3;font-family:'Playfair Display',serif}
.sb-role{font-size:11px;color:#7A9AC0;margin-top:2px}
.sidebar-nav{padding:12px 0;flex:1}
.nav-section{padding:8px 16px 4px;font-size:10px;font-weight:500;color:#4A6080;letter-spacing:1.5px;text-transform:uppercase}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 16px;cursor:pointer;color:#9BB3D4;font-size:13px;transition:all .15s;border-left:2px solid transparent}
.nav-item:hover{background:rgba(255,255,255,0.06);color:#fff}
.nav-item.active{background:rgba(255,255,255,0.1);color:#fff;border-left-color:var(--gold)}
.sidebar-footer{padding:12px 16px;border-top:0.5px solid rgba(255,255,255,0.1)}
.sb-user{display:flex;align-items:center;gap:10px}
.sb-avatar{width:32px;height:32px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:12px;color:var(--navy);font-weight:500;flex-shrink:0}
.sb-uname{font-size:13px;color:#fff;font-weight:500}
.sb-logout{font-size:11px;color:#7A9AC0;cursor:pointer;margin-top:2px}
.sb-logout:hover{color:var(--gold)}

.main{flex:1;overflow-y:auto;padding:28px}
.page-header{margin-bottom:24px}
.page-title{font-size:24px;color:var(--navy);margin-bottom:4px}
.page-sub{font-size:13px;color:var(--muted)}

.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:24px}
.stat-card{background:var(--white);border:0.5px solid var(--border);border-radius:10px;padding:16px}
.stat-label{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px}
.stat-val{font-size:26px;font-weight:500;color:var(--navy);line-height:1}
.stat-delta{font-size:11px;color:var(--teal);margin-top:4px}

.card{background:var(--white);border:0.5px solid var(--border);border-radius:12px;padding:20px;margin-bottom:16px}
.card-title{font-size:15px;font-weight:500;color:var(--navy);margin-bottom:16px;display:flex;align-items:center;justify-content:space-between}
.card-action{font-size:12px;color:var(--muted);cursor:pointer;font-weight:400;background:none;border:none;font-family:'DM Sans',sans-serif}
.card-action:hover{color:var(--navy)}

.badge{display:inline-flex;align-items:center;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:500}
.badge-pending{background:var(--amber-light);color:var(--amber)}
.badge-progress{background:var(--blue-light);color:var(--blue)}
.badge-resolved{background:var(--teal-light);color:var(--teal)}
.badge-rejected{background:var(--red-light);color:var(--red)}
.badge-ordinance{background:#F3F0FF;color:#5B21B6}
.badge-resolution{background:#FFF7ED;color:#92400E}

.data-table{width:100%;border-collapse:collapse;font-size:13px}
.data-table th{text-align:left;padding:8px 14px;font-size:11px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:0.5px solid var(--border)}
.data-table td{padding:11px 14px;border-bottom:0.5px solid var(--border);color:var(--text);vertical-align:middle}
.data-table tr:last-child td{border-bottom:none}
.data-table tr:hover td{background:#FAFAF8}

.issue-card{background:var(--white);border:0.5px solid var(--border);border-radius:10px;padding:16px;margin-bottom:10px;cursor:pointer;transition:all .2s}
.issue-card:hover{border-color:var(--navy);box-shadow:0 2px 10px rgba(26,43,74,0.08)}
.issue-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:6px}
.issue-title{font-size:14px;font-weight:500;color:var(--navy)}
.issue-meta{font-size:11px;color:var(--muted);margin-top:3px}
.progress-bar{height:4px;background:var(--bg);border-radius:2px;overflow:hidden;margin-top:8px}
.progress-fill{height:100%;border-radius:2px;background:var(--teal)}

.ordi-card{display:flex;align-items:flex-start;gap:14px;padding:12px;border-radius:8px;border:0.5px solid var(--border);background:var(--white);margin-bottom:8px;cursor:pointer;transition:all .2s}
.ordi-card:hover{border-color:var(--navy)}
.ordi-num{width:44px;min-width:44px;height:44px;border-radius:8px;background:var(--navy);display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--gold);font-weight:500;text-align:center;line-height:1.3}
.ordi-title{font-size:13px;font-weight:500;color:var(--navy)}
.ordi-date{font-size:11px;color:var(--muted);margin-top:2px}

.search-bar{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap}
.search-input{flex:1;min-width:180px;padding:9px 14px;border:0.5px solid var(--border);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:13px;outline:none;background:var(--white);color:var(--text)}
.search-input:focus{border-color:var(--navy)}
.search-btn{padding:9px 18px;background:var(--navy);color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-size:13px;cursor:pointer;white-space:nowrap}
.search-btn:hover{background:var(--navy-light)}

.report-type-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:16px}
.rtype-btn{padding:12px 8px;border:0.5px solid var(--border);border-radius:8px;text-align:center;cursor:pointer;transition:all .2s;font-size:12px;color:var(--text);background:var(--white);font-family:'DM Sans',sans-serif}
.rtype-btn:hover,.rtype-btn.active{border-color:var(--navy);background:var(--navy);color:#fff}
.rtype-icon{font-size:20px;margin-bottom:4px}
.upload-zone{border:1.5px dashed var(--border);border-radius:8px;padding:24px;text-align:center;font-size:13px;color:var(--muted);cursor:pointer;margin-bottom:16px;transition:all .2s}
.upload-zone:hover{border-color:var(--navy);color:var(--navy)}

.notif-item{display:flex;gap:12px;padding:12px 0;border-bottom:0.5px solid var(--border)}
.notif-item:last-child{border-bottom:none}
.notif-dot{width:8px;height:8px;border-radius:50%;background:var(--gold);flex-shrink:0;margin-top:5px}
.notif-dot.read{background:var(--border)}
.notif-text{font-size:13px;color:var(--text);line-height:1.5}
.notif-time{font-size:11px;color:var(--muted);margin-top:3px}

.tab-bar{display:flex;gap:0;margin-bottom:20px;border-bottom:0.5px solid var(--border);overflow-x:auto}
.tab{padding:10px 16px;font-size:13px;cursor:pointer;color:var(--muted);border-bottom:2px solid transparent;margin-bottom:-0.5px;transition:all .2s;white-space:nowrap}
.tab.active{color:var(--navy);border-bottom-color:var(--navy);font-weight:500}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(26,43,74,0.55);display:none;align-items:center;justify-content:center;z-index:500;padding:20px}
.modal-overlay.open{display:flex}
.modal-box{background:var(--white);border-radius:16px;padding:28px;max-width:480px;width:100%;position:relative;max-height:90vh;overflow-y:auto}
.modal-close{position:absolute;top:16px;right:16px;cursor:pointer;font-size:18px;color:var(--muted);background:none;border:none;font-family:'DM Sans',sans-serif;line-height:1}
.modal-title{font-size:18px;color:var(--navy);margin-bottom:4px;font-family:'Playfair Display',serif}
.modal-sub{font-size:13px;color:var(--muted);margin-bottom:20px}
.detail-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:0.5px solid var(--border);font-size:13px}
.detail-row:last-child{border-bottom:none}
.detail-key{color:var(--muted)}
.detail-val{font-weight:500;text-align:right}
.tl-section{margin-top:16px}
.tl-label-head{font-size:12px;font-weight:500;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px}
.tl-item{display:flex;gap:12px;margin-bottom:12px;align-items:flex-start}
.tl-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;margin-top:3px}

/* ANALYTICS BARS */
.bar-chart{display:flex;align-items:flex-end;gap:6px;height:110px;margin-top:12px}
.bar-col{flex:1;display:flex;flex-direction:column;align-items:center}
.bar{width:100%;border-radius:3px 3px 0 0;min-height:4px;position:relative}
.bar-val{font-size:10px;color:var(--muted);text-align:center;margin-bottom:2px}
.bar-lbl{font-size:10px;color:var(--muted);margin-top:4px;text-align:center}
.donut-wrap{display:flex;align-items:center;gap:20px}
.donut-legend{font-size:12px;color:var(--muted)}
.legend-item{display:flex;align-items:center;gap:7px;margin-bottom:7px}
.legend-dot{width:10px;height:10px;border-radius:2px;flex-shrink:0}

/* ACTION BTN INLINE */
.act{font-size:12px;cursor:pointer;font-weight:500;background:none;border:none;font-family:'DM Sans',sans-serif;padding:0}
.act-navy{color:var(--navy)}
.act-teal{color:var(--teal)}
.act-red{color:var(--red)}
.act-muted{color:var(--muted)}

.alert{border-radius:8px;padding:12px 14px;font-size:12px;margin-bottom:16px;line-height:1.5}
.alert-warn{background:var(--amber-light);color:var(--amber)}
.alert-success{background:var(--teal-light);color:var(--teal)}

.grid-2{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px}
.overflow-table{overflow-x:auto}

/* HAMBURGER */
.hamburger{display:none;background:var(--navy);color:#fff;border:none;padding:8px 14px;cursor:pointer;font-size:18px;border-radius:6px;position:fixed;top:14px;left:14px;z-index:300}

@media(max-width:640px){
  .hamburger{display:block}
  .sidebar{position:fixed;left:-240px;top:0;z-index:200;transition:left .25s;height:100vh}
  .sidebar.open{left:0}
  #s-resident.active,#s-admin.active,#s-superadmin.active{flex-direction:column}
  .main{padding:16px;padding-top:60px}
  .form-row{grid-template-columns:1fr}
  .stat-grid{grid-template-columns:repeat(2,1fr)}
  .bar-chart{height:80px}
}
</style>
</head>
<body>

<!-- ====== LANDING ====== -->
<div id="s-landing" class="screen active">
  <div class="landing-seal">⚖</div>
  <h1 class="landing-title">Barangay Integrated Portal</h1>
  <p class="landing-brgy">Sample Barangay &middot; City of Davao</p>
  <p class="landing-sub">A unified platform for legislative transparency, civic issue monitoring, and community engagement.</p>
  <div style="height:36px"></div>
  <div class="landing-cards">
    <div class="landing-card" onclick="showLogin('resident')">
      <div class="lc-icon" style="background:rgba(201,149,42,0.18)">👤</div>
      <div class="lc-title">Resident Portal</div>
      <div class="lc-desc">View ordinances, submit civic issues, and track your reports</div>
    </div>
    <div class="landing-card" onclick="showLogin('official')">
      <div class="lc-icon" style="background:rgba(15,110,86,0.18)">🏛</div>
      <div class="lc-title">Officials &amp; Staff</div>
      <div class="lc-desc">Manage legislative records and process civic complaints</div>
    </div>
    <div class="landing-card" onclick="showLogin('admin')">
      <div class="lc-icon" style="background:rgba(163,45,45,0.18)">⚙</div>
      <div class="lc-title">Administrator</div>
      <div class="lc-desc">Full system access, analytics, and user management</div>
    </div>
  </div>
  <button class="btn-ghost" onclick="showScreen('s-register')">New Resident? Register Here →</button>
  <p class="landing-footer" style="margin-top:32px">Powered by PHP 8.4 &middot; MySQL 8.2.12 &middot; &copy; 2025 Sample Barangay</p>
</div>

<!-- ====== LOGIN ====== -->
<div id="s-login" class="screen">
  <div class="auth-box">
    <div class="auth-header">
      <div class="auth-seal">⚖</div>
      <h2 class="auth-title">Sign In</h2>
      <p class="auth-sub" id="login-sub">Access your resident portal</p>
    </div>
    <div class="role-tabs">
      <button class="role-tab active" id="rt-resident" onclick="setLoginRole('resident')">Resident</button>
      <button class="role-tab" id="rt-official" onclick="setLoginRole('official')">Official / Staff</button>
    </div>
    <div class="form-group">
      <label class="form-label">Email Address</label>
      <input class="form-input" type="email" placeholder="juan.delacruz@email.com">
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <input class="form-input" type="password" placeholder="••••••••">
    </div>
    <button class="btn-primary" id="login-btn" onclick="doLogin()">Sign In to Portal</button>
    <button class="btn-secondary" onclick="showScreen('s-landing')">← Back to Home</button>
    <p class="auth-switch">No account? <a onclick="showScreen('s-register')">Register as Resident</a></p>
  </div>
</div>

<!-- ====== REGISTER ====== -->
<div id="s-register" class="screen">
  <div class="auth-box" style="max-width:500px">
    <div class="auth-header">
      <div class="auth-seal">📋</div>
      <h2 class="auth-title">Resident Registration</h2>
      <p class="auth-sub">Create your barangay profile to access the portal</p>
    </div>
    <form action="resident_register.php" method="POST" id="register-form">
      <div class="form-row">
        <div class="form-group"><label class="form-label">First Name</label><input class="form-input" type="text" id="first_name" placeholder="Juan" required></div>
        <div class="form-group"><label class="form-label">Last Name</label><input class="form-input" type="text" id="last_name" placeholder="Dela Cruz" required></div>
      </div>
      <div class="form-group"><label class="form-label">Email Address</label><input class="form-input" type="email" name="email" placeholder="juan.delacruz@email.com" required></div>
      <div class="form-group"><label class="form-label">Contact Number</label><input class="form-input" type="tel" name="phone" placeholder="+63 9XX XXX XXXX" required></div>
      <div class="form-group"><label class="form-label">Home Address</label><input class="form-input" type="text" name="address" placeholder="Purok, Street, Sample Barangay" required></div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Valid ID Type</label>
          <select class="form-input" name="id_type" style="cursor:pointer" required>
            <option value="">-- Select ID Type --</option>
            <option value="PhilSys ID">PhilSys ID</option><option value="Barangay ID">Barangay ID</option><option value="Voter's ID">Voter's ID</option><option value="Postal ID">Postal ID</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">ID Number</label><input class="form-input" name="identification" placeholder="XXXX-XXXX-XXXX" required></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Password</label><input class="form-input" type="password" name="password" placeholder="••••••••" required></div>
        <div class="form-group"><label class="form-label">Confirm Password</label><input class="form-input" type="password" name="password_confirm" placeholder="••••••••" required></div>
      </div>
      <div class="alert alert-warn">⚠ Your residency will be verified by barangay staff before full access is granted. This may take 1–2 business days.</div>
      <input type="hidden" name="full_name" id="full_name_hidden">
      <button type="submit" class="btn-primary">Submit Registration</button>
      <button type="button" class="btn-secondary" onclick="showScreen('s-login')">← Back to Sign In</button>
    </form>
  </div>
</div>

<script>
document.getElementById('register-form').addEventListener('submit', function(e) {
  var firstName = document.getElementById('first_name').value;
  var lastName = document.getElementById('last_name').value;
  document.getElementById('full_name_hidden').value = firstName + ' ' + lastName;
});
</script>

<!-- ====== RESIDENT PORTAL ====== -->
<div id="s-resident" class="screen">
  <button class="hamburger" onclick="toggleSidebar('sb-resident')">☰</button>
  <div class="sidebar" id="sb-resident">
    <div class="sidebar-brand">
      <div class="sb-seal">⚖</div>
      <div class="sb-name">Sample Barangay</div>
      <div class="sb-role">Resident Portal</div>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-section">Main</div>
      <div class="nav-item active" id="rn-dashboard" onclick="showPane('r','dashboard','rn-dashboard')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg>
        Dashboard
      </div>
      <div class="nav-section">Legislative</div>
      <div class="nav-item" id="rn-ordinances" onclick="showPane('r','ordinances','rn-ordinances')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M2 2h12v12H2V2zm1 1v10h10V3H3zm2 2h6v1H5V5zm0 2h6v1H5V7zm0 2h4v1H5V9z"/></svg>
        Ordinances &amp; Resolutions
      </div>
      <div class="nav-section">Civic Issues</div>
      <div class="nav-item" id="rn-submit" onclick="showPane('r','submit','rn-submit')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a7 7 0 100 14A7 7 0 008 1zm1 10H7V7h2v4zm0-6H7V3h2v2z"/></svg>
        Submit Issue
      </div>
      <div class="nav-item" id="rn-myissues" onclick="showPane('r','myissues','rn-myissues')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M1 3h14v2H1V3zm0 4h14v2H1V7zm0 4h10v2H1v-2z"/></svg>
        My Reports
      </div>
      <div class="nav-item" id="rn-notifs" onclick="showPane('r','notifs','rn-notifs')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a5 5 0 00-5 5v3l-1.5 2H14.5L13 9V6a5 5 0 00-5-5zm-1 13a1 1 0 002 0H7z"/></svg>
        Notifications
      </div>
    </nav>
    <div class="sidebar-footer">
      <div class="sb-user">
        <div class="sb-avatar">JD</div>
        <div>
          <div class="sb-uname">Juan Dela Cruz</div>
          <div class="sb-logout" onclick="showScreen('s-landing')">Sign out</div>
        </div>
      </div>
    </div>
  </div>

  <div class="main">
    <!-- RESIDENT DASHBOARD -->
    <div id="r-dashboard" class="r-pane">
      <div class="page-header">
        <h1 class="page-title">Welcome back, Juan</h1>
        <p class="page-sub">Sample Barangay &middot; Verified Resident since January 2024</p>
      </div>
      <div class="stat-grid">
        <div class="stat-card"><div class="stat-label">My Reports</div><div class="stat-val">4</div><div class="stat-delta">2 in progress</div></div>
        <div class="stat-card"><div class="stat-label">Resolved</div><div class="stat-val">2</div><div class="stat-delta">↑ 1 this month</div></div>
        <div class="stat-card"><div class="stat-label">Ordinances</div><div class="stat-val">47</div><div class="stat-delta">3 new this year</div></div>
        <div class="stat-card"><div class="stat-label">Status</div><div class="stat-val" style="font-size:14px;color:var(--teal)">Verified ✓</div><div class="stat-delta">Active resident</div></div>
      </div>
      <div class="grid-2">
        <div class="card">
          <div class="card-title">Recent Reports <button class="card-action" onclick="showPane('r','myissues','rn-myissues')">View all →</button></div>
          <div class="issue-card" onclick="openIssueModal()">
            <div class="issue-top"><div><div class="issue-title">Pothole on Purok 3 road</div><div class="issue-meta">Submitted Apr 8 &middot; Infrastructure</div></div><span class="badge badge-progress">In Progress</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:60%"></div></div>
          </div>
          <div class="issue-card">
            <div class="issue-top"><div><div class="issue-title">Broken streetlight near Sitio 5</div><div class="issue-meta">Submitted Apr 3 &middot; Infrastructure</div></div><span class="badge badge-pending">Pending</span></div>
          </div>
        </div>
        <div class="card">
          <div class="card-title">Latest Ordinances <button class="card-action" onclick="showPane('r','ordinances','rn-ordinances')">Browse all →</button></div>
          <div class="ordi-card"><div class="ordi-num">ORD<br>2025-12</div><div><div class="ordi-title">Waste Segregation Compliance Ordinance</div><div class="ordi-date">Enacted March 15, 2025</div></div></div>
          <div class="ordi-card"><div class="ordi-num">RES<br>2025-08</div><div><div class="ordi-title">Resolution on Community Health Programs</div><div class="ordi-date">Passed February 28, 2025</div></div></div>
          <div class="ordi-card"><div class="ordi-num">ORD<br>2025-09</div><div><div class="ordi-title">Curfew Hours for Minors Ordinance</div><div class="ordi-date">Enacted January 20, 2025</div></div></div>
        </div>
      </div>
    </div>

    <!-- ORDINANCES -->
    <div id="r-ordinances" class="r-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">Ordinances &amp; Resolutions</h1><p class="page-sub">Browse the legislative repository of Sample Barangay</p></div>
      <div class="search-bar">
        <input class="search-input" placeholder="Search ordinances, resolutions, keywords...">
        <select class="form-input" style="width:auto;cursor:pointer"><option>All Types</option><option>Ordinances</option><option>Resolutions</option></select>
        <button class="search-btn">Search</button>
      </div>
      <div class="tab-bar">
        <div class="tab active">All (47)</div><div class="tab">Ordinances (29)</div><div class="tab">Resolutions (18)</div>
      </div>
      <div class="ordi-card" style="padding:16px"><div class="ordi-num">ORD<br>2025-12</div><div style="flex:1"><div style="display:flex;align-items:center;gap:8px;margin-bottom:4px"><div class="ordi-title">Waste Segregation Compliance Ordinance</div><span class="badge badge-ordinance">Ordinance</span></div><div class="ordi-date">Enacted March 15, 2025 &middot; Committee on Environment</div><p style="font-size:12px;color:var(--muted);margin-top:6px">Mandates proper waste segregation in all households within the barangay, imposing penalties for non-compliance.</p></div></div>
      <div class="ordi-card" style="padding:16px"><div class="ordi-num">RES<br>2025-08</div><div style="flex:1"><div style="display:flex;align-items:center;gap:8px;margin-bottom:4px"><div class="ordi-title">Resolution on Community Health Programs</div><span class="badge badge-resolution">Resolution</span></div><div class="ordi-date">Passed February 28, 2025 &middot; Committee on Health</div><p style="font-size:12px;color:var(--muted);margin-top:6px">Endorsing the expansion of free medical consultation services every first Saturday of the month.</p></div></div>
      <div class="ordi-card" style="padding:16px"><div class="ordi-num">ORD<br>2025-09</div><div style="flex:1"><div style="display:flex;align-items:center;gap:8px;margin-bottom:4px"><div class="ordi-title">Curfew Hours for Minors Ordinance</div><span class="badge badge-ordinance">Ordinance</span></div><div class="ordi-date">Enacted January 20, 2025 &middot; Committee on Peace &amp; Order</div><p style="font-size:12px;color:var(--muted);margin-top:6px">Sets curfew hours for minors aged below 18 from 10:00 PM to 5:00 AM unless accompanied by a parent or guardian.</p></div></div>
      <div class="ordi-card" style="padding:16px"><div class="ordi-num">RES<br>2024-21</div><div style="flex:1"><div style="display:flex;align-items:center;gap:8px;margin-bottom:4px"><div class="ordi-title">Resolution Supporting Anti-Plastic Campaign</div><span class="badge badge-resolution">Resolution</span></div><div class="ordi-date">Passed November 5, 2024 &middot; Committee on Environment</div><p style="font-size:12px;color:var(--muted);margin-top:6px">Supports the city-wide anti-single-use plastic initiative and directs all barangay stores to comply.</p></div></div>
      <div class="ordi-card" style="padding:16px"><div class="ordi-num">ORD<br>2024-18</div><div style="flex:1"><div style="display:flex;align-items:center;gap:8px;margin-bottom:4px"><div class="ordi-title">Barangay Livelihood Support Program</div><span class="badge badge-ordinance">Ordinance</span></div><div class="ordi-date">Enacted September 12, 2024 &middot; Committee on Livelihood</div><p style="font-size:12px;color:var(--muted);margin-top:6px">Establishes a seed-funding program for micro-enterprise development among qualified barangay residents.</p></div></div>
    </div>

    <!-- SUBMIT ISSUE -->
    <div id="r-submit" class="r-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">Submit a Civic Issue</h1><p class="page-sub">Report concerns to your barangay officials</p></div>
      <div class="card">
        <div class="card-title">Issue Category</div>
        <div class="report-type-grid">
          <div class="rtype-btn active" onclick="setRType(this)"><div class="rtype-icon">🛣</div>Infrastructure</div>
          <div class="rtype-btn" onclick="setRType(this)"><div class="rtype-icon">🗑</div>Waste Mgmt</div>
          <div class="rtype-btn" onclick="setRType(this)"><div class="rtype-icon">🚨</div>Peace &amp; Order</div>
          <div class="rtype-btn" onclick="setRType(this)"><div class="rtype-icon">💡</div>Utilities</div>
          <div class="rtype-btn" onclick="setRType(this)"><div class="rtype-icon">🌿</div>Environment</div>
          <div class="rtype-btn" onclick="setRType(this)"><div class="rtype-icon">📋</div>Other</div>
        </div>
        <div class="form-group"><label class="form-label">Issue Title</label><input class="form-input" placeholder="Brief description of the issue"></div>
        <div class="form-group"><label class="form-label">Detailed Description</label><textarea class="form-input" rows="3" placeholder="Describe the issue in detail — what, when, and how it affects the community..."></textarea></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Location / Purok</label><input class="form-input" placeholder="e.g. Purok 3, near the covered court"></div>
          <div class="form-group"><label class="form-label">Urgency Level</label><select class="form-input" style="cursor:pointer"><option>Normal</option><option>Moderate</option><option>Urgent</option><option>Emergency</option></select></div>
        </div>
        <div class="form-group"><label class="form-label">Photo Evidence</label><div class="upload-zone">📷 Tap to upload photos (JPG, PNG &middot; Max 5MB each)</div></div>
        <button class="btn-primary" onclick="showSubmitSuccess()">Submit Report</button>
      </div>
    </div>

    <!-- MY ISSUES -->
    <div id="r-myissues" class="r-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">My Reports</h1><p class="page-sub">Track the real-time status of your submitted civic issues</p></div>
      <div class="issue-card" onclick="openIssueModal()">
        <div class="issue-top"><div><div class="issue-title">Pothole on Purok 3 road</div><div class="issue-meta">Submitted Apr 8, 2025 &middot; Infrastructure &middot; Ticket #2025-041</div></div><span class="badge badge-progress">In Progress</span></div>
        <div style="font-size:12px;color:var(--muted);margin-top:6px">Assigned to Committee on Infrastructure &middot; 60% resolved</div>
        <div class="progress-bar"><div class="progress-fill" style="width:60%"></div></div>
      </div>
      <div class="issue-card">
        <div class="issue-top"><div><div class="issue-title">Broken streetlight near Sitio 5</div><div class="issue-meta">Submitted Apr 3, 2025 &middot; Infrastructure &middot; Ticket #2025-038</div></div><span class="badge badge-pending">Pending</span></div>
        <div style="font-size:12px;color:var(--muted);margin-top:6px">Awaiting assignment to committee</div>
      </div>
      <div class="issue-card">
        <div class="issue-top"><div><div class="issue-title">Illegal dumping behind covered court</div><div class="issue-meta">Submitted Mar 22, 2025 &middot; Waste Management &middot; Ticket #2025-029</div></div><span class="badge badge-resolved">Resolved</span></div>
        <div style="font-size:12px;color:var(--teal);margin-top:6px">✓ Resolved on April 1, 2025 — Area cleaned and signage installed</div>
      </div>
      <div class="issue-card">
        <div class="issue-top"><div><div class="issue-title">Noise disturbance Purok 6 nightly</div><div class="issue-meta">Submitted Mar 10, 2025 &middot; Peace &amp; Order &middot; Ticket #2025-019</div></div><span class="badge badge-resolved">Resolved</span></div>
        <div style="font-size:12px;color:var(--teal);margin-top:6px">✓ Resolved on March 18, 2025 — Community mediation conducted</div>
      </div>
    </div>

    <!-- NOTIFICATIONS -->
    <div id="r-notifs" class="r-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">Notifications</h1><p class="page-sub">Automated updates from barangay officials on your reports</p></div>
      <div class="card">
        <div class="notif-item"><div class="notif-dot"></div><div><div class="notif-text">Your report <strong>#2025-041</strong> (Pothole on Purok 3) has been assigned to the Committee on Infrastructure. Expected resolution within 7 days.</div><div class="notif-time">Apr 9, 2025 &middot; 2:34 PM</div></div></div>
        <div class="notif-item"><div class="notif-dot"></div><div><div class="notif-text">New ordinance enacted: <strong>Waste Segregation Compliance Ordinance (ORD 2025-12)</strong>. This affects all households in the barangay.</div><div class="notif-time">Mar 16, 2025 &middot; 10:00 AM</div></div></div>
        <div class="notif-item"><div class="notif-dot read"></div><div><div class="notif-text">Your report <strong>#2025-029</strong> has been marked <strong>Resolved</strong>. Area cleaned and informational signage installed. Thank you for your report!</div><div class="notif-time">Apr 1, 2025 &middot; 4:15 PM</div></div></div>
        <div class="notif-item"><div class="notif-dot read"></div><div><div class="notif-text">Community General Assembly scheduled on <strong>April 20, 2025 at 8:00 AM</strong> at the Barangay Hall. All residents are encouraged to attend.</div><div class="notif-time">Mar 28, 2025 &middot; 9:00 AM</div></div></div>
      </div>
    </div>
  </div>

  <!-- Issue Detail Modal -->
  <div class="modal-overlay" id="issue-modal" onclick="handleModalClick(event,'issue-modal')">
    <div class="modal-box">
      <button class="modal-close" onclick="closeModal('issue-modal')">✕</button>
      <h2 class="modal-title">Pothole on Purok 3 road</h2>
      <p class="modal-sub">Ticket #2025-041 &middot; Infrastructure</p>
      <div class="detail-row"><span class="detail-key">Status</span><span class="detail-val"><span class="badge badge-progress">In Progress</span></span></div>
      <div class="detail-row"><span class="detail-key">Submitted</span><span class="detail-val">April 8, 2025</span></div>
      <div class="detail-row"><span class="detail-key">Location</span><span class="detail-val">Purok 3, near barangay road junction</span></div>
      <div class="detail-row"><span class="detail-key">Assigned to</span><span class="detail-val">Committee on Infrastructure</span></div>
      <div class="detail-row"><span class="detail-key">Urgency</span><span class="detail-val">Moderate</span></div>
      <div class="detail-row"><span class="detail-key">Expected resolution</span><span class="detail-val">April 15, 2025</span></div>
      <div class="tl-section">
        <div class="tl-label-head">Progress Timeline</div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--teal)"></div><div><div style="font-size:13px;font-weight:500;color:var(--navy)">Report submitted</div><div style="font-size:11px;color:var(--muted);margin-top:2px">Apr 8, 2025 &middot; 11:20 AM</div></div></div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--teal)"></div><div><div style="font-size:13px;font-weight:500;color:var(--navy)">Assigned to Infrastructure Committee</div><div style="font-size:11px;color:var(--muted);margin-top:2px">Apr 9, 2025 &middot; 9:00 AM</div></div></div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--teal)"></div><div><div style="font-size:13px;font-weight:500;color:var(--navy)">Site inspection conducted</div><div style="font-size:11px;color:var(--muted);margin-top:2px">Apr 10, 2025 &middot; 2:00 PM</div></div></div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--amber)"></div><div><div style="font-size:13px;font-weight:500;color:var(--navy)">Repair works ongoing</div><div style="font-size:11px;color:var(--muted);margin-top:2px">Apr 12, 2025 &middot; In progress</div></div></div>
        <div class="tl-item"><div class="tl-dot" style="background:var(--border)"></div><div><div style="font-size:13px;font-weight:500;color:var(--muted)">Resolution &amp; closure</div><div style="font-size:11px;color:var(--muted);margin-top:2px">Pending</div></div></div>
      </div>
    </div>
  </div>
</div>

<!-- ====== OFFICIALS / ADMIN PORTAL ====== -->
<div id="s-admin" class="screen">
  <button class="hamburger" onclick="toggleSidebar('sb-admin')">☰</button>
  <div class="sidebar" id="sb-admin">
    <div class="sidebar-brand">
      <div class="sb-seal">🏛</div>
      <div class="sb-name">Sample Barangay</div>
      <div class="sb-role">Officials Portal</div>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-section">Main</div>
      <div class="nav-item active" id="an-adashboard" onclick="showPane('a','adashboard','an-adashboard')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg>
        Dashboard
      </div>
      <div class="nav-section">Legislative</div>
      <div class="nav-item" id="an-alegislative" onclick="showPane('a','alegislative','an-alegislative')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M2 2h12v12H2V2zm1 1v10h10V3H3zm2 2h6v1H5V5zm0 2h6v1H5V7zm0 2h4v1H5V9z"/></svg>
        Legislative Database
      </div>
      <div class="nav-section">Civic Issues</div>
      <div class="nav-item" id="an-aissues" onclick="showPane('a','aissues','an-aissues')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a7 7 0 100 14A7 7 0 008 1zm1 10H7V7h2v4zm0-6H7V3h2v2z"/></svg>
        Civic Reports
      </div>
    </nav>
    <div class="sidebar-footer">
      <div class="sb-user">
        <div class="sb-avatar" style="background:var(--teal-light);color:var(--teal)">MS</div>
        <div>
          <div class="sb-uname">Maria Santos</div>
          <div class="sb-logout" onclick="showScreen('s-landing')">Sign out</div>
        </div>
      </div>
    </div>
  </div>
  <div class="main">
    <div id="a-adashboard" class="a-pane">
      <div class="page-header"><h1 class="page-title">Officials Dashboard</h1><p class="page-sub">Barangay Secretary &middot; Committee on Infrastructure &middot; Role-based Access</p></div>
      <div class="stat-grid">
        <div class="stat-card"><div class="stat-label">Pending Reports</div><div class="stat-val" style="color:var(--amber)">12</div><div class="stat-delta">Needs assignment</div></div>
        <div class="stat-card"><div class="stat-label">In Progress</div><div class="stat-val" style="color:var(--blue)">8</div><div class="stat-delta">Assigned to committees</div></div>
        <div class="stat-card"><div class="stat-label">Resolved (Month)</div><div class="stat-val" style="color:var(--teal)">15</div><div class="stat-delta">↑ 3 from last month</div></div>
        <div class="stat-card"><div class="stat-label">Avg. Response</div><div class="stat-val">3.2d</div><div class="stat-delta">↓ 0.5d improved</div></div>
      </div>
      <div class="grid-2">
        <div class="card">
          <div class="card-title">Pending Reports <button class="card-action" onclick="showPane('a','aissues','an-aissues')">Manage all →</button></div>
          <div class="overflow-table">
            <table class="data-table">
              <thead><tr><th>Ticket</th><th>Issue</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>
                <tr><td>#2025-042</td><td>Clogged drainage Purok 5</td><td><span class="badge badge-pending">Pending</span></td><td><button class="act act-navy">Assign</button></td></tr>
                <tr><td>#2025-040</td><td>Illegal vendor stall</td><td><span class="badge badge-pending">Pending</span></td><td><button class="act act-navy">Assign</button></td></tr>
                <tr><td>#2025-038</td><td>Broken streetlight</td><td><span class="badge badge-pending">Pending</span></td><td><button class="act act-navy">Assign</button></td></tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card">
          <div class="card-title">Recent Legislative Actions</div>
          <div class="ordi-card"><div class="ordi-num" style="background:var(--teal);color:#E1F5EE">ORD<br>2025-12</div><div><div class="ordi-title">Waste Segregation Compliance</div><div class="ordi-date">Uploaded Mar 15, 2025 &middot; Secretary Santos</div></div></div>
          <div class="ordi-card"><div class="ordi-num" style="background:var(--teal);color:#E1F5EE">RES<br>2025-08</div><div><div class="ordi-title">Community Health Programs</div><div class="ordi-date">Uploaded Feb 28, 2025 &middot; Secretary Santos</div></div></div>
          <button class="btn-secondary" style="margin-top:10px" onclick="showPane('a','alegislative','an-alegislative')">Manage Legislative Database</button>
        </div>
      </div>
    </div>

    <div id="a-alegislative" class="a-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">Legislative Database</h1><p class="page-sub">Upload, categorize, and manage ordinances and resolutions</p></div>
      <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
        <button class="btn-primary" style="width:auto;padding:10px 20px">+ Upload Ordinance</button>
        <button class="btn-secondary" style="width:auto;padding:10px 20px;margin-top:0">+ Add Resolution</button>
        <div style="flex:1"></div>
        <input id="legislation-search" class="search-input" placeholder="Search..." style="max-width:220px">
      </div>
      <p id="legislation-search-empty" style="display:none;margin-top:0;margin-bottom:16px;color:var(--muted);font-size:0.95rem">No legislation matched your search.</p>
      <div class="card" style="padding:0;overflow:hidden">
        <div class="overflow-table">
          <table class="data-table">
            <thead><tr><th>Number</th><th>Title</th><th>Type</th><th>Committee</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody id="legislation-table-body">
              <tr><td>ORD-2025-12</td><td>Waste Segregation Compliance Ordinance</td><td><span class="badge badge-ordinance">Ordinance</span></td><td>Environment</td><td>Mar 15</td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-muted">View</button></td></tr>
              <tr><td>RES-2025-08</td><td>Resolution on Community Health Programs</td><td><span class="badge badge-resolution">Resolution</span></td><td>Health</td><td>Feb 28</td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-muted">View</button></td></tr>
              <tr><td>ORD-2025-09</td><td>Curfew Hours for Minors Ordinance</td><td><span class="badge badge-ordinance">Ordinance</span></td><td>Peace &amp; Order</td><td>Jan 20</td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-muted">View</button></td></tr>
              <tr><td>RES-2024-21</td><td>Resolution Supporting Anti-Plastic Campaign</td><td><span class="badge badge-resolution">Resolution</span></td><td>Environment</td><td>Nov 5</td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-muted">View</button></td></tr>
              <tr><td>ORD-2024-18</td><td>Barangay Livelihood Support Program</td><td><span class="badge badge-ordinance">Ordinance</span></td><td>Livelihood</td><td>Sep 12</td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-muted">View</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div id="a-aissues" class="a-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">Civic Issue Reports</h1><p class="page-sub">Review, assign to committees, and resolve civic complaints from residents</p></div>
      <div class="tab-bar">
        <div class="tab active">All (20)</div><div class="tab">Pending (12)</div><div class="tab">In Progress (8)</div><div class="tab">Resolved (15)</div>
      </div>
      <div class="card" style="padding:0;overflow:hidden">
        <div class="overflow-table">
          <table class="data-table">
            <thead><tr><th>Ticket</th><th>Issue</th><th>Category</th><th>Resident</th><th>Status</th><th>Assigned To</th><th>Actions</th></tr></thead>
            <tbody>
              <tr><td>#2025-042</td><td>Clogged drainage Purok 5</td><td>Infrastructure</td><td>Rey Gomez</td><td><span class="badge badge-pending">Pending</span></td><td>—</td><td><button class="act act-navy">Assign</button></td></tr>
              <tr><td>#2025-041</td><td>Pothole on Purok 3 road</td><td>Infrastructure</td><td>Juan D.C.</td><td><span class="badge badge-progress">In Progress</span></td><td>Infra. Cmte.</td><td><button class="act act-navy">Update</button></td></tr>
              <tr><td>#2025-040</td><td>Illegal vendor blocking road</td><td>Peace &amp; Order</td><td>Ana Reyes</td><td><span class="badge badge-pending">Pending</span></td><td>—</td><td><button class="act act-navy">Assign</button></td></tr>
              <tr><td>#2025-038</td><td>Broken streetlight Sitio 5</td><td>Infrastructure</td><td>Juan D.C.</td><td><span class="badge badge-pending">Pending</span></td><td>—</td><td><button class="act act-navy">Assign</button></td></tr>
              <tr><td>#2025-029</td><td>Illegal dumping covered court</td><td>Waste Mgmt</td><td>Juan D.C.</td><td><span class="badge badge-resolved">Resolved</span></td><td>Env. Cmte.</td><td><button class="act act-muted">View</button></td></tr>
              <tr><td>#2025-019</td><td>Noise disturbance Purok 6</td><td>Peace &amp; Order</td><td>Juan D.C.</td><td><span class="badge badge-resolved">Resolved</span></td><td>P&amp;O Cmte.</td><td><button class="act act-muted">View</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ====== SUPER ADMIN ====== -->
<div id="s-superadmin" class="screen">
  <button class="hamburger" onclick="toggleSidebar('sb-super')">☰</button>
  <div class="sidebar" id="sb-super">
    <div class="sidebar-brand">
      <div class="sb-seal">⚙</div>
      <div class="sb-name">Sample Barangay</div>
      <div class="sb-role">System Administrator</div>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-section">Main</div>
      <div class="nav-item active" id="san-saoverview" onclick="showPane('sa','saoverview','san-saoverview')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg>
        System Overview
      </div>
      <div class="nav-section">Management</div>
      <div class="nav-item" id="san-sausers" onclick="showPane('sa','sausers','san-sausers')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><circle cx="6" cy="5" r="3"/><path d="M1 14c0-3 2-5 5-5s5 2 5 5"/><circle cx="12" cy="5" r="2"/><path d="M14 14c0-2-1-3.5-2-4"/></svg>
        User Management
      </div>
      <div class="nav-item" id="san-saanalytics" onclick="showPane('sa','saanalytics','san-saanalytics')">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M1 13l3-4 3 2 3-5 3 3V13H1z"/></svg>
        Analytics &amp; Reports
      </div>
    </nav>
    <div class="sidebar-footer">
      <div class="sb-user">
        <div class="sb-avatar" style="background:var(--red-light);color:var(--red)">PB</div>
        <div>
          <div class="sb-uname">Hon. Pedro Bautista</div>
          <div class="sb-logout" onclick="showScreen('s-landing')">Sign out</div>
        </div>
      </div>
    </div>
  </div>
  <div class="main">
    <div id="sa-saoverview" class="sa-pane">
      <div class="page-header"><h1 class="page-title">System Overview</h1><p class="page-sub">Punong Barangay &middot; Full administrative access to all modules</p></div>
      <div class="stat-grid">
        <div class="stat-card"><div class="stat-label">Total Residents</div><div class="stat-val">1,284</div><div class="stat-delta">↑ 23 this month</div></div>
        <div class="stat-card"><div class="stat-label">Verified</div><div class="stat-val">1,198</div><div class="stat-delta">93.3% verified</div></div>
        <div class="stat-card"><div class="stat-label">Active Officials</div><div class="stat-val">18</div><div class="stat-delta">Across 7 committees</div></div>
        <div class="stat-card"><div class="stat-label">Issues YTD</div><div class="stat-val">87</div><div class="stat-delta">76 resolved</div></div>
        <div class="stat-card"><div class="stat-label">Ordinances</div><div class="stat-val">29</div><div class="stat-delta">Active in repository</div></div>
        <div class="stat-card"><div class="stat-label">Avg Response</div><div class="stat-val">3.2d</div><div class="stat-delta">↓ improved</div></div>
      </div>
      <div class="card">
        <div class="card-title">Pending Verifications <button class="card-action" onclick="showPane('sa','sausers','san-sausers')">Manage all →</button></div>
        <div class="overflow-table">
          <table class="data-table">
            <thead><tr><th>Name</th><th>Submitted</th><th>ID Type</th><th>Action</th></tr></thead>
            <tbody>
              <tr><td>Carina Flores</td><td>Apr 12, 2025</td><td>PhilSys ID</td><td><button class="act act-teal">Approve</button> &middot; <button class="act act-red">Reject</button></td></tr>
              <tr><td>Ronald Tan</td><td>Apr 11, 2025</td><td>Voter's ID</td><td><button class="act act-teal">Approve</button> &middot; <button class="act act-red">Reject</button></td></tr>
              <tr><td>Shiela Mendoza</td><td>Apr 10, 2025</td><td>Barangay ID</td><td><button class="act act-teal">Approve</button> &middot; <button class="act act-red">Reject</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div id="sa-sausers" class="sa-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">User Management</h1><p class="page-sub">Authenticate, manage, and control role-based access for all users</p></div>
      <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center">
        <button class="btn-primary" style="width:auto;padding:10px 20px">+ Add Official</button>
        <input class="search-input" placeholder="Search users..." style="max-width:240px">
      </div>
      <div class="tab-bar">
        <div class="tab active">All Users (1,302)</div><div class="tab">Residents (1,284)</div><div class="tab">Officials (18)</div><div class="tab">Pending (12)</div>
      </div>
      <div class="card" style="padding:0;overflow:hidden">
        <div class="overflow-table">
          <table class="data-table">
            <thead><tr><th>Name</th><th>Role</th><th>Committee</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <tr><td>Maria Santos</td><td>Barangay Secretary</td><td>All committees</td><td><span class="badge badge-resolved">Active</span></td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-red">Disable</button></td></tr>
              <tr><td>Roberto Cruz</td><td>Kagawad</td><td>Infrastructure</td><td><span class="badge badge-resolved">Active</span></td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-red">Disable</button></td></tr>
              <tr><td>Luz Peralta</td><td>Kagawad</td><td>Health</td><td><span class="badge badge-resolved">Active</span></td><td><button class="act act-navy">Edit</button> &middot; <button class="act act-red">Disable</button></td></tr>
              <tr><td>Juan Dela Cruz</td><td>Resident</td><td>—</td><td><span class="badge badge-resolved">Verified</span></td><td><button class="act act-navy">View</button> &middot; <button class="act act-red">Suspend</button></td></tr>
              <tr><td>Carina Flores</td><td>Resident</td><td>—</td><td><span class="badge badge-pending">Pending</span></td><td><button class="act act-teal">Approve</button> &middot; <button class="act act-red">Reject</button></td></tr>
              <tr><td>Ronald Tan</td><td>Resident</td><td>—</td><td><span class="badge badge-pending">Pending</span></td><td><button class="act act-teal">Approve</button> &middot; <button class="act act-red">Reject</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div id="sa-saanalytics" class="sa-pane" style="display:none">
      <div class="page-header"><h1 class="page-title">Analytics &amp; Reports</h1><p class="page-sub">Comprehensive system performance, civic data, and legislative tracking</p></div>
      <div class="grid-2">
        <div class="card">
          <div class="card-title">Issues by Category (2025)</div>
          <div class="bar-chart">
            <div class="bar-col"><div class="bar-val">32</div><div class="bar" style="height:80%;background:var(--navy)"></div><div class="bar-lbl">Infra</div></div>
            <div class="bar-col"><div class="bar-val">18</div><div class="bar" style="height:45%;background:var(--teal)"></div><div class="bar-lbl">Waste</div></div>
            <div class="bar-col"><div class="bar-val">12</div><div class="bar" style="height:30%;background:var(--amber)"></div><div class="bar-lbl">P&amp;O</div></div>
            <div class="bar-col"><div class="bar-val">8</div><div class="bar" style="height:20%;background:var(--blue)"></div><div class="bar-lbl">Utility</div></div>
            <div class="bar-col"><div class="bar-val">6</div><div class="bar" style="height:15%;background:var(--teal-light);border:0.5px solid var(--teal)"></div><div class="bar-lbl">Env</div></div>
            <div class="bar-col"><div class="bar-val">11</div><div class="bar" style="height:27%;background:var(--muted)"></div><div class="bar-lbl">Other</div></div>
          </div>
        </div>
        <div class="card">
          <div class="card-title">Resolution Status (YTD)</div>
          <div class="donut-wrap">
            <svg width="96" height="96" viewBox="0 0 96 96">
              <circle cx="48" cy="48" r="36" fill="none" stroke="#E5E7EB" stroke-width="14"/>
              <circle cx="48" cy="48" r="36" fill="none" stroke="var(--teal)" stroke-width="14" stroke-dasharray="175 51" stroke-dashoffset="27" stroke-linecap="round"/>
              <circle cx="48" cy="48" r="36" fill="none" stroke="var(--blue)" stroke-width="14" stroke-dasharray="40 186" stroke-dashoffset="-148" stroke-linecap="round"/>
              <circle cx="48" cy="48" r="36" fill="none" stroke="var(--amber)" stroke-width="14" stroke-dasharray="11 215" stroke-dashoffset="-188" stroke-linecap="round"/>
              <text x="48" y="52" text-anchor="middle" font-size="14" font-weight="500" fill="var(--navy)" font-family="DM Sans,sans-serif">87%</text>
            </svg>
            <div class="donut-legend">
              <div class="legend-item"><div class="legend-dot" style="background:var(--teal)"></div>Resolved — 76</div>
              <div class="legend-item"><div class="legend-dot" style="background:var(--blue)"></div>In Progress — 8</div>
              <div class="legend-item"><div class="legend-dot" style="background:var(--amber)"></div>Pending — 12</div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-title">Committee Response Times</div>
          <table class="data-table">
            <thead><tr><th>Committee</th><th>Avg Days</th><th>Issues</th></tr></thead>
            <tbody>
              <tr><td>Infrastructure</td><td>3.5d</td><td>32</td></tr>
              <tr><td>Waste Management</td><td>2.1d</td><td>18</td></tr>
              <tr><td>Peace &amp; Order</td><td>1.8d</td><td>12</td></tr>
              <tr><td>Utilities</td><td>4.2d</td><td>8</td></tr>
              <tr><td>Environment</td><td>3.0d</td><td>6</td></tr>
            </tbody>
          </table>
        </div>
        <div class="card">
          <div class="card-title">Resident Registrations (Monthly)</div>
          <div class="bar-chart">
            <div class="bar-col"><div class="bar-val">18</div><div class="bar" style="height:50%;background:var(--navy-light)"></div><div class="bar-lbl">Nov</div></div>
            <div class="bar-col"><div class="bar-val">14</div><div class="bar" style="height:39%;background:var(--navy-light)"></div><div class="bar-lbl">Dec</div></div>
            <div class="bar-col"><div class="bar-val">22</div><div class="bar" style="height:61%;background:var(--navy-light)"></div><div class="bar-lbl">Jan</div></div>
            <div class="bar-col"><div class="bar-val">19</div><div class="bar" style="height:53%;background:var(--navy-light)"></div><div class="bar-lbl">Feb</div></div>
            <div class="bar-col"><div class="bar-val">25</div><div class="bar" style="height:69%;background:var(--navy-light)"></div><div class="bar-lbl">Mar</div></div>
            <div class="bar-col"><div class="bar-val">23</div><div class="bar" style="height:64%;background:var(--gold)"></div><div class="bar-lbl">Apr</div></div>
          </div>
        </div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:8px">
        <button class="btn-primary" style="width:auto;padding:10px 24px">Generate Full Report (PDF)</button>
        <button class="btn-secondary" style="width:auto;padding:10px 24px;margin-top:0">Export to CSV</button>
      </div>
    </div>
  </div>
</div>

<script>
var currentLoginRole='resident';

function showScreen(id){
  document.querySelectorAll('.screen').forEach(s=>s.classList.remove('active'));
  var el=document.getElementById(id);
  if(el)el.classList.add('active');
  document.querySelectorAll('.sidebar').forEach(s=>s.classList.remove('open'));
}

function showLogin(role){
  currentLoginRole=role;
  showScreen('s-login');
  var subs={resident:'Access your resident portal',official:'Access the officials management portal',admin:'Full system administrator access'};
  document.getElementById('login-sub').textContent=subs[role]||subs.resident;
  document.getElementById('rt-resident').classList.toggle('active',role==='resident');
  document.getElementById('rt-official').classList.toggle('active',role!=='resident');
}

function setLoginRole(role){
  currentLoginRole=role;
  document.getElementById('rt-resident').classList.toggle('active',role==='resident');
  document.getElementById('rt-official').classList.toggle('active',role!=='resident');
}

function doLogin(){
  if(currentLoginRole==='official')showScreen('s-admin');
  else if(currentLoginRole==='admin')showScreen('s-superadmin');
  else showScreen('s-resident');
}

function showPane(prefix,id,navId){
  document.querySelectorAll('.'+prefix+'-pane').forEach(p=>p.style.display='none');
  var pane=document.getElementById(prefix+'-'+id);
  if(pane)pane.style.display='block';
  if(navId){
    var sidebar=document.getElementById('sb-'+(prefix==='r'?'resident':prefix==='a'?'admin':'super'));
    if(sidebar)sidebar.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
    var nav=document.getElementById(navId);
    if(nav)nav.classList.add('active');
  }
  document.querySelectorAll('.sidebar').forEach(s=>s.classList.remove('open'));
}

function toggleSidebar(id){
  var sb=document.getElementById(id);
  if(sb)sb.classList.toggle('open');
}

function setRType(el){
  document.querySelectorAll('.rtype-btn').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
}

function openIssueModal(){
  document.getElementById('issue-modal').classList.add('open');
}

function closeModal(id){
  document.getElementById(id).classList.remove('open');
}

function handleModalClick(e,id){
  if(e.target===e.currentTarget)closeModal(id);
}

function showSubmitSuccess(){
  alert('Report submitted successfully!\nTicket #2025-043 created. You will receive a notification once it is assigned to a committee.');
}

function filterLegislationTable(){
  var queryInput = document.getElementById('legislation-search');
  if(!queryInput) return;
  var query = queryInput.value.trim().toLowerCase();
  var rows = document.querySelectorAll('#legislation-table-body tr');
  var visibleCount = 0;
  rows.forEach(function(row){
    var text = row.textContent.toLowerCase();
    var isMatch = query === '' || text.indexOf(query) !== -1;
    row.style.display = isMatch ? '' : 'none';
    if(isMatch) visibleCount++;
  });
  var emptyMessage = document.getElementById('legislation-search-empty');
  if(emptyMessage) emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
}

document.getElementById('legislation-search')?.addEventListener('input', filterLegislationTable);

document.querySelectorAll('.tab').forEach(function(tab){
  tab.addEventListener('click',function(){
    var bar=this.parentElement;
    bar.querySelectorAll('.tab').forEach(function(t){t.classList.remove('active')});
    this.classList.add('active');
  });
});
</script>
</body>
</html>
