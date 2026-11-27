<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Categorías Culinarias</h2>
                <p class="text-muted mb-0">Administración de categorías (sección restringida a usuarios autenticados).</p>
            </div>
            <a href="<?= e($base) ?>/category/new" class="btn btn-olive btn-sm px-3">
                <i class="fa-solid fa-plus me-1"></i> Nueva Categoría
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
                <input type="text" id="filter-items" class="form-control" placeholder="Filtrar categorías...">
            </div>
        </div>

        <?php if (empty($listCategory)): ?>
            <div class="alert alert-info">No hay categorías registradas todavía.</div>
        <?php else: ?>
            <div class="row g-4" id="items-grid">
                <?php foreach ($listCategory as $category): ?>
                    <div class="col-md-6 col-lg-4 filterable-card" data-search="<?= e(strtolower($category->getName() . ' ' . $category->getCuisineType() . ' ' . $category->getDescription())) ?>">
                        <article class="card h-100 shadow-sm border-0 hover-lift">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-light text-dark border"><?= e($category->getCuisineType()) ?></span>
                                    <small class="text-muted"><?= $category->getRecipeCount() ?> receta(s)</small>
                                </div>

                                <h3 class="h5 fw-bold mb-2">
                                    <i class="fa-solid <?= e($category->getIcon()) ?> text-olive me-1"></i>
                                    <?= e($category->getName()) ?>
                                </h3>
                                <p class="text-muted small mb-3 flex-grow-1"><?= e($category->getDescription()) ?></p>

                                <div class="d-flex gap-2 pt-2 border-top">
                                    <form method="post" action="<?= e($base) ?>/category/edit" class="flex-fill">
                                        <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                        <button type="submit" class="btn btn-outline-warning btn-sm w-100">Editar</button>
                                    </form>
                                    <form method="post" action="<?= e($base) ?>/category/delete" class="flex-fill confirm-delete-form" data-item-name="<?= e($category->getName()) ?>">
                                        <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Eliminar</button>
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
