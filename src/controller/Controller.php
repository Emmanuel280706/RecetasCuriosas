<?php
abstract class Controller
{
    protected ?Repository $repository = null;

    public function getRepository(): Repository
    {
        return $this->repository;
    }

    abstract protected function validate(object $object): bool;

    public function save(object $object): bool
    {
        try {
            if ($this->validate($object)) {
                return $this->repository->save($object);
            }
            return false;
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar la función save en controlador', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public static function isAuthenticated(): bool
    {
        return isset($_SESSION['login']) && (int)$_SESSION['login'] === 1;
    }

    protected function requireAuth(): void
    {
        if (!self::isAuthenticated()) {
            SimpleLogger::getInstance()->warning('Acceso denegado a ruta protegida sin sesión activa', [
                'uri' => $_SERVER['REQUEST_URI'] ?? '',
                'clase' => static::class
            ]);
            $this->setFlash('error', 'Debes iniciar sesión para acceder a esta sección.');
            $this->redirect('/user/login');
        }
    }

    protected function redirect(string $path): void
    {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        $target = (defined('BASE_URL') ? BASE_URL : '') . $path;
        header('Location: ' . $target);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash_' . $type] = $message;
    }

    protected function consumeFlash(string $type): ?string
    {
        $key = 'flash_' . $type;
        if (!empty($_SESSION[$key])) {
            $msg = (string)$_SESSION[$key];
            unset($_SESSION[$key]);
            return $msg;
        }
        return null;
    }
}
?>
