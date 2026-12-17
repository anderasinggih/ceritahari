<?php

namespace App\Exceptions;

use App\Models\Guest;
use RuntimeException;

class GuestAlreadyCheckedInException extends RuntimeException
{
    public function __construct(public readonly Guest $guest)
    {
        parent::__construct("Tamu {$guest->name} sudah check-in pada {$guest->checked_in_at->format('d M Y H:i')}.");
    }
}
