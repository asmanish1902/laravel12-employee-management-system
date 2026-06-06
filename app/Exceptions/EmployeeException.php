<?php

namespace App\Exceptions;

use Exception;

class EmployeeException extends Exception
{
    public static function notFound(): self
    {
        return new self('Employee not found.');
    }

    public static function createFailed(): self
    {
        return new self('Unable to add employee.');
    }

    public static function updateFailed(): self
    {
        return new self('Unable to update employee.');
    }

    public static function deleteFailed(): self
    {
        return new self('Unable to delete employee.');
    }
}
