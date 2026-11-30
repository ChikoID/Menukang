<?php

namespace App\Exceptions;

use LogicException;

/**
 * Thrown when code tries to change an offer (or its items) after the customer approved it.
 * The agreement is the written record both parties refer back to, so it must not change.
 */
class AgreementLockedException extends LogicException
{
    public function __construct(string $message = 'Kesepakatan sudah disetujui dan tidak bisa diubah.')
    {
        parent::__construct($message);
    }
}
