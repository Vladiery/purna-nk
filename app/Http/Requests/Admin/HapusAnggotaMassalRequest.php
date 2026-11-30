<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class HapusAnggotaMassalRequest extends HapusMassalRequest
{
    protected function tabel(): string
    {
        return 'anggotas';
    }
}
