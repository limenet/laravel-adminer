<?php

namespace Limenet\LaravelAdminer\Http\Controllers;

class AdminerController
{
    public function __invoke(): void
    {
        $resources = __DIR__.'/../../../resources';

        include_once $resources.'/plugin-loader.php';
        include_once $resources.'/adminer.php';
    }
}
