<?php

use Limenet\LaravelAdminer\AutologinPlugin;

/**
 * Called by Adminer to get its customized instance.
 */
function adminer_object(): Adminer\Plugins
{
    foreach (glob(resource_path('adminer/plugins/*.php')) as $filename) {
        include_once $filename;
    }

    $plugins = [];

    foreach (config('adminer.plugins', []) as $class => $args) {
        $plugins[] = is_int($class)
            ? new $args
            : new $class(...(is_array($args) ? $args : [$args]));
    }

    if (config('adminer.autologin') && ! isset($_GET['db'])) {
        $plugins[] = new AutologinPlugin;
    }

    return new Adminer\Plugins($plugins);
}
