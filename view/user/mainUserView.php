<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Usuarios</h2>
                <p class="text-muted mb-0">Lista de usuarios registrados en el sistema.</p>
            </div>
            <a href="<?= e($base) ?>/user/new" class="btn btn-terracotta btn-sm px-3">
                <i class="fa-solid fa-user-plus me-1"></i> Agregar Usuario
            </a>
        </div>

        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= e($successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <input type="text" id="filter-items" class="form-control" placeholder="Filtrar usuarios por nombre o correo...">
            </div>
        </div>

        <?php if (empty($listUser)): ?>
            <div class="alert alert-info">No hay usuarios registrados.</div>
        <?php else: ?>
            <div class="row g-4" id="items-grid">
                <?php foreach ($listUser as $user): ?>
                    <div class="col-md-6 col-lg-4 filterable-card" data-search="<?= e(strtolower($user->getName() . ' ' . $user->getEmail() . ' ' . $user->getPhone())) ?>">
                        <article class="card h-100 shadow-sm border-0 hover-lift">
                            <div class="card-body d-flex flex-column">
                                <h3 class="h5 fw-bold mb-1">
                                    <i class="fa-solid fa-user text-terracotta me-1"></i>
                                    <?= e($user->getName()) ?>
                                </h3>
                                <p class="text-muted small mb-1"><?= e($user->getEmail()) ?></p>
                                <p class="text-muted small mb-3 flex-grow-1">
                                    Tel: <?= e($user->getPhone()) ?>
                                    <?php if (isset($_SESSION['userId']) && (int)$_SESSION['userId'] === $user->getId()): ?>
                                        <span class="badge bg-success ms-1">Sesión activa</span>
                                    <?php endif; ?>
                                </p>

                                <div class="d-flex gap-2 pt-2 border-top">
                                    <form method="post" action="<?= e($base) ?>/user/edit" class="flex-fill">
                                        <input type="hidden" name="id" value="<?= $user->getId() ?>">
                                        <button type="submit" class="btn btn-outline-warning btn-sm w-100">Editar</button>
                                    </form>
                                    <form method="post" action="<?= e($base) ?>/user/delete" class="flex-fill confirm-delete-form" data-item-name="<?= e($user->getName()) ?>">
                                        <input type="hidden" name="id" value="<?= $user->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100" <?= (isset($_SESSION['userId']) && (int)$_SESSION['userId'] === $user->getId()) ? 'disabled' : '' ?>>Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
