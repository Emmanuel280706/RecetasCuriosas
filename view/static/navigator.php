<?php
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isHome = ($currentUri === $base . '/' || $currentUri === $base || $currentUri === '/' || str_ends_with($currentUri, '/inicio'));
$isRecipes = str_contains($currentUri, '/recipe') || str_contains($currentUri, '/recetas');
$isIngredients = str_contains($currentUri, '/ingredient') || str_contains($currentUri, '/ingredientes');
$isCategories = str_contains($currentUri, '/category') || str_contains($currentUri, '/categorias');
$isUtensils = str_contains($currentUri, '/utensil') || str_contains($currentUri, '/utensilios');
$isTips = str_contains($currentUri, '/tip') || str_contains($currentUri, '/tips');
$isUsers = str_contains($currentUri, '/user/main') || str_contains($currentUri, '/user/new') || str_contains($currentUri, '/user/edit');
$isAuthPage = str_contains($currentUri, '/user/login') || str_contains($currentUri, '/user/register');
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm" aria-label="Navegación Principal">
    <div class="container">
        <a class="navbar-brand d-lg-none fw-bold" href="<?= e($base) ?>/">Recetas Curiosas</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item">
                    <a class="nav-link <?= $isHome ? 'active' : '' ?>" href="<?= e($base) ?>/">
                        <i class="fa-solid fa-house me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isRecipes ? 'active' : '' ?>" href="<?= e($base) ?>/recipe/main">
                        <i class="fa-solid fa-book-open me-1"></i> Recetas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isIngredients ? 'active' : '' ?>" href="<?= e($base) ?>/ingredient/main">
                        <i class="fa-solid fa-carrot me-1"></i> Ingredientes
                    </a>
                </li>

                <?php if (Controller::isAuthenticated()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $isCategories ? 'active' : '' ?>" href="<?= e($base) ?>/category/main">
                            <i class="fa-solid fa-tags me-1"></i> Categorías
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isUtensils ? 'active' : '' ?>" href="<?= e($base) ?>/utensil/main">
                            <i class="fa-solid fa-kitchen-set me-1"></i> Utensilios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isTips ? 'active' : '' ?>" href="<?= e($base) ?>/tip/main">
                            <i class="fa-solid fa-lightbulb me-1"></i> Tips
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isUsers ? 'active' : '' ?>" href="<?= e($base) ?>/user/main">
                            <i class="fa-solid fa-users me-1"></i> Usuarios
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e($base) ?>/#proyecto">
                            <i class="fa-solid fa-circle-info me-1"></i> Acerca
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isAuthPage ? 'active' : '' ?>" href="<?= e($base) ?>/user/login">
                            <i class="fa-solid fa-lock me-1"></i> Acceso
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
