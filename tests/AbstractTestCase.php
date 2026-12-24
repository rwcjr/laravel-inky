<?php

namespace Petecoop\Tests\LaravelInky;

use Petecoop\LaravelInky\InkyServiceProvider;
use GrahamCampbell\TestBench\AbstractPackageTestCase;

abstract class AbstractTestCase extends AbstractPackageTestCase
{
    protected static function getServiceProviderClass(): string
    {
        return InkyServiceProvider::class;
    }
}