<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Tips Culinarios</h2>
                <p class="text-muted mb-0">Consejos y técnicas de chef (sección restringida a usuarios autenticados).</p>
            </div>
            <a href="<?= e($base) ?>/tip/new" class="btn btn-terracotta btn-sm px-3">
                <i class="fa-solid fa-plus me-1"></i> Nuevo Tip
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
                <input type="text" id="filter-items" class="form-control" placeholder="Filtrar tips por título, área o nivel...">
            </div>
        </div>

        <?php if (empty($listTip)): ?>
            <div class="alert alert-info">No hay tips culinarios registrados todavía.</div>
        <?php else: ?>
            <div class="row g-4" id="items-grid">
                <?php foreach ($listTip as $tip): ?>
                    <div class="col-md-6 col-lg-4 filterable-card" data-search="<?= e(strtolower($tip->getTitle() . ' ' . $tip->getArea() . ' ' . $tip->getLevel() . ' ' . $tip->getContent())) ?>">
                        <article class="card h-100 shadow-sm border-0 hover-lift">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-secondary"><?= e($tip->getArea()) ?></span>
                                    <small class="text-muted"><?= e($tip->getLevel()) ?></small>
                                </div>

                                <h3 class="h5 fw-bold mb-2">
                                    <i class="fa-solid fa-lightbulb text-warning me-1"></i>
                                    <?= e($tip->getTitle()) ?>
                                </h3>
                                <p class="text-muted small mb-2 flex-grow-1"><?= e($tip->getContent()) ?></p>
                                <small class="text-muted mb-3">Por: <?= e($tip->getAuthorName()) ?></small>

                                <div class="d-flex gap-2 pt-2 border-top">
                                    <form method="post" action="<?= e($base) ?>/tip/edit" class="flex-fill">
                                        <input type="hidden" name="id" value="<?= $tip->getId() ?>">
                                        <button type="submit" class="btn btn-outline-warning btn-sm w-100">Editar</button>
                                    </form>
                                    <form method="post" action="<?= e($base) ?>/tip/delete" class="flex-fill confirm-delete-form" data-item-name="<?= e($tip->getTitle()) ?>">
                                        <input type="hidden" name="id" value="<?= $tip->getId() ?>">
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
