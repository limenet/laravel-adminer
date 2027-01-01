<?php

namespace Limenet\LaravelAdminer;

/**
 * Logs in to the default database connection of Laravel
 */
class AutologinPlugin
{
    /** @var array<string, string> */
    private readonly array $credentials;

    private readonly bool $submitsLogin;

    public function __construct()
    {
        $this->credentials = Credentials::forDefaultConnection();
        $this->submitsLogin = ! isset($_GET['db']);

        if ($this->submitsLogin) {
            $_POST['auth'] = $this->credentials;
        }
    }

    /**
     * Submitted login data comes from the config and not from a form, so there is no CSRF token to verify.
     */
    public function verifyLoginToken(): ?bool
    {
        return $this->submitsLogin ? false : null;
    }

    /**
     * Adminer refuses servers which accept any password. Allow that for the configured connection only,
     * because the middleware protects it. Null leaves the decision to Adminer.
     */
    public function login(string $username, string $password): ?bool
    {
        $isConfigured = $password !== ''
            && $password === $this->credentials['password']
            && $username === $this->credentials['username']
            && constant('Adminer\DRIVER') === $this->credentials['driver']
            && constant('Adminer\SERVER') === $this->credentials['server'];

        return $isConfigured ? true : null;
    }
}
