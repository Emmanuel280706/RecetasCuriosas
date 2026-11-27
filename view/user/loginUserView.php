<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-terracotta text-white text-center py-4">
                        <i class="fa-solid fa-right-to-bracket fa-2x mb-2 text-accent"></i>
                        <h2 class="h4 fw-bold mb-1">Iniciar Sesión</h2>
                        <p class="small mb-0 text-white-75">Accede para gestionar recetas, categorías y usuarios</p>
                    </div>

                    <div class="card-body p-4">
                        <?php if (!empty($successMsg)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fa-solid fa-circle-check me-2"></i><?= e($successMsg) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php foreach ($errors as $error): ?>
                                    <div><i class="fa-solid fa-triangle-exclamation me-2"></i><?= e($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= e($base) ?>/user/login" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-envelope text-terracotta"></i></span>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="ejemplo@recetascuriosas.com" value="<?= e($email) ?>" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-key text-terracotta"></i></span>
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Tu contraseña" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Mostrar contraseña">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-terracotta fw-bold py-2">
                                    <i class="fa-solid fa-right-to-bracket me-1"></i> Entrar al sistema
                                </button>
                                <a href="<?= e($base) ?>/" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>

                        <hr class="my-4">
                        <div class="text-center small">
                            <p class="mb-2 text-muted">¿Aún no tienes una cuenta?</p>
                            <a href="<?= e($base) ?>/user/register" class="fw-bold text-terracotta text-decoration-none">
                                <i class="fa-solid fa-user-plus me-1"></i>Regístrate aquí como nuevo chef
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
