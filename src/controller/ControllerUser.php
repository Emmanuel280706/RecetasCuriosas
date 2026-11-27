<?php
class ControllerUser extends Controller
{
    private static ?ControllerUser $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->repository = new RepositoryUser();
    }

    protected function validate(object $object): bool
    {

        if ($object->getId() < 0) {
            throw new Exception('El ID del usuario no es válido.');
        }
        if ($object->getName() === '') {
            throw new Exception('Se debe proporcionar un nombre completo.');
        }
        if ($object->getPhone() === '') {
            throw new Exception('Se debe proporcionar un número de teléfono.');
        }
        if ($object->getEmail() === '' || !filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Se debe proporcionar un correo electrónico válido.');
        }
        if ($object->getPassword() === '') {
            throw new Exception('Se debe proporcionar una contraseña.');
        }
        return true;
    }

    public function main(): void
    {
        $this->requireAuth();

        $listUser = [];
        $errors = [];
        $successMsg = $this->consumeFlash('success');
        $errorMsg = $this->consumeFlash('error');
        if ($errorMsg) {
            $errors[] = $errorMsg;
        }

        try {
            $listUser = $this->getRepository()->getAll();
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/user/mainUserView.php';
    }

    public function new(): void
    {
        $this->requireAuth();

        $titleDlg = 'Agregar nuevo usuario';
        $isEdit = false;
        $objUser = new User();
        $errors = [];

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $id = (int)($_POST['id'] ?? 0);
                $isEdit = $id > 0;
                $titleDlg = $isEdit ? 'Editar información de usuario' : 'Agregar nuevo usuario';

                $objUser->setId($id);
                $objUser->setName((string)($_POST['name'] ?? ''));
                $objUser->setPhone((string)($_POST['phone'] ?? ''));
                $objUser->setEmail((string)($_POST['email'] ?? ''));

                $repo = $this->getRepository();
                $existingByEmail = $repo->getByEmail($objUser->getEmail());
                if ($existingByEmail !== null && $existingByEmail->getId() !== $id) {
                    throw new Exception('El correo electrónico ya está registrado por otro usuario.');
                }

                $rawPassword = (string)($_POST['password'] ?? '');
                if ($id === 0) {
                    if (strlen($rawPassword) < 6) {
                        throw new Exception('La contraseña debe tener al menos 6 caracteres.');
                    }
                    $objUser->setPassword(password_hash($rawPassword, PASSWORD_DEFAULT));
                } else {
                    $current = $repo->getById($id);
                    if ($current === null) {
                        throw new Exception('No se encontró el usuario a actualizar.');
                    }
                    if ($rawPassword !== '') {
                        if (strlen($rawPassword) < 6) {
                            throw new Exception('La nueva contraseña debe tener al menos 6 caracteres.');
                        }
                        $objUser->setPassword(password_hash($rawPassword, PASSWORD_DEFAULT));
                    } else {
                        $objUser->setPassword($current->getPassword());
                    }
                }

                $this->save($objUser);

                if (isset($_SESSION['userId']) && (int)$_SESSION['userId'] === $id) {
                    $_SESSION['userName'] = $objUser->getName();
                    $_SESSION['userEmail'] = $objUser->getEmail();
                }

                $this->setFlash('success', $isEdit ? 'Usuario actualizado correctamente.' : 'Usuario registrado correctamente.');
                $this->redirect('/user/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/user/dataUserView.php';
    }

    public function edit(): void
    {
        $this->requireAuth();

        $titleDlg = 'Editar información de usuario';
        $isEdit = true;
        $objUser = new User();
        $errors = [];

        try {
            $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                $this->setFlash('error', 'Selecciona un usuario válido para editar.');
                $this->redirect('/user/main');
            }
            $found = $this->getRepository()->getById($id);
            if ($found === null) {
                $this->setFlash('error', 'El usuario solicitado no existe.');
                $this->redirect('/user/main');
            }
            $objUser = $found;
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/user/dataUserView.php';
    }

    public function delete(): void
    {
        $this->requireAuth();

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
                $id = (int)$_POST['id'];
                if (isset($_SESSION['userId']) && (int)$_SESSION['userId'] === $id) {
                    $this->setFlash('error', 'No puedes eliminar tu propia cuenta mientras tienes la sesión activa.');
                    $this->redirect('/user/main');
                }
                $this->getRepository()->delete($id);
                $this->setFlash('success', 'Usuario eliminado correctamente.');
            }
        } catch (Throwable $ex) {
            $this->setFlash('error', 'Error al eliminar usuario: ' . $ex->getMessage());
        }

        $this->redirect('/user/main');
    }

    public function login(): void
    {
        if (self::isAuthenticated()) {
            $this->redirect('/recipe/main');
        }

        $errors = [];
        $successMsg = $this->consumeFlash('success');
        $flashError = $this->consumeFlash('error');
        if ($flashError) {
            $errors[] = $flashError;
        }

        $email = '';

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $email = strtolower(trim((string)($_POST['email'] ?? '')));
                $password = (string)($_POST['password'] ?? '');

                if ($email === '' || $password === '') {
                    throw new Exception('Ingresa tu correo electrónico y contraseña.');
                }

                $repo = $this->getRepository();
                $user = $repo->getByEmail($email);

                if ($user === null || !password_verify($password, $user->getPassword())) {
                    SimpleLogger::getInstance()->warning('Intento de inicio de sesión fallido', ['email' => $email]);
                    throw new Exception('Credenciales incorrectas. Verifica tu correo y contraseña.');
                }

                session_regenerate_id(true);
                $_SESSION['userId'] = $user->getId();
                $_SESSION['userName'] = $user->getName();
                $_SESSION['userEmail'] = $user->getEmail();
                $_SESSION['login'] = 1;

                SimpleLogger::getInstance()->info('Inicio de sesión exitoso', [
                    'user_id' => $user->getId(),
                    'email' => $user->getEmail()
                ]);

                $this->setFlash('success', '¡Bienvenido de nuevo, ' . $user->getName() . '!');
                $this->redirect('/recipe/main');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/user/loginUserView.php';
    }

    public function register(): void
    {
        if (self::isAuthenticated()) {
            $this->redirect('/recipe/main');
        }

        $errors = [];
        $objUser = new User();

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
                $objUser->setId(0);
                $objUser->setName((string)($_POST['name'] ?? ''));
                $objUser->setPhone((string)($_POST['phone'] ?? ''));
                $objUser->setEmail((string)($_POST['email'] ?? ''));

                $password = (string)($_POST['password'] ?? '');
                $confirm = (string)($_POST['confirm_password'] ?? '');

                if (strlen($password) < 6) {
                    throw new Exception('La contraseña debe tener al menos 6 caracteres.');
                }
                if ($password !== $confirm) {
                    throw new Exception('Las contraseñas no coinciden.');
                }

                $repo = $this->getRepository();
                if ($repo->getByEmail($objUser->getEmail()) !== null) {
                    throw new Exception('Ya existe una cuenta registrada con ese correo electrónico.');
                }

                $objUser->setPassword(password_hash($password, PASSWORD_DEFAULT));
                $this->save($objUser);

                SimpleLogger::getInstance()->info('Nuevo usuario registrado públicamente', [
                    'email' => $objUser->getEmail()
                ]);

                $this->setFlash('success', '¡Cuenta creada con éxito! Ahora puedes iniciar sesión con tus credenciales.');
                $this->redirect('/user/login');
            }
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        $base = BASE_URL;
        require_once BASE_PATH . '/view/user/registerUserView.php';
    }

    public function logout(): void
    {
        $email = $_SESSION['userEmail'] ?? 'desconocido';
        SimpleLogger::getInstance()->info('Cierre de sesión de usuario', ['email' => $email]);

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        $this->redirect('/');
    }
}
?>
