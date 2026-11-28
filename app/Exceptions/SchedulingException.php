<?php

namespace App\Exceptions;

use RuntimeException;

/** Error de regla de negocio al agendar una cita (mensaje apto para mostrarse al usuario). */
class SchedulingException extends RuntimeException
{
}
