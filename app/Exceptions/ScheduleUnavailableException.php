<?php

namespace App\Exceptions;

use Exception;

class ScheduleUnavailableException extends Exception
{
    public function __construct(string $message = 'Jadwal ini tidak tersedia untuk dipesan.')
    {
        parent::__construct($message);
    }
}
