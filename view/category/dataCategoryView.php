<?php
$iconOptions = [
    'fa-utensils' => 'Cubiertos (General)',
    'fa-pepper-hot' => 'Chile / Mexicana',
    'fa-drumstick-bite' => 'Platos Fuertes / Carnes',
    'fa-cake-candles' => 'Postres y Repostería',
    'fa-bowl-food' => 'Sopas y Entradas',
    'fa-mug-hot' => 'Bebidas y Café',
    'fa-leaf' => 'Vegetariana / Saludable',
    'fa-fish' => 'Mariscos y Pescados',
    'fa-bread-slice' => 'Panadería Artesanal',
    'fa-fire-burner' => 'Parrilla y Brasas',
];
?>
<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-olive text-white py-3 px-4">
                        <h2 class="h4 fw-bold mb-0">
                            <i class="fa-solid fa-tags me-2 text-accent"></i><?= e($titleDlg) ?>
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

                        <form method="post" action="<?= e($base) ?>/category/new">
                            <input type="hidden" name="id" value="<?= $objCategory->getId() ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nombre de la categoría</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Ej. Cocina Vegetariana Creativa" value="<?= e($objCategory->getName()) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="cuisine_type" class="form-label fw-semibold">Tipo de cocina</label>
                                <input type="text" id="cuisine_type" name="cuisine_type" class="form-control" placeholder="Ej. Mexicana, Fusión, Mediterránea..." value="<?= e($objCategory->getCuisineType()) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="icon" class="form-label fw-semibold">Ícono representativo</label>
                                <select id="icon" name="icon" class="form-select">
                                    <?php foreach ($iconOptions as $iconClass => $label): ?>
                                        <option value="<?= e($iconClass) ?>" <?= $objCategory->getIcon() === $iconClass ? 'selected' : '' ?>>
                                            <?= e($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold">Descripción</label>
                                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Describe qué tipo de platillos agrupa esta categoría..." required><?= e($objCategory->getDescription()) ?></textarea>
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= e($base) ?>/category/main" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-olive fw-semibold px-4">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Categoría
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
