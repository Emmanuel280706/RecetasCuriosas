<?php
if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

require_once BASE_PATH . '/src/FrontController.php';

require_once BASE_PATH . '/src/utils/SimpleLogger.php';

require_once BASE_PATH . '/src/persistence/MyConnection.php';

require_once BASE_PATH . '/src/persistence/entity/User.php';
require_once BASE_PATH . '/src/persistence/entity/Category.php';
require_once BASE_PATH . '/src/persistence/entity/Recipe.php';
require_once BASE_PATH . '/src/persistence/entity/Ingredient.php';
require_once BASE_PATH . '/src/persistence/entity/Utensil.php';
require_once BASE_PATH . '/src/persistence/entity/Tip.php';

require_once BASE_PATH . '/src/persistence/repository/Repository.php';
require_once BASE_PATH . '/src/persistence/repository/RepositoryUser.php';
require_once BASE_PATH . '/src/persistence/repository/RepositoryCategory.php';
require_once BASE_PATH . '/src/persistence/repository/RepositoryRecipe.php';
require_once BASE_PATH . '/src/persistence/repository/RepositoryIngredient.php';
require_once BASE_PATH . '/src/persistence/repository/RepositoryUtensil.php';
require_once BASE_PATH . '/src/persistence/repository/RepositoryTip.php';

require_once BASE_PATH . '/src/controller/Controller.php';
require_once BASE_PATH . '/src/controller/ControllerUser.php';
require_once BASE_PATH . '/src/controller/ControllerCategory.php';
require_once BASE_PATH . '/src/controller/ControllerRecipe.php';
require_once BASE_PATH . '/src/controller/ControllerIngredient.php';
require_once BASE_PATH . '/src/controller/ControllerUtensil.php';
require_once BASE_PATH . '/src/controller/ControllerTip.php';

$frontController = new FrontController();

SimpleLogger::getInstance()->info('Sistema Recetas Curiosas inicializado correctamente');

$dbConnected = false;
try {
    MyConnection::getInstance()->connect();
    $dbConnected = true;
} catch (Throwable $ex) {
    SimpleLogger::getInstance()->error('Conexión inicial a base de datos no disponible', [
        'error' => $ex->getMessage()
    ]);
}
?>
