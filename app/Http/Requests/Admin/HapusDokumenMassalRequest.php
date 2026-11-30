<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class HapusDokumenMassalRequest extends HapusMassalRequest
{
    protected function tabel(): string
    {
        return 'dokumens';
    }
}
