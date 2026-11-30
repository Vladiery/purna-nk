<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class HapusBeritaMassalRequest extends HapusMassalRequest
{
    protected function tabel(): string
    {
        return 'beritas';
    }
}
