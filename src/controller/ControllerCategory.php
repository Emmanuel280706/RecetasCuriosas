<?php
class ControllerCategory extends Controller
{
    private static ?ControllerCategory $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->repository = new RepositoryCategory();
    }

    protected function validate(object $object): bool
    {

        if ($object->getId() < 0) {
            throw new Exception('El ID de la categoría no es válido.');
        }
        if ($object->getName() === '') {
            throw new Exception('Se debe proporcionar un nombre para la categoría.');
        }
        if ($object->getDescription() === '') {
            throw new Exception('Se debe proporcionar una descripción.');
        }
        if ($object->getCuisineType() === '') {
            throw new Exception('Se debe indicar el tipo de cocina.');
        }
        return true;
    }

    public function main(): void
    {

        $this->requireAuth();

        $listCategory = [];
        $errors = [];
        $successMsg = $this->consumeFlash('success');
        $errorMsg = $this->consumeFlash('error');
        if ($errorMsg) {
            $errors[] = $errorMsg;
        }

        try {

            $repo = $this->getRepository();
            $listCategory = $repo->getAllWithRecipeCount();
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/category/mainCategoryView.php';
    }

    public function new(): void
    {
        $this->requireAuth();

        $titleDlg = 'Nueva categoría culinaria';
        $objCategory = new Category();
        $errors = [];

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $id = (int)($_POST['id'] ?? 0);
                $titleDlg = $id > 0 ? 'Editar categoría culinaria' : 'Nueva categoría culinaria';

                $objCategory->setId($id);
                $objCategory->setName((string)($_POST['name'] ?? ''));
                $objCategory->setDescription((string)($_POST['description'] ?? ''));
                $objCategory->setCuisineType((string)($_POST['cuisine_type'] ?? ''));
                $objCategory->setIcon((string)($_POST['icon'] ?? 'fa-utensils'));

                $this->save($objCategory);
                $this->setFlash('success', $id > 0 ? 'Categoría actualizada correctamente.' : 'Categoría creada correctamente.');
                $this->redirect('/category/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/category/dataCategoryView.php';
    }

    public function edit(): void
    {
        $this->requireAuth();

        $titleDlg = 'Editar categoría culinaria';
        $objCategory = new Category();
        $errors = [];

        try {
            $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                $this->setFlash('error', 'Selecciona una categoría válida para editar.');
                $this->redirect('/category/main');
            }
            $found = $this->getRepository()->getById($id);
            if ($found === null) {
                $this->setFlash('error', 'La categoría solicitada no existe.');
                $this->redirect('/category/main');
            }
            $objCategory = $found;
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/category/dataCategoryView.php';
    }

    public function delete(): void
    {
        $this->requireAuth();

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
                $id = (int)$_POST['id'];

                $repo = $this->getRepository();
                $usedCount = $repo->countRecipes($id);

                if ($usedCount > 0) {
                    $this->setFlash(
                        'error',
                        "No se puede eliminar la categoría porque tiene {$usedCount} receta(s) asociada(s). Reasigna o elimina esas recetas primero."
                    );
                    $this->redirect('/category/main');
                }

                $repo->delete($id);
                $this->setFlash('success', 'Categoría eliminada correctamente.');
            }
        } catch (Throwable $ex) {
            $this->setFlash('error', 'No se pudo eliminar la categoría: ' . $ex->getMessage());
        }

        $this->redirect('/category/main');
    }
}
?>
