<?php

/**
 * @package     Wink.Tests
 * @subpackage  Unit
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Wink\Tests\Unit;

use Joomla\Plugin\System\Wink\Extension\Wink;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the Wink Travel system plugin.
 *
 * Tests the CDN URL resolution and app-loader injection logic via
 * reflection, because the full Joomla application context is not
 * available in a unit test.
 *
 * @since  1.0.0
 */
#[CoversClass(Wink::class)]
class SystemPluginTest extends TestCase
{
    // -------------------------------------------------------------------------
    // getSubscribedEvents
    // -------------------------------------------------------------------------

    public function testGetSubscribedEventsContainsExpectedEvents(): void
    {
        $events = Wink::getSubscribedEvents();

        self::assertArrayHasKey('onBeforeCompileHead', $events);
        self::assertArrayHasKey('onAfterRender', $events);
    }

    // -------------------------------------------------------------------------
    // getCdnBase (via reflection)
    // -------------------------------------------------------------------------

    public function testGetCdnBaseReturnsProductionUrlByDefault(): void
    {
        $plugin = $this->createPluginWithParams(['environment' => 'production']);
        $url    = $this->callPrivate($plugin, 'getCdnBase');

        self::assertSame('https://elements.wink.travel', $url);
    }

    public function testGetCdnBaseReturnsStagingUrl(): void
    {
        $plugin = $this->createPluginWithParams(['environment' => 'staging']);
        $url    = $this->callPrivate($plugin, 'getCdnBase');

        self::assertSame('https://staging-elements.wink.travel', $url);
    }

    public function testGetCdnBaseDefaultsToProductionForUnknownEnvironment(): void
    {
        $plugin = $this->createPluginWithParams(['environment' => 'unknown']);
        $url    = $this->callPrivate($plugin, 'getCdnBase');

        self::assertSame('https://elements.wink.travel', $url);
    }

    public function testGetCdnBaseDefaultsToProductionWhenParamMissing(): void
    {
        $plugin = $this->createPluginWithParams([]);
        $url    = $this->callPrivate($plugin, 'getCdnBase');

        self::assertSame('https://elements.wink.travel', $url);
    }

    // -------------------------------------------------------------------------
    // getEnvironment (via reflection)
    // -------------------------------------------------------------------------

    public function testGetEnvironmentReturnsStagingWhenConfigured(): void
    {
        $plugin = $this->createPluginWithParams(['environment' => 'staging']);
        $env    = $this->callPrivate($plugin, 'getEnvironment');

        self::assertSame('staging', $env);
    }

    public function testGetEnvironmentReturnsProductionWhenConfigured(): void
    {
        $plugin = $this->createPluginWithParams(['environment' => 'production']);
        $env    = $this->callPrivate($plugin, 'getEnvironment');

        self::assertSame('production', $env);
    }

    public function testGetEnvironmentFallsBackToProductionForInvalidValue(): void
    {
        $plugin = $this->createPluginWithParams(['environment' => 'dev_local']);
        $env    = $this->callPrivate($plugin, 'getEnvironment');

        self::assertSame('production', $env);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Creates a Wink system plugin instance with a stubbed params object.
     *
     * Instantiates the real class and then injects a lightweight params stub
     * via reflection so no live Joomla registry is required.
     *
     * @param   array<string, mixed>  $paramValues  Values to set on the params stub.
     *
     * @return  Wink
     */
    private function createPluginWithParams(array $paramValues): Wink
    {
        $params = $this->createParamsStub($paramValues);
        $plugin = new Wink(null, []);

        // Overwrite the params property set by the stub CMSPlugin constructor.
        // setAccessible() is a no-op since PHP 8.1 and deprecated in PHP 8.5.
        $reflectionProperty = new \ReflectionProperty($plugin, 'params');
        $reflectionProperty->setValue($plugin, $params);

        return $plugin;
    }

    /**
     * Creates a stub that mimics Joomla\Registry\Registry::get().
     *
     * @param   array<string, mixed>  $values  Default values keyed by param name.
     *
     * @return  object
     */
    private function createParamsStub(array $values): object
    {
        return new class($values) {
            public function __construct(private array $values) {}

            public function get(string $key, mixed $default = null): mixed
            {
                return $this->values[$key] ?? $default;
            }
        };
    }

    /**
     * Calls a private or protected method on the given object via reflection.
     *
     * @param   object  $object  The object to call the method on.
     * @param   string  $method  The method name.
     * @param   mixed   ...$args Optional arguments to pass.
     *
     * @return  mixed
     */
    private function callPrivate(object $object, string $method, mixed ...$args): mixed
    {
        $ref = new \ReflectionMethod($object, $method);
        // setAccessible() is a no-op since PHP 8.1 and deprecated in PHP 8.5.
        return $ref->invoke($object, ...$args);
    }
}
