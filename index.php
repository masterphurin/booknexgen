<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>รายชื่อผู้ติดต่อ</title>
  <script src="/_sdk/data_sdk.js"></script>
  <script src="/_sdk/element_sdk.js"></script>
  <style>
    body {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57, #ff9ff3, #54a0ff);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      min-height: 100%;
      color: #333;
      overflow-x: hidden;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    html { height: 100%; }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
      min-height: 100%;
      position: relative;
    }

    .floating-shapes {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
    }

    .shape {
      position: absolute;
      opacity: 0.1;
      animation: float 20s infinite linear;
    }

    .shape:nth-child(1) {
      top: 20%; left: 10%; width: 80px; height: 80px;
      background: linear-gradient(45deg, #ff6b6b, #ee5a24);
      border-radius: 50%;
      animation-delay: 0s;
    }

    .shape:nth-child(2) {
      top: 60%; left: 80%; width: 120px; height: 120px;
      background: linear-gradient(45deg, #74b9ff, #0984e3);
      border-radius: 20px;
      animation-delay: -5s;
    }

    .shape:nth-child(3) {
      top: 80%; left: 20%; width: 60px; height: 60px;
      background: linear-gradient(45deg, #fd79a8, #e84393);
      transform: rotate(45deg);
      animation-delay: -10s;
    }

    .shape:nth-child(4) {
      top: 30%; left: 70%; width: 100px; height: 100px;
      background: linear-gradient(45deg, #00b894, #00a085);
      border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
      animation-delay: -15s;
    }

    @keyframes float {
      0% { transform: translateY(0px) rotate(0deg); }
      33% { transform: translateY(-30px) rotate(120deg); }
      66% { transform: translateY(30px) rotate(240deg); }
      100% { transform: translateY(0px) rotate(360deg); }
    }

    .header {
      text-align: center;
      margin-bottom: 40px;
      color: white;
      animation: slideInDown 1s ease-out;
    }

    @keyframes slideInDown {
      from { opacity: 0; transform: translateY(-50px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .app-title {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 10px;
      text-shadow: 3px 3px 6px rgba(0,0,0,0.4);
      background: linear-gradient(45deg, #fff, #f8f9fa, #fff);
      background-size: 200% 200%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shimmer 3s ease-in-out infinite;
      position: relative;
    }

    @keyframes shimmer {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }

    .app-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 4px;
      background: linear-gradient(90deg, transparent, #fff, transparent);
      border-radius: 2px;
      animation: glow 2s ease-in-out infinite alternate;
    }

    @keyframes glow {
      from { box-shadow: 0 0 10px rgba(255,255,255,0.5); }
      to { box-shadow: 0 0 20px rgba(255,255,255,0.8), 0 0 30px rgba(255,255,255,0.6); }
    }

    .subtitle {
      font-size: 1.3rem;
      opacity: 0.95;
      font-weight: 400;
      animation: fadeInUp 1s ease-out 0.3s both;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 0.95; transform: translateY(0); }
    }

    .controls {
      display: flex;
      gap: 20px;
      margin-bottom: 30px;
      flex-wrap: wrap;
      align-items: center;
      animation: slideInLeft 1s ease-out 0.6s both;
    }

    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .search-box { flex: 1; min-width: 250px; position: relative; }
    .search-input {
      width: 100%; padding: 15px 50px 15px 20px;
      border: none; border-radius: 25px; font-size: 16px;
      background: rgba(255,255,255,0.95); box-shadow: 0 8px 32px rgba(0,0,0,0.1);
      backdrop-filter: blur(10px); transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
      border: 2px solid transparent;
    }

    .search-input:focus {
      outline: none; box-shadow: 0 15px 50px rgba(0,0,0,0.2),0 0 0 3px rgba(255,255,255,0.3);
      transform: translateY(-3px) scale(1.02); border: 2px solid rgba(255,255,255,0.5); background: rgba(255,255,255,1);
    }

    .search-icon { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: #666; font-size: 18px; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{transform:translateY(-50%) scale(1);} 50%{transform:translateY(-50%) scale(1.1);} }

    .add-btn {
      background: linear-gradient(45deg,#ff6b6b,#ee5a24,#ff6b6b);
      background-size: 200% 200%; color: white; border: none; padding: 15px 30px;
      border-radius: 25px; font-size: 16px; font-weight: 600; cursor: pointer;
      box-shadow: 0 8px 32px rgba(255,107,107,0.4);
      transition: all 0.4s cubic-bezier(0.4,0,0.2,1); position: relative; overflow: hidden;
      animation: buttonGlow 3s ease-in-out infinite;
    }
    @keyframes buttonGlow { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
    .add-btn::before { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,0.3),transparent); transition:left 0.5s; }
    .add-btn:hover::before { left:100%; }
    .add-btn:hover { transform:translateY(-4px) scale(1.05); box-shadow:0 15px 50px rgba(255,107,107,0.5),0 0 30px rgba(255,107,107,0.3); }
    .add-btn:active { transform:translateY(-2px) scale(1.02); }

    .contacts-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(350px,1fr)); gap:25px; margin-bottom:30px; animation: fadeInUp 1s ease-out 0.9s both; }
    .contact-card {
      background: rgba(255,255,255,0.95); border-radius: 25px; padding: 30px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1); backdrop-filter: blur(15px);
      border: 1px solid rgba(255,255,255,0.3); transition: all 0.5s cubic-bezier(0.4,0,0.2,1);
      position: relative; overflow: hidden; animation: cardSlideIn 0.6s ease-out both; animation-delay: calc(var(--card-index) * 0.1s);
    }
    @keyframes cardSlideIn { from{opacity:0; transform:translateY(50px) scale(0.9);} to{opacity:1; transform:translateY(0) scale(1);} }

    .contact-card::before { content:''; position:absolute; top:0; left:0; right:0; height:5px;
      background:linear-gradient(90deg,#ff6b6b,#4ecdc4,#45b7d1,#96ceb4,#feca57); background-size:300% 300%; animation: gradientMove 4s ease infinite; }
    @keyframes gradientMove { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }

    .contact-card::after { content:''; position:absolute; top:-50%; left:-50%; width:200%; height:200%;
      background:linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
      transform:rotate(45deg); transition: all 0.6s; opacity:0; }
    .contact-card:hover::after { animation: shine 0.6s ease-in-out; }
    @keyframes shine { 0%{transform:translateX(-100%) translateY(-100%) rotate(45deg); opacity:0;} 50%{opacity:1;} 100%{transform:translateX(100%) translateY(100%) rotate(45deg); opacity:0;} }

    .contact-card:hover { transform:translateY(-12px) scale(1.02); box-shadow:0 30px 60px rgba(0,0,0,0.2),0 0 50px rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.5); }
    .contact-card:active { transform:translateY(-8px) scale(1.01); }

    .contact-name { font-size:1.6rem; font-weight:800; color:#2c3e50; margin-bottom:18px; display:flex; align-items:center; gap:15px; animation:slideInRight 0.6s ease-out 0.2s both; }
    @keyframes slideInRight { from{opacity:0; transform:translateX(30px);} to{opacity:1; transform:translateX(0);} }

    .contact-info { display:flex; flex-direction:column; gap:12px; margin-bottom:25px; animation:fadeIn 0.6s ease-out 0.4s both; }
    @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }

    .contact-detail { display:flex; align-items:center; gap:15px; color:#555; font-size:15px; padding:8px 0; border-radius:10px; padding-left:5px; transition: all 0.3s ease; }
    .contact-detail:hover { background:rgba(255,255,255,0.5); transform:translateX(5px); padding-left:10px; }

    .contact-icon { width:35px; height:35px; display:flex; align-items:center; justify-content:center;
      background:linear-gradient(45deg,#ff6b6b,#4ecdc4); color:white; border-radius:50%; font-size:16px;
      transition: all 0.4s cubic-bezier(0.4,0,0.2,1); box-shadow:0 4px 15px rgba(0,0,0,0.1); animation: iconBounce 2s ease-in-out infinite; }
    @keyframes iconBounce { 0%,100%{transform:scale(1);} 50%{transform:scale(1.05);} }
    .contact-icon:hover { transform:scale(1.2) rotate(10deg); box-shadow:0 8px 25px rgba(0,0,0,0.2); }

    .contact-actions { display:flex; gap:12px; justify-content:flex-end; animation:slideInUp 0.6s ease-out 0.6s both; }
    @keyframes slideInUp { from{opacity:0; transform:translateY(20px);} to{opacity:1; transform:translateY(0);} }

    .edit-btn,.delete-btn { padding:10px 20px; border:none; border-radius:20px; font-size:13px; font-weight:700; cursor:pointer; transition:all 0.4s cubic-bezier(0.4,0,0.2,1); position:relative; overflow:hidden; text-transform:uppercase; letter-spacing:0.5px; }
    .edit-btn { background:linear-gradient(45deg,#74b9ff,#0984e3,#74b9ff); background-size:200% 200%; color:white; animation: buttonShimmer 3s ease-in-out infinite; }
    .delete-btn { background:linear-gradient(45deg,#fd79a8,#e84393,#fd79a8); background-size:200% 200%; color:white; animation: buttonShimmer 3s ease-in-out infinite 1.5s; }
    @keyframes buttonShimmer { 0%,100%{background-position:0% 50%;}50%{background-position:100% 50%;} }
    .edit-btn::before,.delete-btn::before { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,0.4),transparent); transition:left 0.5s; }
    .edit-btn:hover::before,.delete-btn:hover::before{ left:100%; }
    .edit-btn:hover,.delete-btn:hover{ transform:translateY(-3px) scale(1.05); box-shadow:0 10px 30px rgba(0,0,0,0.3);}
    .edit-btn:active,.delete-btn:active{ transform:translateY(-1px) scale(1.02); }

  </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
</head>
<body>
  <div class="floating-shapes">
    <div class="shape"></div><div class="shape"></div><div class="shape"></div><div class="shape"></div>
  </div>
  <div class="container">
    <header class="header">
      <h1 class="app-title" id="appTitle">รายชื่อผู้ติดต่อ</h1>
      <p class="subtitle">จัดการรายชื่อผู้ติดต่อของคุณอย่างง่ายดาย</p>
    </header>
    <div class="controls">
      <div class="search-box">
        <input type="text" class="search-input" id="searchInput" placeholder="ค้นหาผู้ติดต่อ...">
        <span class="search-icon">🔍</span>
      </div>
    </div>
    <div class="loading" id="loading"><div class="spinner"></div> .</div>
    <div class="contacts-grid" id="contactsGrid"></div>
    <div class="empty-state" id="emptyState" style="display: none;">
      <div class="empty-icon">📱</div>
      <div class="empty-title">ยังไม่มีผู้ติดต่อ</div>
      <div class="empty-subtitle">เริ่มต้นด้วยการเพิ่มผู้ติดต่อคนแรกของคุณ</div>
    </div>
  </div>
  <?php
    // Load contacts from PHP classes and expose to JS
    require_once __DIR__ . '/conttact.php';
    $phpContacts = [];
    $list = new Conttact();
    foreach ($list->contacts as $c) {
        // map bookclass properties to fields used in the UI
        $phpContacts[] = [
            '__backendId' => $c->getId(),
            'id' => $c->getId(),
            'name' => $c->getName(),
            'phone' => $c->getPhone(),
            'email' => $c->getEmail(),
            'company' => $c->getAddress(),
            'address' => $c->getAddress(),
        ];
    }
  ?>
  <script>
    // Use server-provided contacts
    const contacts = <?php echo json_encode($phpContacts, JSON_UNESCAPED_UNICODE); ?>;
    const contactsGrid = document.getElementById('contactsGrid');
    const searchInput = document.getElementById('searchInput');
    const emptyState = document.getElementById('emptyState');

    function escapeHtml(s){ if(!s) return ''; return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;'); }

    function renderContacts(list){
      list = list || [];
      contactsGrid.innerHTML = '';
      if(list.length === 0){
        emptyState.style.display = 'block';
        contactsGrid.style.display = 'none';
        return;
      }
      emptyState.style.display = 'none';
      contactsGrid.style.display = 'grid';

      list.forEach((contact, index) => {
        const div = document.createElement('div');
        div.className = 'contact-card';
        div.style.setProperty('--card-index', index);
        div.innerHTML = `
          <div class="contact-name"><div class="contact-icon">👤</div>${escapeHtml(contact.name)}</div>
          <div class="contact-info">
            <div class="contact-detail">📧 ${escapeHtml(contact.email || '')}</div>
            <div class="contact-detail">📞 ${escapeHtml(contact.phone || '')}</div>
            <div class="contact-detail">🏢 ${escapeHtml(contact.company || '')}</div>
          </div>
          <div class="contact-actions">
          </div>`;
        contactsGrid.appendChild(div);
      });
    }

    function searchContacts(q){
      if(!q) return contacts.slice();
      const k = String(q).toLowerCase();
      return contacts.filter(c => (
        (c.name && c.name.toLowerCase().includes(k)) ||
        (c.email && c.email.toLowerCase().includes(k)) ||
        (c.phone && c.phone.toLowerCase().includes(k)) ||
        (c.company && c.company.toLowerCase().includes(k)) ||
        (String(c.id) && String(c.id).includes(k))
      ));
    }

    searchInput.addEventListener('input', () => renderContacts(searchContacts(searchInput.value)));

    function editContact(id){ alert('แก้ไข (ยังไม่เชื่อมต่อ): ' + id); }
    function deleteContact(id){
      // deletion is client-side only for now (data in PHP file won't change)
      const idx = contacts.findIndex(c => c.id === id);
      if(idx !== -1){ contacts.splice(idx,1); renderContacts(searchContacts(searchInput.value)); }
    }

    // initial render
    renderContacts(contacts);
  </script>
</body>
</html>
