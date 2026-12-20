<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesTwoFactor;
use App\Http\Controllers\Controller;

class TwoFactorController extends Controller
{
    use ManagesTwoFactor;

    protected function twoFactorRoute(string $name): string
    {
        return 'admin.two-factor.' . $name;
    }

    protected function twoFactorView(string $name): string
    {
        return 'admin.' . $name;
    }

    protected function twoFactorIssuer(): string
    {
        return 'Click Courier UK Admin';
    }
}
