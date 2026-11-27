<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-olive text-white text-center py-4">
                        <i class="fa-solid fa-user-plus fa-2x mb-2 text-accent"></i>
                        <h2 class="h4 fw-bold mb-1">Registro de Nuevo Usuario</h2>
                        <p class="small mb-0 text-white-75">Crea tu cuenta para publicar recetas y administrar categorías</p>
                    </div>

                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php foreach ($errors as $error): ?>
                                    <div><i class="fa-solid fa-triangle-exclamation me-2"></i><?= e($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= e($base) ?>/user/register" id="register-form">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nombre completo</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Ej. Ana María López" value="<?= e($objUser->getName()) ?>" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">Teléfono</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Ej. 7771234567" value="<?= e($objUser->getPhone()) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="correo@ejemplo.com" value="<?= e($objUser->getEmail()) ?>" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold">Contraseña</label>
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" minlength="6" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="confirm_password" class="form-label fw-semibold">Confirmar contraseña</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Repite la contraseña" minlength="6" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-olive fw-bold py-2">
                                    <i class="fa-solid fa-check me-1"></i> Crear mi cuenta
                                </button>
                                <a href="<?= e($base) ?>/user/login" class="btn btn-outline-secondary">Ya tengo cuenta &mdash; Iniciar Sesión</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
