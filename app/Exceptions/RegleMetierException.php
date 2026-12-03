<?php

namespace App\Exceptions;

use DomainException;

/** Violation d'une règle métier (campagnes, activités…) : le message est destiné à l'utilisateur. */
class RegleMetierException extends DomainException {}
