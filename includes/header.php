<?php $page = basename($_SERVER['PHP_SELF']);?>
<header>
        <nav class="navbar">
            <div class="nav-brand">
                <!-- Tombol 3 garis (Hamburger) di samping logo -->
                <button type="button" class="menu-toggle" onclick="togglemenu(event)" aria-label="Buka Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                  <!-- logo kalo dipencet balik ke home aja -->
                <a href="home.html" class="logo">
                    <img src="../assets/logo missiti.jpg" alt="Logo Miss Isti" class="img-rounded">
                </a>
            </div>

            <div id="container-menu">
                <ul class="nav-menu">
                    <li><a href="home.php" class="<?= ($page == 'home.php') ? 'active' : ''; ?>" >Home</a></li>
                    <li><a href="about.php" class="<?= ($page == 'about.php') ? 'active' : ''; ?>" >About us</a></li>
                    <li><a href="program.php" class="<?= ($page == 'program.php') ? 'active' : ''; ?>" >Program</a></li>
                    <li><a href="dokumentasi.php" class="<?= ($page == 'dokumentasi.php') ? 'active' : ''; ?>" >Galeri</a></li>
                    <li><a href="contact.php" class="<?= ($page == 'contact.php') ? 'active' : ''; ?>" >Contact</a></li>
                </ul>
                
                <a href="contact.php" target="_blank" class="btn-contact">Daftar Sekarang &rarr;</a>
            </div>
        </nav>
    </header>