<?php

namespace App\Exceptions;

use RuntimeException;

/** A REST API nem érhető el (hálózati hiba, időtúllépés). */
class ApiUnavailableException extends RuntimeException
{
}
