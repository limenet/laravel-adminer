<?php

namespace Limenet\LaravelAdminer\Tests;

/**
 * Adminer plugin which replaces the name shown in the title.
 */
class NamePlugin
{
    public function __construct(private readonly string $name) {}

    public function name(): string
    {
        return $this->name;
    }
}
