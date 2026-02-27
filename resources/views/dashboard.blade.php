<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Game Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Rajdhani', sans-serif; min-height: 100vh; background: #050a0f; overflow-x: hidden; color: #fff; }

    /* Background & Environment */
    .bg { position: fixed; inset: 0; z-index: 0;
      background: radial-gradient(ellipse 60% 55% at 18% 38%, #e8820040 0%, transparent 65%),
                  radial-gradient(ellipse 80% 40% at 50% 100%, #8b220099 0%, transparent 60%),
                  radial-gradient(ellipse 100% 60% at 80% 80%, #3d120088 0%, transparent 70%),
                  linear-gradient(175deg, #1c2a38 0%, #2c1a0e 30%, #5c2a08 55%, #c04a10 72%, #e07020 82%, #c86010 100%); }
    
    .sun { position: fixed; width: 200px; height: 200px; border-radius: 50%; top: 4%; left: 2%;
      background: radial-gradient(circle at 40% 40%, #ffe090, #ffb020 40%, #e07010 70%, #a03800);
      box-shadow: 0 0 80px 40px #e0801060, 0 0 160px 60px #e0601030;
      animation: pulse 6s ease-in-out infinite; z-index: 0; }
    
    @keyframes pulse { 0%,100%{box-shadow:0 0 80px 40px #e0801060,0 0 160px 60px #e0601030}50%{box-shadow:0 0 100px 55px #e0801080,0 0 200px 80px #e0601050} }
    
    .stars { position: fixed; inset: 0; pointer-events: none; z-index: 0; }
    .star { position: absolute; border-radius: 50%; background: #fff; opacity: 0.7; animation: twinkle 3s ease-in-out infinite; }
    @keyframes twinkle { 0%,100%{opacity:0.7}50%{opacity:0.2} }
    
    .mountains { position: fixed; bottom: 0; left: 0; width: 100%; height: 50%; pointer-events: none; z-index: 0; }
    .mountains svg { width: 100%; height: 100%; }
    .river { position: fixed; bottom: 0; left: 45%; width: 12%; height: 35%;
      background: linear-gradient(to bottom, #b06020aa, #80401088);
      clip-path: polygon(35% 0%,65% 0%,80% 100%,20% 100%); pointer-events: none; z-index: 0; }
    .scanlines { position: fixed; inset: 0; z-index: 1; pointer-events: none;
      background: repeating-linear-gradient(to bottom, transparent 0px, transparent 3px, rgba(0,0,0,0.06) 3px, rgba(0,0,0,0.06) 4px); }

    /* Sidebar */
    .sidebar { position: fixed; top: 0; left: 0; width: 240px; height: 100vh; z-index: 50;
      background: rgba(10,5,0,0.8); backdrop-filter: blur(20px);
      border-right: 1px solid rgba(255,150,50,0.2);
      display: flex; flex-direction: column; padding: 0; }
    .sidebar-logo { font-family: 'Cinzel', serif; font-size: 1.6rem; font-weight: 700;
      color: #ffd580; letter-spacing: 0.1em; padding: 28px;
      border-bottom: 1px solid rgba(255,150,50,0.2);
      text-shadow: 0 0 20px #ffd58060; }
    .sidebar-section { padding: 18px 0 6px 28px; font-size: 0.72rem; color: rgba(255,150,50,0.5);
      letter-spacing: 0.15em; text-transform: uppercase; font-weight: 700; }
    .sidebar-nav { list-style: none; }
    .sidebar-nav li a { display: flex; align-items: center; gap: 14px; padding: 13px 28px;
      color: rgba(255,220,160,0.65); text-decoration: none; font-size: 1.05rem; font-weight: 600;
      letter-spacing: 0.03em; transition: all 0.2s; border-left: 3px solid transparent; }
    .sidebar-nav li a:hover, .sidebar-nav li a.active { color: #ffd580; background: rgba(255,150,30,0.1); border-left-color: #ffd580; }
    .sidebar-footer { margin-top: auto; padding: 20px 28px; border-top: 1px solid rgba(255,150,50,0.2); }
    .player-card { display: flex; align-items: center; gap: 12px; }
    .player-avatar { width: 42px; height: 42px; border-radius: 50%;
      background: linear-gradient(135deg, #e07020, #a03800);
      display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
      border: 2px solid rgba(255,180,50,0.4); flex-shrink: 0; }
    .player-info .name { font-size: 1rem; font-weight: 700; color: #fff; }
    .player-info .rank { font-size: 0.8rem; color: #ffd580; font-weight: 500; }

    /* Top bar */
    .topbar { position: fixed; top: 0; left: 240px; right: 0; height: 70px; z-index: 40;
      background: rgba(10,5,0,0.65); backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(255,150,50,0.15);
      display: flex; align-items: center; justify-content: space-between; padding: 0 36px; }
    .topbar-title { font-family: 'Cinzel', serif; font-size: 1.4rem; font-weight: 600; color: #fff; }
    .topbar-title span { color: #ffd580; }
    .topbar-right { display: flex; align-items: center; gap: 18px; }
    .xp-bar-wrap { display: flex; flex-direction: column; align-items: flex-end; gap: 3px; }
    .xp-label { font-size: 0.78rem; color: rgba(255,200,100,0.75); letter-spacing: 0.04em; font-weight: 600; }
    .xp-bar { width: 130px; height: 7px; background: rgba(255,255,255,0.1); border-radius: 4px; overflow: hidden; }
    .xp-fill { height: 100%; width: 68%; background: linear-gradient(to right, #e07020, #ffd580); border-radius: 4px; }
    .notif-btn { width: 38px; height: 38px; border-radius: 8px; background: rgba(255,150,30,0.12);
      border: 1px solid rgba(255,150,30,0.3); display: flex; align-items: center; justify-content: center;
      cursor: pointer; font-size: 1rem; position: relative; }
    .notif-dot { position: absolute; top: 5px; right: 5px; width: 8px; height: 8px; border-radius: 50%; background: #ff4444; }
    .logout-btn { padding: 7px 18px; border: 1px solid rgba(255,150,30,0.5); border-radius: 7px;
      color: #ffd580; font-size: 0.95rem; font-weight: 700; background: rgba(255,100,20,0.1); 
      cursor: pointer; text-decoration: none; transition: all 0.2s; }
    .logout-btn:hover { background: rgba(255,100,20,0.28); border-color: #ffd580; }

    /* Main Content */
    .main { position: relative; z-index: 10; margin-left: 240px; padding: 100px 36px 48px; }
    .welcome { margin-bottom: 30px; animation: fadeUp 0.5s ease; }
    .welcome h1 { font-family: 'Cinzel', serif; font-size: 2.2rem; font-weight: 700; color: #fff;
      text-shadow: 0 0 30px rgba(255,150,30,0.4); }
    .welcome h1 span { color: #ffd580; }
    .welcome p { font-size: 1.05rem; color: rgba(255,200,130,0.75); margin-top: 4px; }

    /* Two-Card Layout */
    .cards { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 30px; max-width: 1000px; }
    .card { position: relative; background: rgba(15,8,0,0.65); backdrop-filter: blur(16px); 
      border: 1px solid rgba(255,150,50,0.2); border-radius: 12px; padding: 24px; 
      overflow: hidden; transition: transform 0.2s; animation: fadeUp 0.5s ease both; }
    .card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px;
      background: linear-gradient(to right, transparent, #ffd580, transparent); opacity: 0.6; }
    .card:hover { transform: translateY(-5px); border-color: rgba(255,200,80,0.5); }
    .card-icon { font-size: 1.8rem; margin-bottom: 12px; }
    .card-label { font-size: 0.8rem; color: rgba(255,180,80,0.65); font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; }
    .card-value { font-family: 'Cinzel', serif; font-size: 2.2rem; font-weight: 700; color: #fff; margin: 8px 0; }
    .card-change { font-size: 0.85rem; color: #90ee90; font-weight: 600; opacity: 0.8; }

    @keyframes fadeUp { from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)} }
  </style>
</head>
<body>

  <div class="bg"></div>
  <div class="sun"></div>
  <div class="stars" id="stars"></div>
  <div class="scanlines"></div>
  <div class="mountains">
    <svg viewBox="0 0 1440 600" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <polygon points="0,600 0,280 180,120 320,220 480,80 600,180 720,100 850,200 1000,80 1200,200 1440,100 1440,600" fill="#7a2800" opacity="0.5"/>
      <polygon points="0,600 0,380 100,280 250,340 380,220 500,300 620,180 750,280 900,200 1050,300 1200,220 1350,320 1440,250 1440,600" fill="#5a1800" opacity="0.65"/>
      <polygon points="0,600 0,480 80,440 160,490 240,440 320,500 400,450 480,510 560,460 640,520 1440,480 1440,600" fill="#3a0e00" opacity="0.85"/>
      <rect x="0" y="520" width="1440" height="80" fill="#2a0800" opacity="1"/>
    </svg>
  </div>
  <div class="river"></div>

  <aside class="sidebar">
    <div class="sidebar-logo">⚔ LOGO</div>
    <div class="sidebar-section">Main Menu</div>
    <ul class="sidebar-nav">
      <li><a href="#" class="active"><span class="icon">🏠</span> Dashboard</a></li>
      <li><a href="#"><span class="icon">👤</span> Profile</a></li>
      <li><a href="#"><span class="icon">🏆</span> Leaderboard</a></li>
      <li><a href="#"><span class="icon">📦</span> Inventory</a></li>
    </ul>
    <div class="sidebar-section">System</div>
    <ul class="sidebar-nav">
      <li><a href="#"><span class="icon">⚙️</span> Settings</a></li>
      <li><a href="#"><span class="icon">📊</span> Reports</a></li>
    </ul>
    <div class="sidebar-footer">
      <div class="player-card">
        <div class="player-avatar">⚔</div>
        <div class="player-info">
          <div class="name">{{ $username }}</div>
          <div class="rank">⭐ No Rank Yet</div>
        </div>
      </div>
    </div>
  </aside>

  <header class="topbar">
    <div class="topbar-title">Game <span>Dashboard</span></div>
    <div class="topbar-right">
      <div class="xp-bar-wrap">
        <div class="xp-label">XP — LVL — · — / —</div>
        <div class="xp-bar"><div class="xp-fill" style="width:10%"></div></div>
      </div>
      <div class="notif-btn">🔔<div class="notif-dot"></div></div>
      <a href="/" class="logout-btn">⬛ Logout</a>
    </div>
  </header>

  <main class="main">
    <div class="welcome">
      <h1>Welcome back, <span>{{ $username }}!</span> ⚔</h1>
      <p>Your kingdom awaits. Here's today's overview.</p>
    </div>

    <div class="cards">
      <div class="card">
        <div class="card-icon">💎</div>
        <div class="card-label">Gold Earned</div>
        <div class="card-value">{{ $stats->gold_earned ?? '82,400' }}</div>
        <div class="card-change">↑ 12% increase this week</div>
      </div>

      <div class="card" style="animation-delay: 0.1s;">
        <div class="card-icon">🏆</div>
        <div class="card-label">Win Rate</div>
        <div class="card-value">{{ $stats->win_rate ?? '74' }}%</div>
        <div class="card-change">Maintained Elite Status</div>
      </div>
    </div>
    
    <div class="panels"></div>
  </main>

  <script>
    // Generate starfield background
    const starsEl = document.getElementById('stars');
    for (let i = 0; i < 80; i++) {
      const s = document.createElement('div');
      s.className = 'star';
      const size = Math.random() * 2.5 + 1;
      s.style.cssText = `width:${size}px;height:${size}px;top:${Math.random()*55}%;left:${Math.random()*100}%;animation-delay:${Math.random()*4}s;animation-duration:${2+Math.random()*3}s;`;
      starsEl.appendChild(s);
    }
  </script>
</body>
</html>