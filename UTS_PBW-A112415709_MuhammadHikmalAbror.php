<?php session_start(); 
// UTS_PBW-A112415709_MuhammadHikmalAbror.php 
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === TRUE;
$username = $_SESSION['username'] ?? '';
$is_admin = $is_logged_in && ($_SESSION['level'] === 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Nusantara</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* CSS HEADER KIRI-TENGAH-KANAN */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: "Poppins", sans-serif; background-color: #fafafa; color: #333; transition: background 0.4s, color 0.4s; }
    
    header {
      position: sticky; top: 0; background: linear-gradient(90deg, #00796b, #009688); color: white;
      padding: 15px 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); z-index: 100;
      display: flex; justify-content: space-between; align-items: center; position: relative;
    }
    
    header h1 { 
        font-size: 26px; font-weight: 600; position: absolute; left: 50%; top: 50%; 
        transform: translate(-50%, -50%); margin: 0;
    }
    
    .header-left { display: flex; align-items: center; gap: 10px; width: 30%; } /* Tambahkan gap */
    
    .user-area { display: flex; align-items: center; gap: 10px; width: 30%; justify-content: flex-end; }

    .username-display { color: #e0f2f1; font-weight: 400; font-size: 14px; }

    #actionLink, .menu-link { 
      background: none; border: 2px solid white; border-radius: 20px; color: white;
      padding: 5px 10px; cursor: pointer; transition: 0.3s; text-decoration: none; font-size: 14px;
      white-space: nowrap; /* Mencegah tombol putus baris */
    }
    .menu-link { background-color: #004d40; border-color: #004d40; } 
    .admin-link { background-color: #ffc107; border-color: #ffc107; color: #333; } /* Tombol Admin */
    .admin-link:hover { background-color: #ffa000; border-color: #ffa000; }

    header button {
      background: none; border: 2px solid white; border-radius: 20px; color: white;
      padding: 5px 10px; cursor: pointer; transition: 0.3s;
    }
    header button:hover, #actionLink:hover, .menu-link:hover { background-color: rgba(255,255,255,0.2); } 
    .menu-link:hover { background-color: #00796b; border-color: #00796b; }
    
    /* === SISA CSS LAINNYA === */
    .hero { background: url('nusantara.jpg') center/cover no-repeat; color: white; text-align: center; padding: 120px 20px; background-attachment: fixed; text-shadow: 1px 1px 4px rgba(0,0,0,0.6); }
    .hero h2 { font-size: 36px; margin-bottom: 10px; }
    .hero p { font-size: 18px; opacity: 0.9; }
    .section { width: 85%; margin: 50px auto; text-align: center; }
    .section h2 { font-size: 28px; color: #00796b; margin-bottom: 30px; }
    .cards { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
    .card { background-color: white; border-radius: 10px; width: 300px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; overflow: hidden; opacity: 0; transform: translateY(30px); }
    .card.visible { opacity: 1; transform: translateY(0); transition: all 0.6s ease; }
    .card img { width: 100%; height: 180px; object-fit: cover; }
    .card h3 { margin: 15px 0 10px; color: #00796b; }
    .card p { padding: 0 15px 20px; font-size: 14px; color: #555; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0,0,0,0.2); }
    #scrollTop { display: none; position: fixed; bottom: 25px; right: 25px; background-color: #009688; color: white; border: none; padding: 10px 14px; border-radius: 50%; font-size: 18px; cursor: pointer; box-shadow: 0 3px 8px rgba(0,0,0,0.3); transition: 0.3s; }
    #scrollTop:hover { background-color: #004d40; }
    footer { background-color: #004d40; color: white; text-align: center; padding: 20px; margin-top: 40px; border-top: 3px solid #009688; }
    body.dark { background-color: #121212; color: #eee; }
    body.dark header { background: linear-gradient(90deg, #222, #333); }
    body.dark .section h2 { color: #80cbc4; }
    body.dark .card { background-color: #1e1e1e; color: #eee; box-shadow: 0 2px 10px rgba(255,255,255,0.1); }
    body.dark footer { background-color: #000; border-top-color: #00796b; }
  </style>
</head>

<body>
  <header>
    <div class="header-left">
        <?php if ($is_logged_in): ?>
            <a href="destinasi.php" class="menu-link">GO TO TRIP</a>
        <?php endif; ?>

        <?php if ($is_admin): // Tombol ADMIN hanya untuk user 'hikmal' ?>
            <a href="admin_dashboard.php" class="admin-link">ADMIN PANEL</a>
        <?php endif; ?>
    </div>

    <h1>Explore Nusantara</h1>
    
    <div class="user-area">
        <?php if ($is_logged_in): ?>
            <span class="username-display">Halo, <?= htmlspecialchars($username) ?>!</span>
            <a href="logout.php" id="actionLink">Logout</a>
        <?php else: ?>
            <a href="login_register.php" id="actionLink">Login</a>
        <?php endif; ?>
        <button id="darkToggle">🌙</button>
    </div>
  </header>

  <section class="hero">
    <h2>Jelajahi Keindahan Alam Indonesia</h2>
    <p>Dari Sabang sampai Merauke, setiap sudutnya menakjubkan 🌴</p>
  </section>

  <section class="section" id="wisata">
    <h2>Destinasi Populer</h2>
    <div class="cards">
      <div class="card"><img src="Bali.webp" alt="Bali"><h3>Bali</h3><p>Pulau Dewata dengan pantai menawan dan budaya yang kaya.</p></div>
      <div class="card"><img src="bromo.webp" alt="Bromo"><h3>Gunung Bromo</h3><p>Panorama matahari terbit yang spektakuler dan udara sejuk.</p></div>
      <div class="card"><img src="Raja_Ampat.webp" alt="Raja Ampat"><h3>Raja Ampat</h3><p>Surga bawah laut dengan keanekaragaman hayati luar biasa.</p></div>
    </div>
  </section>

  <footer><p>© 2025 Explore Nusantara </p></footer>
  <button id="scrollTop">⬆</button>

  <script>
    const darkToggle = document.getElementById('darkToggle');
    darkToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      darkToggle.textContent = document.body.classList.contains('dark') ? '☀️' : '🌙';
    });
    const scrollBtn = document.getElementById('scrollTop');
    window.addEventListener('scroll', () => {
      scrollBtn.style.display = window.scrollY > 300 ? 'block' : 'none';
    });
    scrollBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    const cards = document.querySelectorAll('.card');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.2 });
    cards.forEach(card => observer.observe(card));
  </script>
</body>
</html>