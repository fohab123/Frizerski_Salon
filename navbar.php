<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user']);
$isOwner = $isLoggedIn && $_SESSION['user']['role'] === 'owner';
$isAdmin = $isLoggedIn && $_SESSION['user']['role'] === 'admin';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container d-flex justify-content-between align-items-center w-100">

        <!-- Levo: Ime -->
        <a class="navbar-brand mr-auto" href="index.php">SalonHub</a>

        <!-- Sredina: Linkovi -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav text-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Katalog</a>
                </li>

                <?php if (!$isLoggedIn): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Prijava</a>
                    </li>
                <?php else: ?>
                    <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin_dashboard.php">Admin Panel</a>
                        </li>
                    <?php elseif ($isOwner): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_services.php">Usluge salona</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_appointments.php">Moji saloni</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="zakazivanje_termina.php">Zakaži termin</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_reservations.php">Moje rezervacije</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php">Odjavi se</a>
                    </li>
                <?php endif; ?>

            </ul>

        </div>

        <!-- Desno: Dark/Light dugme -->
        <button id="toggle-theme" class="btn btn-sm btn-outline-light ml-auto" title="Promeni temu">
            <span id="theme-icon">🌙</span>
        </button>

    </div>
</nav>

<script>
    const savedTheme = localStorage.getItem('theme');
    const body = document.body;
    const icon = document.getElementById('theme-icon');

    function applyTheme(theme) {
        if (theme === 'dark') {
            body.classList.add('dark-mode');
            body.classList.remove('light-mode');
            icon.textContent = '☀️';
        } else {
            body.classList.add('light-mode');
            body.classList.remove('dark-mode');
            icon.textContent = '🌙';
        }
        localStorage.setItem('theme', theme);
    }

    applyTheme(savedTheme === 'dark' ? 'dark' : 'light');

    document.getElementById('toggle-theme').addEventListener('click', () => {
        const newTheme = body.classList.contains('light-mode') ? 'dark' : 'light';
        applyTheme(newTheme);
    });
</script>