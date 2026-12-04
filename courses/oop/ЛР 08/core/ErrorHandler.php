<?php
declare(strict_types=1);

namespace Core;

use Throwable;

final class ErrorHandler
{
    private int $bufferLevel;

    public function __construct()
    {
        error_reporting(E_ALL);
        ini_set('display_errors', '0');
        ob_start();
        $this->bufferLevel = ob_get_level();

        set_error_handler([$this, 'errorHandler']);
        set_exception_handler([$this, 'exceptionHandler']);
        register_shutdown_function([$this, 'fatalErrorHandler']);
    }

    public function errorHandler(int $code, string $message, string $file, int $line): bool
    {
        if ((error_reporting() & $code) === 0) {
            return false;
        }

        http_response_code(500);
        $this->displayError('Предупреждение PHP', $code, $message, $file, $line, 500);
        return true;
    }

    public function exceptionHandler(Throwable $error): void
    {
        http_response_code(500);
        $this->displayError(
            get_class($error),
            $error->getCode(),
            $error->getMessage(),
            $error->getFile(),
            $error->getLine(),
            500,
        );
        exit(1);
    }

    public function fatalErrorHandler(): void
    {
        $lastError = error_get_last();
        if ($lastError !== null
            && in_array($lastError['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)
        ) {
            $this->displayError(
                'Фатальная ошибка PHP',
                $lastError['type'],
                $lastError['message'],
                $lastError['file'],
                $lastError['line'],
                500,
            );
        }
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->displayError('HTTP', 404, 'Страница не найдена.', __FILE__, __LINE__, 404);
    }

    private function displayError(
        string $type,
        int $code,
        string $message,
        string $file,
        int $line,
        int $status,
    ): void {
        $this->writeLog($type, $code, $message, $file, $line);

        if (ob_get_level() >= $this->bufferLevel) {
            while (ob_get_level() > $this->bufferLevel) {
                ob_end_clean();
            }
            ob_clean();
        }

        $template = match (true) {
            $status === 404 => '404',
            DEBUG === 1 => 'dev',
            default => 'prod',
        };
        require ROOT . '/errors/' . $template . '.php';
    }

    private function writeLog(string $type, int $code, string $message, string $file, int $line): void
    {
        $record = sprintf(
            "[%s] %s [%d] %s (%s:%d)\n",
            date(DATE_ATOM),
            $type,
            $code,
            str_replace(["\r", "\n"], [' ', ' '], $message),
            $file,
            $line,
        );

        if (!@error_log($record, 3, ROOT . '/tmp/errors.log')) {
            error_log($record);
        }
    }
}
