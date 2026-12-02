<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Set in the browser (Meta Pixel and the consent banner), so never encrypted.
        '_fbp',
        '_fbc',
        'rms_consent',
        'rms_attr',
    ];
}
