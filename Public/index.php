<?php

/*
|--------------------------------------------------------------------------
| ERROR REPORTING (DEV ONLY)
|--------------------------------------------------------------------------
*/

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/*
|--------------------------------------------------------------------------
| SESSION START
|--------------------------------------------------------------------------
*/

session_start();

/*
|--------------------------------------------------------------------------
| BASE PATH
|--------------------------------------------------------------------------
*/

define('BASE_PATH', dirname(__DIR__));

/*
|--------------------------------------------------------------------------
| AUTOLOAD
|--------------------------------------------------------------------------
*/

require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/App/Inc/Database.php';
require_once BASE_PATH . '/App/Inc/CustomPath.php';

/*
|--------------------------------------------------------------------------
| LOAD ENV
|--------------------------------------------------------------------------
*/

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

/*
|--------------------------------------------------------------------------
| GLOBAL ERROR HANDLER
|--------------------------------------------------------------------------
*/

use App\Inc\ErrorHandler;

ErrorHandler::register();

/*
|--------------------------------------------------------------------------
| CORE SERVICES
|--------------------------------------------------------------------------
*/

use App\Inc\Auth;
use App\Repository\UserRepository;
use App\Repository\CatalogRepository;
use App\Repository\FormatRepository;
use App\Service\UserService;
use App\Service\CatalogService;
use App\Service\FormatService;
use App\Validation\Validator;
/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Controller\UserController;
use App\Controller\CatalogController;
use App\Controller\DetailsController;
use App\Controller\SuggestController;
use App\Controller\ApiUserController;
use App\Controller\ApiCatalogController;
use App\Controller\ApiDetailsController;

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
*/

$db = Database::getConnection();

/*
|--------------------------------------------------------------------------
| REPOSITORIES
|--------------------------------------------------------------------------
*/

$userRepo    = new UserRepository($db);
$catalogRepo = new CatalogRepository($db);
$formatRepo  = new FormatRepository($db);

/*
|--------------------------------------------------------------------------
| SERVICES
|--------------------------------------------------------------------------
*/

$userService    = new UserService($userRepo);
$catalogService = new CatalogService($catalogRepo);
$formatService  = new FormatService($formatRepo);

/*
|--------------------------------------------------------------------------
| VALIDATOR
|--------------------------------------------------------------------------
*/

$validator = new Validator();

/*
|--------------------------------------------------------------------------
| CONTROLLERS INIT
|--------------------------------------------------------------------------
*/

$userController = new UserController($userService, $validator);
$catalogController = new CatalogController($catalogService);
$detailsController = new DetailsController($catalogService);
$suggestController = new SuggestController($formatService);

$apiUserController = new ApiUserController($userService);
$apiCatalogController = new ApiCatalogController($catalogService);
$apiDetailsController = new ApiDetailsController($catalogService);

/*
|--------------------------------------------------------------------------
| ROUTING
|--------------------------------------------------------------------------
*/

$page = $_GET['page'] ?? 'home';

/*
|--------------------------------------------------------------------------
| PROTECTED PAGES
|--------------------------------------------------------------------------
*/

$protectedPages = [
    'home',
    'catalog',
    'details',
    'suggest'
];

if (in_array($page, $protectedPages)) {
    Auth::requireLogin();
}

/*
|--------------------------------------------------------------------------
| ROUTE HANDLER
|--------------------------------------------------------------------------
*/

switch ($page) {

    /*
    |--------------------------------------------------------------------------
    | WEB PAGES
    |--------------------------------------------------------------------------
    */

    case 'home':
        $userController->showLogin();
        break;

    case 'login':
        $userController->showLogin();
        break;

    case 'register':
        $userController->showRegister();
        break;

    case 'login-submit':
        $userController->login();
        break;

    case 'register-submit':
        $userController->register();
        break;

    case 'logout':
        $userController->logout();
        break;

    case 'catalog':
        $catalogController->index();
        break;

    case 'details':
        $detailsController->show();
        break;

    case 'suggest':
        $suggestController->index();
        break;

        /*
        |--------------------------------------------------------------------------
        | API ROUTES
        |--------------------------------------------------------------------------
        */

    case 'api-login':
        $apiUserController->login();
        break;

    case 'api-register':
        $apiUserController->register();
        break;

    case 'api-logout':
        $apiUserController->logout();
        break;

    case 'api-catalog':
        $apiCatalogController->index();
        break;

    case 'api-details':
        $apiDetailsController->show();
        break;

        /*
        |--------------------------------------------------------------------------
        | DEFAULT (404 HANDLED BY ERROR HANDLER)
        |--------------------------------------------------------------------------
        */

    default:
        throw new \App\Exceptions\NotFoundException("Page not found");
}
