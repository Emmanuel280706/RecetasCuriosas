<?php
class FrontController
{
    private string $prefix;
    private string $currentRoute = '/';

    public function __construct()
    {
        $this->prefix = defined('BASE_URL') ? BASE_URL : '';
    }

    public function getCurrentRoute(): string
    {
        return $this->currentRoute;
    }

    public function getRoute(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        if ($this->prefix !== '' && str_starts_with(strtolower($uri), strtolower($this->prefix))) {
            $route = substr($uri, strlen($this->prefix));
        } else {
            $route = $uri;
        }

        $route = str_ireplace('/index.php', '', $route);
        $route = '/' . trim($route, '/');
        if ($route === '//') {
            $route = '/';
        }

        $this->currentRoute = $route;
        SimpleLogger::getInstance()->info('Ruta procesada por FrontController', ['route' => $route, 'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET']);

        switch ($route) {
            case '/':
            case '/inicio':
            case '/portada':
                require_once BASE_PATH . '/view/home/portadaView.php';
                break;

            case '/recetas':
            case '/recipe/main':
                ControllerRecipe::getInstance()->main();
                break;
            case '/recipe/detail':
                ControllerRecipe::getInstance()->detail();
                break;
            case '/recipe/new':
                ControllerRecipe::getInstance()->new();
                break;
            case '/recipe/edit':
                ControllerRecipe::getInstance()->edit();
                break;
            case '/recipe/delete':
                ControllerRecipe::getInstance()->delete();
                break;

            case '/categorias':
            case '/category/main':
                ControllerCategory::getInstance()->main();
                break;
            case '/category/new':
                ControllerCategory::getInstance()->new();
                break;
            case '/category/edit':
                ControllerCategory::getInstance()->edit();
                break;
            case '/category/delete':
                ControllerCategory::getInstance()->delete();
                break;

            case '/ingredientes':
            case '/ingredient/main':
                ControllerIngredient::getInstance()->main();
                break;
            case '/ingredient/new':
                ControllerIngredient::getInstance()->new();
                break;
            case '/ingredient/edit':
                ControllerIngredient::getInstance()->edit();
                break;
            case '/ingredient/delete':
                ControllerIngredient::getInstance()->delete();
                break;

            case '/utensilios':
            case '/utensil/main':
                ControllerUtensil::getInstance()->main();
                break;
            case '/utensil/new':
                ControllerUtensil::getInstance()->new();
                break;
            case '/utensil/edit':
                ControllerUtensil::getInstance()->edit();
                break;
            case '/utensil/delete':
                ControllerUtensil::getInstance()->delete();
                break;

            case '/tips':
            case '/tip/main':
                ControllerTip::getInstance()->main();
                break;
            case '/tip/new':
                ControllerTip::getInstance()->new();
                break;
            case '/tip/edit':
                ControllerTip::getInstance()->edit();
                break;
            case '/tip/delete':
                ControllerTip::getInstance()->delete();
                break;

            case '/usuarios':
            case '/user/main':
                ControllerUser::getInstance()->main();
                break;
            case '/user/new':
                ControllerUser::getInstance()->new();
                break;
            case '/user/edit':
                ControllerUser::getInstance()->edit();
                break;
            case '/user/delete':
                ControllerUser::getInstance()->delete();
                break;
            case '/login':
            case '/user/login':
                ControllerUser::getInstance()->login();
                break;
            case '/registro':
            case '/user/register':
                ControllerUser::getInstance()->register();
                break;
            case '/logout':
            case '/user/logout':
                ControllerUser::getInstance()->logout();
                break;

            default:
                http_response_code(404);
                require_once BASE_PATH . '/view/home/portadaView.php';
                break;
        }
    }
}
?>
