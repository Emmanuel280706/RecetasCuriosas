<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-olive text-white py-3 px-4">
                        <h2 class="h4 fw-bold mb-0">
                            <i class="fa-solid fa-kitchen-set me-2 text-accent"></i><?= e($titleDlg) ?>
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

                        <form method="post" action="<?= e($base) ?>/utensil/new">
                            <input type="hidden" name="id" value="<?= $objUtensil->getId() ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nombre del utensilio</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Ej. Molcajete Tradicional" value="<?= e($objUtensil->getName()) ?>" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="material" class="form-label fw-semibold">Material</label>
                                    <input type="text" id="material" name="material" class="form-control" placeholder="Ej. Acero inoxidable, Hierro" value="<?= e($objUtensil->getMaterial()) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="usage_area" class="form-label fw-semibold">Área de uso</label>
                                    <input type="text" id="usage_area" name="usage_area" class="form-control" placeholder="Ej. Cocción, Corte, Repostería" value="<?= e($objUtensil->getUsageArea()) ?>" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold">Descripción</label>
                                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Indica su función y recomendaciones de uso..." required><?= e($objUtensil->getDescription()) ?></textarea>
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= e($base) ?>/utensil/main" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-olive fw-semibold px-4">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Utensilio
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
