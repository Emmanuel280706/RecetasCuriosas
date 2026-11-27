<section class="py-5 bg-light">
    <div class="container">
        <div class="mb-3">
            <a href="<?= e($base) ?>/recipe/main" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver a Recetas
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php elseif ($objRecipe !== null):
            $ingredientsList = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $objRecipe->getIngredients())));
            $stepsList = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $objRecipe->getInstructions())));
        ?>
            <article class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div>
                            <span class="badge bg-warning text-dark mb-2"><?= e($objRecipe->getCategoryName()) ?></span>
                            <h2 class="h3 fw-bold mb-1"><?= e($objRecipe->getTitle()) ?></h2>
                            <p class="text-white-50 mb-2"><?= e($objRecipe->getDescription()) ?></p>
                            <small class="text-light">
                                Tiempo: <?= $objRecipe->getPrepTime() ?> min &bull;
                                Porciones: <?= $objRecipe->getServings() ?> &bull;
                                Dificultad: <?= e($objRecipe->getDifficulty()) ?> &bull;
                                Autor: <?= e($objRecipe->getAuthorName()) ?>
                            </small>
                        </div>

                        <?php if ($isAuthenticated): ?>
                            <div class="d-flex gap-2">
                                <form method="post" action="<?= e($base) ?>/recipe/edit">
                                    <input type="hidden" name="id" value="<?= $objRecipe->getId() ?>">
                                    <button type="submit" class="btn btn-warning btn-sm">Editar</button>
                                </form>
                                <form method="post" action="<?= e($base) ?>/recipe/delete" class="confirm-delete-form" data-item-name="<?= e($objRecipe->getTitle()) ?>">
                                    <input type="hidden" name="id" value="<?= $objRecipe->getId() ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-5">
                            <h3 class="h5 fw-bold text-terracotta mb-3">Ingredientes</h3>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($ingredientsList as $idx => $ingredient): ?>
                                    <li class="list-group-item px-0">
                                        <input class="form-check-input me-2 ingredient-check" type="checkbox" id="ing-<?= $idx ?>">
                                        <label class="form-check-label" for="ing-<?= $idx ?>"><?= e($ingredient) ?></label>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="col-md-7">
                            <h3 class="h5 fw-bold text-olive mb-3">Preparación</h3>
                            <ol class="list-group list-group-numbered">
                                <?php foreach ($stepsList as $step): ?>
                                    <li class="list-group-item"><?= e(preg_replace('/^\d+\.\s*/', '', $step)) ?></li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    </div>
                </div>
            </article>
        <?php endif; ?>
    </div>
</section>
