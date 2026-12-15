<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\RedirectResponse;

/** A rule was broken in normal use. The message is shown to the user. */
class RescueException extends Exception
{
    public function render(): RedirectResponse
    {
        return back()->withInput()->with('error', $this->getMessage());
    }

    public function report(): bool
    {
        return true; // Expected, so it stays out of the error log.
    }
}
