<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-terracotta text-white py-3 px-4">
                        <h2 class="h4 fw-bold mb-0">
                            <i class="fa-solid fa-lightbulb me-2 text-accent"></i><?= e($titleDlg) ?>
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

                        <form method="post" action="<?= e($base) ?>/tip/new">
                            <input type="hidden" name="id" value="<?= $objTip->getId() ?>">

                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">Título del tip</label>
                                <input type="text" id="title" name="title" class="form-control" placeholder="Ej. Sellar carnes sin perder jugos" value="<?= e($objTip->getTitle()) ?>" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <label for="area" class="form-label fw-semibold">Área culinaria</label>
                                    <input type="text" id="area" name="area" class="form-control" placeholder="Ej. Técnicas de Cocción, Repostería" value="<?= e($objTip->getArea()) ?>" required>
                                </div>
                                <div class="col-md-5">
                                    <label for="level" class="form-label fw-semibold">Nivel</label>
                                    <select id="level" name="level" class="form-select" required>
                                        <?php foreach (['Básico', 'Intermedio', 'Avanzado'] as $lvl): ?>
                                            <option value="<?= e($lvl) ?>" <?= $objTip->getLevel() === $lvl ? 'selected' : '' ?>>
                                                <?= e($lvl) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="content" class="form-label fw-semibold">Consejo o técnica</label>
                                <textarea id="content" name="content" class="form-control" rows="4" placeholder="Explica paso a paso el consejo culinario..." required><?= e($objTip->getContent()) ?></textarea>
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= e($base) ?>/tip/main" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-terracotta fw-semibold px-4">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Tip
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
