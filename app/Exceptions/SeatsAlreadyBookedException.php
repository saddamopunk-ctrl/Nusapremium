<?php

namespace App\Exceptions;

use Exception;

class SeatsAlreadyBookedException extends Exception
{
    public function __construct(string $message = 'Kursi yang Anda pilih sudah dipesan oleh pengguna lain.')
    {
        parent::__construct($message);
    }
}
