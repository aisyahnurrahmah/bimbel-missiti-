<?php $page = basename($_SERVER['PHP_SELF']);?>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="Dashboard.php" class="<?= ($page == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a></li>
      <li><a href="program.php" class="<?= ($page == 'program.php') ? 'active' : ''; ?>">Program</a></li>
      <li><a href="siswa.php" class="<?= ($page == 'siswa.php') ? 'active' : ''; ?>">Siswa</a></li>
      <li><a href="galeri.php" class="<?= ($page == 'galeri.php') ? 'active' : ''; ?>">Dokumentasi</a></li>
      <li><a href="logout.php" class="logout">Logout</a></li>
    </ul>
  </div>
