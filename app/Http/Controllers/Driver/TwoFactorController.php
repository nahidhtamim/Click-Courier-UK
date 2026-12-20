<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Concerns\ManagesTwoFactor;
use App\Http\Controllers\Controller;

class TwoFactorController extends Controller
{
    use ManagesTwoFactor;

    protected function twoFactorRoute(string $name): string
    {
        return 'two-factor.' . $name;
    }

    protected function twoFactorView(string $name): string
    {
        return 'driver.' . $name;
    }

    protected function twoFactorIssuer(): string
    {
        return 'Click Courier UK';
    }
}
