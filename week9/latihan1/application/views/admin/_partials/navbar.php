<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <span class="font-weight-bold text-primary">Panel Administrasi CodeIgniter 3</span>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <span class="nav-link text-gray-600 small">
                Halo, <?= htmlspecialchars($this->session->userdata('user_logged')->full_name ?? 'Admin') ?>
            </span>
        </li>
    </ul>
</nav>
