<?php
class ControllerTip extends Controller
{
    private static ?ControllerTip $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->repository = new RepositoryTip();
    }

    protected function validate(object $object): bool
    {
        if ($object->getId() < 0) {
            throw new Exception('El ID del tip culinario no es válido.');
        }
        if ($object->getTitle() === '') {
            throw new Exception('Se debe proporcionar un título para el tip.');
        }
        if ($object->getArea() === '') {
            throw new Exception('Se debe indicar el área culinaria.');
        }
        if ($object->getContent() === '') {
            throw new Exception('Se debe proporcionar la descripción del tip.');
        }
        return true;
    }

    public function main(): void
    {
        $this->requireAuth();

        $listTip = [];
        $errors = [];
        $successMsg = $this->consumeFlash('success');
        $errorMsg = $this->consumeFlash('error');
        if ($errorMsg) {
            $errors[] = $errorMsg;
        }

        try {
            $repo = $this->getRepository();
            $listTip = $repo->getAllWithAuthor();
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/tip/mainTipView.php';
    }

    public function new(): void
    {
        $this->requireAuth();

        $titleDlg = 'Nuevo tip culinario';
        $objTip = new Tip();
        $errors = [];

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $id = (int)($_POST['id'] ?? 0);
                $titleDlg = $id > 0 ? 'Editar tip culinario' : 'Nuevo tip culinario';

                $objTip->setId($id);
                $objTip->setTitle((string)($_POST['title'] ?? ''));
                $objTip->setArea((string)($_POST['area'] ?? ''));
                $objTip->setLevel((string)($_POST['level'] ?? 'Básico'));
                $objTip->setContent((string)($_POST['content'] ?? ''));
                $objTip->setUserId(isset($_SESSION['userId']) ? (int)$_SESSION['userId'] : null);

                $this->save($objTip);
                $this->setFlash('success', $id > 0 ? 'Tip actualizado correctamente.' : 'Tip culinario guardado correctamente.');
                $this->redirect('/tip/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/tip/dataTipView.php';
    }

    public function edit(): void
    {
        $this->requireAuth();

        $titleDlg = 'Editar tip culinario';
        $objTip = new Tip();
        $errors = [];

        try {
            $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                $this->setFlash('error', 'Selecciona un tip válido para editar.');
                $this->redirect('/tip/main');
            }
            $found = $this->getRepository()->getById($id);
            if ($found === null) {
                $this->setFlash('error', 'El tip solicitado no existe.');
                $this->redirect('/tip/main');
            }
            $objTip = $found;
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/tip/dataTipView.php';
    }

    public function delete(): void
    {
        $this->requireAuth();

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
                $id = (int)$_POST['id'];
                $this->getRepository()->delete($id);
                $this->setFlash('success', 'Tip culinario eliminado correctamente.');
            }
        } catch (Throwable $ex) {
            $this->setFlash('error', 'Error al eliminar tip: ' . $ex->getMessage());
        }

        $this->redirect('/tip/main');
    }
}
?>
