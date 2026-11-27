<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Catálogo de Recetas</h2>
                <p class="text-muted mb-0">Explora las recetas registradas en el sistema.</p>
            </div>
            <?php if ($isAuthenticated): ?>
                <a href="<?= e($base) ?>/recipe/new" class="btn btn-terracotta btn-sm px-3">
                    <i class="fa-solid fa-plus me-1"></i> Nueva Receta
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

        <div class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="text" id="filter-items" class="form-control" placeholder="Buscar receta por nombre o ingrediente...">
            </div>
            <div class="col-md-4">
                <select id="filter-category" class="form-select" aria-label="Filtrar por categoría">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($listCategory as $cat): ?>
                        <option value="<?= $cat->getId() ?>"><?= e($cat->getName()) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select id="filter-difficulty" class="form-select" aria-label="Filtrar por dificultad">
                    <option value="">Dificultad</option>
                    <option value="Fácil">Fácil</option>
                    <option value="Media">Media</option>
                    <option value="Difícil">Difícil</option>
                </select>
            </div>
        </div>

        <?php if (empty($listRecipe)): ?>
            <div class="alert alert-info">No hay recetas registradas todavía.</div>
        <?php else: ?>
            <div class="row g-4" id="items-grid">
                <?php foreach ($listRecipe as $recipe): ?>
                    <div class="col-md-6 col-lg-4 filterable-card"
                         data-search="<?= e(strtolower($recipe->getTitle() . ' ' . $recipe->getDescription() . ' ' . $recipe->getIngredients() . ' ' . $recipe->getCategoryName())) ?>"
                         data-category="<?= $recipe->getCategoryId() ?>"
                         data-difficulty="<?= e($recipe->getDifficulty()) ?>">
                        <article class="card h-100 shadow-sm border-0 hover-lift">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-secondary"><?= e($recipe->getCategoryName()) ?></span>
                                    <small class="text-muted"><?= e($recipe->getDifficulty()) ?></small>
                                </div>

                                <h3 class="h5 fw-bold mb-2"><?= e($recipe->getTitle()) ?></h3>
                                <p class="text-muted small mb-3 flex-grow-1"><?= e($recipe->getDescription()) ?></p>

                                <div class="text-muted small mb-3">
                                    <i class="fa-regular fa-clock me-1"></i><?= $recipe->getPrepTime() ?> min
                                    &nbsp;&bull;&nbsp;
                                    <i class="fa-solid fa-users me-1"></i><?= $recipe->getServings() ?> porc.
                                </div>

                                <div class="d-flex gap-2 pt-2 border-top">
                                    <a href="<?= e($base) ?>/recipe/detail?id=<?= $recipe->getId() ?>" class="btn btn-outline-terracotta btn-sm flex-fill">Ver</a>
                                    <?php if ($isAuthenticated): ?>
                                        <form method="post" action="<?= e($base) ?>/recipe/edit">
                                            <input type="hidden" name="id" value="<?= $recipe->getId() ?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="<?= e($base) ?>/recipe/delete" class="confirm-delete-form" data-item-name="<?= e($recipe->getTitle()) ?>">
                                            <input type="hidden" name="id" value="<?= $recipe->getId() ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
            <div id="empty-filter-msg" class="alert alert-warning mt-4 d-none">
                No se encontraron recetas con ese criterio.
            </div>
        <?php endif; ?>
    </div>
</section>
