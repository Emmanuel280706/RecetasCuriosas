<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Catálogo de Ingredientes</h2>
                <p class="text-muted mb-0">Consulta los ingredientes curiosos utilizados en nuestras recetas.</p>
            </div>
            <?php if ($isAuthenticated): ?>
                <a href="<?= e($base) ?>/ingredient/new" class="btn btn-terracotta btn-sm px-3">
                    <i class="fa-solid fa-plus me-1"></i> Nuevo Ingrediente
                </a>
            <?php else: ?>
                <a href="<?= e($base) ?>/user/login" class="btn btn-outline-terracotta btn-sm px-3">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Inicia sesión para administrar
                </a>
            <?php endif; ?>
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
                <input type="text" id="filter-items" class="form-control" placeholder="Filtrar ingredientes por nombre o grupo...">
            </div>
        </div>

        <?php if (empty($listIngredient)): ?>
            <div class="alert alert-info">No hay ingredientes registrados todavía.</div>
        <?php else: ?>
            <div class="row g-4" id="items-grid">
                <?php foreach ($listIngredient as $ingredient): ?>
                    <div class="col-md-6 col-lg-4 filterable-card" data-search="<?= e(strtolower($ingredient->getName() . ' ' . $ingredient->getFoodGroup() . ' ' . $ingredient->getUnit() . ' ' . $ingredient->getDescription())) ?>">
                        <article class="card h-100 shadow-sm border-0 hover-lift">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-secondary"><?= e($ingredient->getFoodGroup()) ?></span>
                                    <small class="text-muted">Unidad: <?= e($ingredient->getUnit()) ?></small>
                                </div>

                                <h3 class="h5 fw-bold mb-2">
                                    <i class="fa-solid fa-carrot text-terracotta me-1"></i>
                                    <?= e($ingredient->getName()) ?>
                                </h3>
                                <p class="text-muted small mb-3 flex-grow-1"><?= e($ingredient->getDescription()) ?></p>

                                <?php if ($isAuthenticated): ?>
                                    <div class="d-flex gap-2 pt-2 border-top">
                                        <form method="post" action="<?= e($base) ?>/ingredient/edit" class="flex-fill">
                                            <input type="hidden" name="id" value="<?= $ingredient->getId() ?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm w-100">Editar</button>
                                        </form>
                                        <form method="post" action="<?= e($base) ?>/ingredient/delete" class="flex-fill confirm-delete-form" data-item-name="<?= e($ingredient->getName()) ?>">
                                            <input type="hidden" name="id" value="<?= $ingredient->getId() ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Eliminar</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
