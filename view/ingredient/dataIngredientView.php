<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-terracotta text-white py-3 px-4">
                        <h2 class="h4 fw-bold mb-0">
                            <i class="fa-solid fa-carrot me-2 text-accent"></i><?= e($titleDlg) ?>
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

                        <form method="post" action="<?= e($base) ?>/ingredient/new">
                            <input type="hidden" name="id" value="<?= $objIngredient->getId() ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nombre del ingrediente</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Ej. Flor de Jamaica" value="<?= e($objIngredient->getName()) ?>" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="unit" class="form-label fw-semibold">Unidad de medida</label>
                                    <input type="text" id="unit" name="unit" class="form-control" placeholder="Ej. gramos, tazas, piezas" value="<?= e($objIngredient->getUnit()) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="food_group" class="form-label fw-semibold">Grupo alimenticio</label>
                                    <input type="text" id="food_group" name="food_group" class="form-control" placeholder="Ej. Especias, Verduras, Frutas" value="<?= e($objIngredient->getFoodGroup()) ?>" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold">Descripción</label>
                                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Describe su perfil de sabor y uso culinario..." required><?= e($objIngredient->getDescription()) ?></textarea>
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= e($base) ?>/ingredient/main" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-terracotta fw-semibold px-4">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Ingrediente
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
