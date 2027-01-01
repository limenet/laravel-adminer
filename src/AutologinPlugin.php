<?php

namespace Limenet\LaravelAdminer;

/**
 * Logs in to the default database connection of Laravel
 */
class AutologinPlugin
{
    public function __construct()
    {
        $_POST['auth'] = Credentials::forDefaultConnection();
    }

    /**
     * The login data comes from the config and not from a form, so there is no CSRF token to verify.
     */
    public function verifyLoginToken(): bool
    {
        return false;
    }
}
