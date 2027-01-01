<?php

namespace Limenet\LaravelAdminer\Http\Controllers;

use Limenet\LaravelAdminer\Credentials;

class AdminerController
{
    private const string VERSION = '5.0.4';

    public function __invoke(): void
    {
        if (config('adminer.autologin') && ! isset($_GET['db'])) {
            $_POST['auth'] = Credentials::forDefaultConnection();
        }

        $resources = __DIR__.'/../../../resources';

        include_once $resources.'/plugin-loader.php';
        include_once $resources.'/adminer-'.self::VERSION.'-en.php';
    }
}
