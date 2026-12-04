<?php
class ControllerIngredient extends Controller
{
    private static ?ControllerIngredient $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->repository = new RepositoryIngredient();
    }

    protected function validate(object $object): bool
    {
        if ($object->getId() < 0) {
            throw new Exception('El ID del ingrediente no es válido.');
        }
        if ($object->getName() === '') {
            throw new Exception('Se debe proporcionar el nombre del ingrediente.');
        }
        if ($object->getUnit() === '') {
            throw new Exception('Se debe indicar la unidad de medida.');
        }
        if ($object->getFoodGroup() === '') {
            throw new Exception('Se debe indicar el grupo alimenticio.');
        }
        if ($object->getDescription() === '') {
            throw new Exception('Se debe proporcionar una descripción.');
        }
        return true;
    }

    public function main(): void
    {
        $listIngredient = [];
        $errors = [];
        $successMsg = $this->consumeFlash('success');
        $errorMsg = $this->consumeFlash('error');
        if ($errorMsg) {
            $errors[] = $errorMsg;
        }

        try {
            $listIngredient = $this->getRepository()->getAll();
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        $isAuthenticated = self::isAuthenticated();
        require_once BASE_PATH . '/view/ingredient/mainIngredientView.php';
    }

    public function new(): void
    {
        $this->requireAuth();

        $titleDlg = 'Nuevo ingrediente';
        $objIngredient = new Ingredient();
        $errors = [];

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $id = (int)($_POST['id'] ?? 0);
                $titleDlg = $id > 0 ? 'Editar ingrediente' : 'Nuevo ingrediente';

                $objIngredient->setId($id);
                $objIngredient->setName((string)($_POST['name'] ?? ''));
                $objIngredient->setUnit((string)($_POST['unit'] ?? ''));
                $objIngredient->setFoodGroup((string)($_POST['food_group'] ?? ''));
                $objIngredient->setDescription((string)($_POST['description'] ?? ''));

                $this->save($objIngredient);
                $this->setFlash('success', $id > 0 ? 'Ingrediente actualizado correctamente.' : 'Ingrediente registrado correctamente.');
                $this->redirect('/ingredient/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/ingredient/dataIngredientView.php';
    }

    public function edit(): void
    {
        $this->requireAuth();

        $titleDlg = 'Editar ingrediente';
        $objIngredient = new Ingredient();
        $errors = [];

        try {
            $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                $this->setFlash('error', 'Selecciona un ingrediente válido para editar.');
                $this->redirect('/ingredient/main');
            }
            $found = $this->getRepository()->getById($id);
            if ($found === null) {
                $this->setFlash('error', 'El ingrediente solicitado no existe.');
                $this->redirect('/ingredient/main');
            }
            $objIngredient = $found;
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/ingredient/dataIngredientView.php';
    }

    public function delete(): void
    {
        $this->requireAuth();

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
                $id = (int)$_POST['id'];
                $this->getRepository()->delete($id);
                $this->setFlash('success', 'Ingrediente eliminado correctamente.');
            }
        } catch (Throwable $ex) {
            $this->setFlash('error', 'Error al eliminar ingrediente: ' . $ex->getMessage());
        }

        $this->redirect('/ingredient/main');
    }
}
?>
