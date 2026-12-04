<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Utensilios de Cocina</h2>
                <p class="text-muted mb-0">Inventario de equipo culinario (sección restringida a usuarios autenticados).</p>
            </div>
            <a href="<?= e($base) ?>/utensil/new" class="btn btn-olive btn-sm px-3">
                <i class="fa-solid fa-plus me-1"></i> Nuevo Utensilio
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
                <input type="text" id="filter-items" class="form-control" placeholder="Filtrar utensilios por nombre o material...">
            </div>
        </div>

        <?php if (empty($listUtensil)): ?>
            <div class="alert alert-info">No hay utensilios registrados todavía.</div>
        <?php else: ?>
            <div class="row g-4" id="items-grid">
                <?php foreach ($listUtensil as $utensil): ?>
                    <div class="col-md-6 col-lg-4 filterable-card" data-search="<?= e(strtolower($utensil->getName() . ' ' . $utensil->getMaterial() . ' ' . $utensil->getUsageArea() . ' ' . $utensil->getDescription())) ?>">
                        <article class="card h-100 shadow-sm border-0 hover-lift">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-light text-dark border"><?= e($utensil->getUsageArea()) ?></span>
                                    <small class="text-muted"><?= e($utensil->getMaterial()) ?></small>
                                </div>

                                <h3 class="h5 fw-bold mb-2">
                                    <i class="fa-solid fa-kitchen-set text-olive me-1"></i>
                                    <?= e($utensil->getName()) ?>
                                </h3>
                                <p class="text-muted small mb-3 flex-grow-1"><?= e($utensil->getDescription()) ?></p>

                                <div class="d-flex gap-2 pt-2 border-top">
                                    <form method="post" action="<?= e($base) ?>/utensil/edit" class="flex-fill">
                                        <input type="hidden" name="id" value="<?= $utensil->getId() ?>">
                                        <button type="submit" class="btn btn-outline-warning btn-sm w-100">Editar</button>
                                    </form>
                                    <form method="post" action="<?= e($base) ?>/utensil/delete" class="flex-fill confirm-delete-form" data-item-name="<?= e($utensil->getName()) ?>">
                                        <input type="hidden" name="id" value="<?= $utensil->getId() ?>">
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
