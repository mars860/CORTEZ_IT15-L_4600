<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Raleway', sans-serif; height: 100vh; overflow: hidden; background: #1a0a00; }
    .bg { position: fixed; inset: 0; background: radial-gradient(ellipse 60% 55% at 18% 38%, #e8820060 0%, transparent 65%), radial-gradient(ellipse 80% 40% at 50% 100%, #8b2200cc 0%, transparent 60%), radial-gradient(ellipse 100% 60% at 80% 80%, #3d1200aa 0%, transparent 70%), linear-gradient(175deg, #1c2a38 0%, #2c1a0e 30%, #5c2a08 55%, #c04a10 72%, #e07020 82%, #c86010 100%); }
    .sun { position: fixed; width: 260px; height: 260px; border-radius: 50%; top: 4%; left: 2%; background: radial-gradient(circle at 40% 40%, #ffe090, #ffb020 40%, #e07010 70%, #a03800); box-shadow: 0 0 80px 40px #e0801060, 0 0 160px 60px #e0601030; animation: pulse 6s ease-in-out infinite; }
    @keyframes pulse { 0%, 100% { box-shadow: 0 0 80px 40px #e0801060, 0 0 160px 60px #e0601030; } 50% { box-shadow: 0 0 100px 55px #e0801080, 0 0 200px 80px #e0601050; } }
    .stars { position: fixed; inset: 0; pointer-events: none; }
    .star { position: absolute; border-radius: 50%; background: #fff; opacity: 0.7; animation: twinkle 3s ease-in-out infinite; }
    @keyframes twinkle { 0%, 100% { opacity: 0.7; } 50% { opacity: 0.2; } }
    .mountains { position: fixed; bottom: 0; left: 0; width: 100%; height: 65%; pointer-events: none; }
    .mountains svg { width: 100%; height: 100%; }
    .river { position: fixed; bottom: 0; left: 45%; width: 12%; height: 45%; background: linear-gradient(to bottom, #b06020aa, #80401088); clip-path: polygon(35% 0%, 65% 0%, 80% 100%, 20% 100%); pointer-events: none; }

    nav { position: fixed; top: 0; left: 0; right: 0; display: flex; align-items: center; justify-content: space-between; padding: 22px 48px; z-index: 100; background: linear-gradient(to bottom, rgba(0,0,0,0.55), transparent); }
    .logo { font-family: 'Cinzel', serif; font-weight: 600; font-size: 2.4rem; color: #fff; letter-spacing: 0.08em; }
    .nav-links { display: flex; align-items: center; gap: 40px; list-style: none; }
    .nav-links li a:not(.nav-btn) { color: rgba(255,255,255,0.95); text-decoration: none; font-size: 1.5rem; font-weight: 500; letter-spacing: 0.03em; transition: color 0.2s, border-bottom 0.2s; border-bottom: 2px solid transparent; padding-bottom: 4px; }
    .nav-links li a:not(.nav-btn):hover { color: #ffd580; border-bottom: 2px solid #ffd580; }
    .nav-btn { border: 2px solid #fff !important; border-radius: 6px !important; padding: 10px 32px !important; color: #fff !important; font-weight: 600; font-size: 1.5rem; display: inline-block; text-decoration: none !important; border-bottom: 2px solid #fff !important; transition: background 0.2s, color 0.2s, transform 0.15s !important; }
    .nav-btn:hover { background: #ffd580 !important; color: #3a1200 !important; border-color: #ffd580 !important; border-bottom: 2px solid #ffd580 !important; transform: translateY(-2px); }
    .page { position: fixed; inset: 0; display: flex; align-items: center; justify-content: center; }
    .modal { position: relative; width: 480px; padding: 50px 56px 44px; border-radius: 18px; background: rgba(255, 240, 220, 0.55); backdrop-filter: blur(24px) saturate(1.4); -webkit-backdrop-filter: blur(24px) saturate(1.4); border: 1px solid rgba(255,220,180,0.6); box-shadow: 0 8px 48px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,240,200,0.4); animation: fadeIn 0.5s ease; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    .close-btn { display: none; }
    h2 { font-family: 'Cinzel', serif; font-weight: 600; font-size: 2.4rem; color: #1a0500; text-align: center; margin-bottom: 36px; letter-spacing: 0.05em; text-shadow: 0 1px 3px rgba(255,200,120,0.4); }
    .field { position: relative; margin-bottom: 24px; }
    .field input { width: 100%; background: rgba(255,255,255,0.45); border: none; border-bottom: 2px solid rgba(100,40,10,0.6); border-radius: 6px 6px 0 0; padding: 12px 36px 12px 12px; font-family: 'Raleway', sans-serif; font-size: 1.2rem; color: #1a0500; font-weight: 600; outline: none; transition: border-color 0.2s, background 0.2s; }
    .field input::placeholder { color: rgba(60,20,5,0.65); font-weight: 500; }
    .field input:focus { border-color: #8b3a10; background: rgba(255,255,255,0.65); }
    .field-icon { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #6b2a08; font-size: 1.2rem; pointer-events: none; }
    .extras { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; }
    .remember { display: flex; align-items: center; gap: 6px; font-size: 1.05rem; color: #1a0500; font-weight: 600; }
    .remember input[type="checkbox"] { accent-color: #7a3010; width: 16px; height: 16px; }
    .forgot { font-size: 1.05rem; color: #1a0500; font-weight: 600; text-decoration: none; transition: color 0.2s; }
    .forgot:hover { color: #8b3a10; text-decoration: underline; }
    .login-btn { width: 100%; padding: 15px; background: #6b2a08; border: none; border-radius: 8px; color: #fff5e0; font-family: 'Cinzel', serif; font-size: 1.2rem; letter-spacing: 0.1em; cursor: pointer; transition: background 0.2s, transform 0.15s; margin-bottom: 20px; box-shadow: 0 4px 16px rgba(80,20,0,0.4); }
    .login-btn:hover { background: #8b3a10; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(80,20,0,0.5); }
    .login-btn:active { transform: translateY(0); }
    .register-line { text-align: center; font-size: 1.05rem; color: #1a0500; font-weight: 500; }
    .register-line a { color: #6b2a08; font-weight: 700; text-decoration: none; margin-left: 4px; }
    .register-line a:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <div class="bg"></div>

  <!-- Sun -->
  <div class="sun"></div>

  <!-- Stars -->
  <div class="stars" id="stars"></div>

  <!-- Mountains SVG -->
  <div class="mountains">
    <svg viewBox="0 0 1440 600" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <polygon points="0,600 0,280 180,120 320,220 480,80 600,180 720,100 850,200 1000,80 1200,200 1440,100 1440,600" fill="#7a2800" opacity="0.65"/>
      <polygon points="0,600 0,380 100,280 250,340 380,220 500,300 620,180 750,280 900,200 1050,300 1200,220 1350,320 1440,250 1440,600" fill="#5a1800" opacity="0.8"/>
      <polygon points="0,600 0,480 80,440 160,490 240,440 320,500 400,450 480,510 560,460 640,520 1440,480 1440,600" fill="#3a0e00" opacity="0.95"/>
      <rect x="0" y="520" width="1440" height="80" fill="#2a0800" opacity="1"/>
      <rect x="0" y="500" width="1440" height="30" fill="#501800" opacity="0.7"/>
    </svg>
  </div>

  <!-- River -->
  <div class="river"></div>



  <!-- Navbar -->
  <nav>
    <div class="logo">LOGO</div>
    <ul class="nav-links">
      <li><a href="#">Home</a></li>
      <li><a href="#">Services</a></li>
      <li><a href="#">Contact</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#" class="nav-btn">Login</a></li>
    </ul>
  </nav>

  <!-- Page -->
  <div class="page">
    <div class="modal">
      <button class="close-btn">✕</button>
      <h2>Login</h2>

      <form method="POST" action="/login">
        @csrf

        <div class="field">
          <input type="text" name="username" placeholder="Username" required/>
          <span class="field-icon">👤</span>
        </div>

        <div class="field">
          <input type="password" name="password" placeholder="Password" required/>
          <span class="field-icon">🔒</span>
        </div>

        <div class="extras">
          <label class="remember">
            <input type="checkbox"/> Remember me
          </label>
          <a href="#" class="forgot">Forgot Password</a>
        </div>

        <button type="submit" class="login-btn">Login</button>

        <p class="register-line">Don't have an account? <a href="#">Register</a></p>
      </form>
    </div>
  </div>

  <script>
    // Generate stars
    const starsEl = document.getElementById('stars');
    for (let i = 0; i < 60; i++) {
      const s = document.createElement('div');
      s.className = 'star';
      const size = Math.random() * 2.5 + 1;
      s.style.cssText = `
        width:${size}px; height:${size}px;
        top:${Math.random()*45}%;
        left:${Math.random()*100}%;
        animation-delay:${Math.random()*4}s;
        animation-duration:${2+Math.random()*3}s;   
      `;
      starsEl.appendChild(s);
    }

    // Close button
    document.querySelector('.close-btn').addEventListener('click', () => {
      document.querySelector('.modal').style.display = 'none';
    });
  </script>

</body>
</html>