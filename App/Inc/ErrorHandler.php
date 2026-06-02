<?php

namespace App\Inc;

use Throwable;
use App\Exceptions\ValidationException;
use App\Exceptions\NotFoundException;
use App\Exceptions\BusinessException;

class ErrorHandler
{
    public static function register(): void
    {
        set_exception_handler([self::class, 'handle']);
    }

    public static function handle(Throwable $e): void
    {
        /*
        |----------------------------------
        | 404 NOT FOUND
        |----------------------------------
        */
        if ($e instanceof NotFoundException) {

            http_response_code(404);

            require BASE_PATH . '/view/errors/404.php';
            exit;
        }

        /*
        |----------------------------------
        | VALIDATION ERROR
        |----------------------------------
        */
        if ($e instanceof ValidationException) {

            $_SESSION['errors'] = $e->getErrors();

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

        /*
|--------------------------------------------------------------------------
| BUSINESS ERROR
|--------------------------------------------------------------------------
*/
        if ($e instanceof BusinessException) {

            $_SESSION['error'] = $e->getMessage();

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }

        /*
        |----------------------------------
        | 500 SERVER ERROR
        |----------------------------------
        */
        http_response_code(500);

        error_log($e->getMessage());

        require BASE_PATH . '/view/errors/500.php';
        exit;
    }
}
