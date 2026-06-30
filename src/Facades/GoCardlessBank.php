<?php

namespace Foutraz\GoCardlessBank\Facades;

use Illuminate\Support\Facades\Facade;

class GoCardlessBank extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'gocardless-bank';
    }
}
