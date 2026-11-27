<?php
$totalRecetas = 0;
$totalCategorias = 0;
$totalUsuarios = 0;
try {
    $totalRecetas = (new RepositoryRecipe())->countAll();
    $totalCategorias = (new RepositoryCategory())->countAll();
    $totalUsuarios = (new RepositoryUser())->countAll();
} catch (Throwable $ex) {

}
?>

<section class="hero-section text-white text-center py-5">
    <div class="container py-3">
        <h2 class="display-6 fw-bold mb-2">Recetas Curiosas</h2>
        <p class="lead mb-4">Directorio de recetas de cocina desarrollado con PHP 8, MariaDB (PDO) y arquitectura MVC.</p>
        <div class="d-flex justify-content-center flex-wrap gap-2">
            <a href="<?= e($base) ?>/recipe/main" class="btn btn-warning fw-semibold px-4">
                <i class="fa-solid fa-book-open me-1"></i> Ver Recetas
            </a>
            <?php if (Controller::isAuthenticated()): ?>
                <a href="<?= e($base) ?>/category/main" class="btn btn-outline-light px-4">
                    <i class="fa-solid fa-tags me-1"></i> Categorías
                </a>
            <?php else: ?>
                <a href="<?= e($base) ?>/user/login" class="btn btn-outline-light px-4">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                </a>
            <?php endif; ?>
            <a href="https://github.com/Emmanuel280706/RecetasCuriosas" target="_blank" rel="noopener noreferrer" class="btn btn-dark px-4">
                <i class="fa-brands fa-github me-1"></i> GitHub
            </a>
        </div>
    </div>
</section>

<section class="py-5 bg-light border-bottom">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white">
                        <h3 class="h5 mb-0 fw-bold">
                            <i class="fa-solid fa-graduation-cap text-warning me-2"></i>Portada Digital del Proyecto
                        </h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th class="text-muted" style="width: 30%;">Institución:</th>
                                    <td>Universidad Politécnica del Estado de Morelos (UPEMOR)</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Carrera:</th>
                                    <td>Ingeniería en Tecnologías de la Información e Innovación Digital (ITIID)</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Asignatura:</th>
                                    <td>Aplicaciones Web &mdash; Evidencia de Desempeño Unidad 3: Desarrollo del Back-end</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Docente:</th>
                                    <td>Nancy Zuñiga E.</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Integrantes:</th>
                                    <td>
                                        Tovar Cortez Luisa Anael<br>
                                        de la Peña Hernandez Emmanuel
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Repositorio GitHub:</th>
                                    <td>
                                        <a href="https://github.com/Emmanuel280706/RecetasCuriosas" target="_blank" rel="noopener noreferrer">
                                            https://github.com/Emmanuel280706/RecetasCuriosas
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="proyecto" class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h4 fw-bold text-dark">Secciones del Sistema</h2>
            <p class="text-muted small">Arquitectura MVC con Front Controller, Entidad, Repositorio, Controlador, Singleton y Logger.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <article class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <i class="fa-solid fa-book-open fs-2 text-terracotta mb-2"></i>
                        <h3 class="h5 fw-bold">Recetas (<?= $totalRecetas ?>)</h3>
                        <p class="text-muted small">Consulta el directorio de recetas con ingredientes y pasos. Con sesión iniciada puedes agregar, editar y eliminar.</p>
                        <a href="<?= e($base) ?>/recipe/main" class="btn btn-outline-terracotta btn-sm">Ir a Recetas</a>
                    </div>
                </article>
            </div>

            <div class="col-md-4">
                <article class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <i class="fa-solid fa-tags fs-2 text-olive mb-2"></i>
                        <h3 class="h5 fw-bold">Categorías (<?= $totalCategorias ?>)</h3>
                        <p class="text-muted small">Sección restringida bajo autenticación para administrar las categorías culinarias del recetario.</p>
                        <?php if (Controller::isAuthenticated()): ?>
                            <a href="<?= e($base) ?>/category/main" class="btn btn-outline-success btn-sm">Ir a Categorías</a>
                        <?php else: ?>
                            <a href="<?= e($base) ?>/user/login" class="btn btn-outline-secondary btn-sm">
                                <i class="fa-solid fa-lock me-1"></i> Requiere sesión
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            </div>

            <div class="col-md-4">
                <article class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <i class="fa-solid fa-users fs-2 text-secondary mb-2"></i>
                        <h3 class="h5 fw-bold">Usuarios (<?= $totalUsuarios ?>)</h3>
                        <p class="text-muted small">Registro de cuentas, inicio de sesión con contraseñas cifradas y administración CRUD de usuarios.</p>
                        <?php if (Controller::isAuthenticated()): ?>
                            <a href="<?= e($base) ?>/user/main" class="btn btn-outline-dark btn-sm">Ir a Usuarios</a>
                        <?php else: ?>
                            <a href="<?= e($base) ?>/user/register" class="btn btn-outline-dark btn-sm">Registrarse</a>
                        <?php endif; ?>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
