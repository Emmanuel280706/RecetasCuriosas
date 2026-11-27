<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-terracotta text-white py-3 px-4">
                        <h2 class="h4 fw-bold mb-0">
                            <i class="fa-solid fa-utensils me-2 text-accent"></i><?= e($titleDlg) ?>
                        </h2>
                    </div>

                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php foreach ($errors as $error): ?>
                                    <div><i class="fa-solid fa-triangle-exclamation me-2"></i><?= e($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (empty($listCategory)): ?>
                            <div class="alert alert-warning">
                                Primero debes crear al menos una <a href="<?= e($base) ?>/category/new" class="alert-link">categoría culinaria</a> para asociar tus recetas.
                            </div>
                        <?php else: ?>
                            <form method="post" action="<?= e($base) ?>/recipe/new">
                                <input type="hidden" name="id" value="<?= $objRecipe->getId() ?>">

                                <div class="row g-3 mb-3">
                                    <div class="col-md-8">
                                        <label for="title" class="form-label fw-semibold">Título de la receta</label>
                                        <input type="text" id="title" name="title" class="form-control" placeholder="Ej. Tacos de Flor de Jamaica Glaseada" value="<?= e($objRecipe->getTitle()) ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="category_id" class="form-label fw-semibold">Categoría</label>
                                        <select id="category_id" name="category_id" class="form-select" required>
                                            <option value="">Selecciona...</option>
                                            <?php foreach ($listCategory as $cat): ?>
                                                <option value="<?= $cat->getId() ?>" <?= $objRecipe->getCategoryId() === $cat->getId() ? 'selected' : '' ?>>
                                                    <?= e($cat->getName()) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label fw-semibold">Descripción breve</label>
                                    <textarea id="description" name="description" class="form-control" rows="2" placeholder="Resume qué hace curiosa y especial a esta receta..." required><?= e($objRecipe->getDescription()) ?></textarea>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <label for="prep_time" class="form-label fw-semibold">Tiempo (minutos)</label>
                                        <input type="number" id="prep_time" name="prep_time" class="form-control" min="1" max="600" value="<?= $objRecipe->getPrepTime() ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="servings" class="form-label fw-semibold">Porciones</label>
                                        <input type="number" id="servings" name="servings" class="form-control" min="1" max="100" value="<?= $objRecipe->getServings() ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="difficulty" class="form-label fw-semibold">Dificultad</label>
                                        <select id="difficulty" name="difficulty" class="form-select" required>
                                            <?php foreach (['Fácil', 'Media', 'Difícil'] as $level): ?>
                                                <option value="<?= e($level) ?>" <?= $objRecipe->getDifficulty() === $level ? 'selected' : '' ?>>
                                                    <?= e($level) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="ingredients" class="form-label fw-semibold">Ingredientes <small class="text-muted fw-normal">(uno por línea)</small></label>
                                    <textarea id="ingredients" name="ingredients" class="form-control" rows="5" placeholder="2 tazas de harina&#10;1 aguacate maduro&#10;1 pizca de sal..." required><?= e($objRecipe->getIngredients()) ?></textarea>
                                </div>

                                <div class="mb-4">
                                    <label for="instructions" class="form-label fw-semibold">Pasos de preparación <small class="text-muted fw-normal">(uno por línea)</small></label>
                                    <textarea id="instructions" name="instructions" class="form-control" rows="5" placeholder="1. Precalienta el horno a 180 °C&#10;2. Mezcla los ingredientes..." required><?= e($objRecipe->getInstructions()) ?></textarea>
                                </div>

                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="<?= e($base) ?>/recipe/main" class="btn btn-outline-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-terracotta fw-semibold px-4">
                                        <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Receta
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
