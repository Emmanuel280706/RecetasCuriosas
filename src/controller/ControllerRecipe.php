<?php
class ControllerRecipe extends Controller
{
    private static ?ControllerRecipe $instance = null;
    private RepositoryCategory $categoryRepo;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->repository = new RepositoryRecipe();
        $this->categoryRepo = new RepositoryCategory();
    }

    protected function validate(object $object): bool
    {

        if ($object->getId() < 0) {
            throw new Exception('El ID de la receta no es válido.');
        }
        if ($object->getTitle() === '') {
            throw new Exception('Se debe proporcionar un título para la receta.');
        }
        if ($object->getDescription() === '') {
            throw new Exception('Se debe proporcionar una descripción breve.');
        }
        if ($object->getIngredients() === '') {
            throw new Exception('Se deben listar los ingredientes de la receta.');
        }
        if ($object->getInstructions() === '') {
            throw new Exception('Se deben incluir los pasos de preparación.');
        }
        if ($object->getPrepTime() <= 0) {
            throw new Exception('El tiempo de preparación debe ser mayor a 0 minutos.');
        }
        if ($object->getServings() <= 0) {
            throw new Exception('El número de porciones debe ser mayor a 0.');
        }
        if ($object->getCategoryId() <= 0) {
            throw new Exception('Debes seleccionar una categoría válida.');
        }
        return true;
    }

    public function main(): void
    {
        $listRecipe = [];
        $listCategory = [];
        $errors = [];
        $successMsg = $this->consumeFlash('success');
        $errorMsg = $this->consumeFlash('error');
        if ($errorMsg) {
            $errors[] = $errorMsg;
        }

        try {

            $repo = $this->getRepository();
            $listRecipe = $repo->getAllWithRelations();
            $listCategory = $this->categoryRepo->getAll();
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        $isAuthenticated = self::isAuthenticated();
        require_once BASE_PATH . '/view/recipe/mainRecipeView.php';
    }

    public function detail(): void
    {
        $errors = [];
        $objRecipe = null;

        try {
            $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
            if ($id <= 0) {
                $this->setFlash('error', 'Receta no especificada.');
                $this->redirect('/recipe/main');
            }

            $repo = $this->getRepository();
            $objRecipe = $repo->getByIdWithRelations($id);
            if ($objRecipe === null) {
                $this->setFlash('error', 'La receta solicitada no fue encontrada.');
                $this->redirect('/recipe/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        $isAuthenticated = self::isAuthenticated();
        require_once BASE_PATH . '/view/recipe/detailRecipeView.php';
    }

    public function new(): void
    {
        $this->requireAuth();

        $titleDlg = 'Publicar nueva receta';
        $objRecipe = new Recipe();
        $listCategory = [];
        $errors = [];

        try {
            $listCategory = $this->categoryRepo->getAll();

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $id = (int)($_POST['id'] ?? 0);
                $titleDlg = $id > 0 ? 'Editar receta de cocina' : 'Publicar nueva receta';

                $objRecipe->setId($id);
                $objRecipe->setTitle((string)($_POST['title'] ?? ''));
                $objRecipe->setDescription((string)($_POST['description'] ?? ''));
                $objRecipe->setIngredients((string)($_POST['ingredients'] ?? ''));
                $objRecipe->setInstructions((string)($_POST['instructions'] ?? ''));
                $objRecipe->setPrepTime((int)($_POST['prep_time'] ?? 0));
                $objRecipe->setServings((int)($_POST['servings'] ?? 0));
                $objRecipe->setDifficulty((string)($_POST['difficulty'] ?? 'Media'));
                $objRecipe->setCategoryId((int)($_POST['category_id'] ?? 0));
                $objRecipe->setUserId(isset($_SESSION['userId']) ? (int)$_SESSION['userId'] : null);

                $this->save($objRecipe);
                $this->setFlash('success', $id > 0 ? 'Receta actualizada correctamente.' : '¡Receta publicada con éxito!');
                $this->redirect('/recipe/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/recipe/dataRecipeView.php';
    }

    public function edit(): void
    {
        $this->requireAuth();

        $titleDlg = 'Editar receta de cocina';
        $objRecipe = new Recipe();
        $listCategory = [];
        $errors = [];

        try {
            $listCategory = $this->categoryRepo->getAll();
            $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                $this->setFlash('error', 'Selecciona una receta válida para editar.');
                $this->redirect('/recipe/main');
            }
            $found = $this->getRepository()->getById($id);
            if ($found === null) {
                $this->setFlash('error', 'La receta solicitada no existe.');
                $this->redirect('/recipe/main');
            }
            $objRecipe = $found;
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/recipe/dataRecipeView.php';
    }

    public function delete(): void
    {
        $this->requireAuth();

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
                $id = (int)$_POST['id'];
                $this->getRepository()->delete($id);
                $this->setFlash('success', 'Receta eliminada correctamente.');
            }
        } catch (Throwable $ex) {
            $this->setFlash('error', 'Error al eliminar la receta: ' . $ex->getMessage());
        }

        $this->redirect('/recipe/main');
    }
}
?>
