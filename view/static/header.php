<header class="bg-dark text-white py-3 border-bottom border-warning border-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?= e($base) ?>/" class="d-flex align-items-center gap-2 text-decoration-none text-white">
            <i class="fa-solid fa-utensils fs-3 text-warning"></i>
            <h1 class="h4 mb-0 fw-bold text-light">Recetas Curiosas</h1>
        </a>

        <nav aria-label="Control de sesión">
            <ul class="nav align-items-center">
                <?php if (!Controller::isAuthenticated()): ?>
                    <li class="nav-item">
                        <a href="<?= e($base) ?>/user/login" class="btn btn-sm btn-outline-warning ms-2">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= e($base) ?>/user/register" class="btn btn-sm btn-outline-light ms-2">
                            <i class="fa-solid fa-user-plus me-1"></i> Registrarse
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="<?= e($base) ?>/user/logout" class="btn btn-sm btn-outline-warning ms-2">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> <?= e($_SESSION['userName'] ?? 'Usuario') ?> | Cerrar Sesión
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
