<?php
namespace App\Facades;

use App\Services\TaxCalculator;
use Illuminate\Support\Facades\Facade;


class TaxCalculateFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return TaxCalculator::class;
    }
}