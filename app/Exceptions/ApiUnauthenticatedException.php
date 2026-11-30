<?php

namespace App\Exceptions;

use RuntimeException;

/** Az API 401-et adott: a token hiányzik, lejárt vagy érvénytelen. */
class ApiUnauthenticatedException extends RuntimeException
{
}
