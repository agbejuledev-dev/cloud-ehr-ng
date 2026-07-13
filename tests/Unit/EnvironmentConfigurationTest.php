<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class EnvironmentConfigurationTest extends TestCase
{
    public function test_phase_one_requires_php_83_or_newer(): void
    {
        self::assertTrue(version_compare(PHP_VERSION, '8.3.0', '>='));
    }
}
