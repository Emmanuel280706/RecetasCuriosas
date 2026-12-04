<?php
class ControllerUtensil extends Controller
{
    private static ?ControllerUtensil $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->repository = new RepositoryUtensil();
    }

    protected function validate(object $object): bool
    {
        if ($object->getId() < 0) {
            throw new Exception('El ID del utensilio no es válido.');
        }
        if ($object->getName() === '') {
            throw new Exception('Se debe proporcionar el nombre del utensilio.');
        }
        if ($object->getMaterial() === '') {
            throw new Exception('Se debe indicar el material del utensilio.');
        }
        if ($object->getUsageArea() === '') {
            throw new Exception('Se debe indicar el área de uso.');
        }
        if ($object->getDescription() === '') {
            throw new Exception('Se debe proporcionar una descripción.');
        }
        return true;
    }

    public function main(): void
    {
        $this->requireAuth();

        $listUtensil = [];
        $errors = [];
        $successMsg = $this->consumeFlash('success');
        $errorMsg = $this->consumeFlash('error');
        if ($errorMsg) {
            $errors[] = $errorMsg;
        }

        try {
            $listUtensil = $this->getRepository()->getAll();
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/utensil/mainUtensilView.php';
    }

    public function new(): void
    {
        $this->requireAuth();

        $titleDlg = 'Nuevo utensilio de cocina';
        $objUtensil = new Utensil();
        $errors = [];

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $id = (int)($_POST['id'] ?? 0);
                $titleDlg = $id > 0 ? 'Editar utensilio de cocina' : 'Nuevo utensilio de cocina';

                $objUtensil->setId($id);
                $objUtensil->setName((string)($_POST['name'] ?? ''));
                $objUtensil->setMaterial((string)($_POST['material'] ?? ''));
                $objUtensil->setUsageArea((string)($_POST['usage_area'] ?? ''));
                $objUtensil->setDescription((string)($_POST['description'] ?? ''));

                $this->save($objUtensil);
                $this->setFlash('success', $id > 0 ? 'Utensilio actualizado correctamente.' : 'Utensilio agregado correctamente.');
                $this->redirect('/utensil/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/utensil/dataUtensilView.php';
    }

    public function edit(): void
    {
        $this->requireAuth();

        $titleDlg = 'Editar utensilio de cocina';
        $objUtensil = new Utensil();
        $errors = [];

        try {
            $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                $this->setFlash('error', 'Selecciona un utensilio válido para editar.');
                $this->redirect('/utensil/main');
            }
            $found = $this->getRepository()->getById($id);
            if ($found === null) {
                $this->setFlash('error', 'El utensilio solicitado no existe.');
                $this->redirect('/utensil/main');
            }
            $objUtensil = $found;
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/utensil/dataUtensilView.php';
    }

    public function delete(): void
    {
        $this->requireAuth();

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
                $id = (int)$_POST['id'];
                $this->getRepository()->delete($id);
                $this->setFlash('success', 'Utensilio eliminado correctamente.');
            }
        } catch (Throwable $ex) {
            $this->setFlash('error', 'Error al eliminar utensilio: ' . $ex->getMessage());
        }

        $this->redirect('/utensil/main');
    }
}
?>
