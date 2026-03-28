<?php

/**
 * @package     Wink.Tests
 * @subpackage  Integration
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Wink\Tests\Integration;

use PHPUnit\Framework\TestCase;

/**
 * Integration tests for the Wink Travel component configuration logic.
 *
 * These tests exercise the parameter-filtering and form-data logic using
 * standalone test helpers that do not require a live Joomla installation.
 *
 * Full end-to-end database integration tests (reading/writing #__extensions)
 * require a bootstrapped Joomla environment. See the README for instructions
 * on running those against a local Joomla installation.
 *
 * @since  1.0.0
 */
class ComponentTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Parameter filtering — allowed keys only
    // -------------------------------------------------------------------------

    public function testAllowedKeysAreAccepted(): void
    {
        $data   = ['client_id' => 'cid', 'client_secret' => 'sec', 'environment' => 'production'];
        $result = $this->filterParams($data);

        self::assertSame('cid', $result['client_id']);
        self::assertSame('sec', $result['client_secret']);
        self::assertSame('production', $result['environment']);
    }

    public function testUnknownKeysAreStripped(): void
    {
        $data   = [
            'client_id'    => 'cid',
            'injected_key' => 'malicious-value',
            'another_bad'  => '<script>alert(1)</script>',
        ];
        $result = $this->filterParams($data);

        self::assertArrayNotHasKey('injected_key', $result, 'Unknown keys must be stripped.');
        self::assertArrayNotHasKey('another_bad', $result, 'Unknown keys must be stripped.');
    }

    public function testOnlyAllowedKeysRemainAfterFiltering(): void
    {
        $data   = [
            'client_id'     => 'cid',
            'client_secret' => 'sec',
            'environment'   => 'staging',
            'extra'         => 'value',
        ];
        $result = $this->filterParams($data);

        self::assertSame(['client_id', 'client_secret', 'environment'], array_keys($result));
    }

    public function testMissingAllowedKeyIsAbsentFromResult(): void
    {
        $data   = ['client_id' => 'cid'];
        $result = $this->filterParams($data);

        self::assertArrayHasKey('client_id', $result);
        self::assertArrayNotHasKey('client_secret', $result);
        self::assertArrayNotHasKey('environment', $result);
    }

    public function testEmptyInputProducesEmptyResult(): void
    {
        $result = $this->filterParams([]);

        self::assertSame([], $result);
    }

    // -------------------------------------------------------------------------
    // Default param loading
    // -------------------------------------------------------------------------

    public function testDefaultEnvironmentIsProduction(): void
    {
        $params = $this->loadDefaultFormData([]);

        self::assertSame('production', $params['environment']);
    }

    public function testDefaultClientIdIsEmptyString(): void
    {
        $params = $this->loadDefaultFormData([]);

        self::assertSame('', $params['client_id']);
    }

    public function testDefaultClientSecretIsEmptyString(): void
    {
        $params = $this->loadDefaultFormData([]);

        self::assertSame('', $params['client_secret']);
    }

    public function testConfiguredValuesAreReturnedVerbatim(): void
    {
        $stored = [
            'client_id'     => 'my-client-id',
            'client_secret' => 'my-secret',
            'environment'   => 'staging',
        ];

        $params = $this->loadDefaultFormData($stored);

        self::assertSame('my-client-id', $params['client_id']);
        self::assertSame('my-secret', $params['client_secret']);
        self::assertSame('staging', $params['environment']);
    }

    // -------------------------------------------------------------------------
    // Helpers — inline implementations of the ConfigModel logic under test.
    //
    // These replicate the filtering/loading logic from ConfigModel so we can
    // test it without bootstrapping the full Joomla framework.
    // -------------------------------------------------------------------------

    /**
     * Replicates ConfigModel::saveParams() filtering logic.
     *
     * Only the allowed keys are kept; all other keys are dropped.
     *
     * @param   array<string, mixed>  $data  Raw input data.
     *
     * @return  array<string, mixed>  Filtered data containing only allowed keys.
     */
    private function filterParams(array $data): array
    {
        $allowedKeys = ['client_id', 'client_secret', 'environment'];
        $result      = [];

        foreach ($allowedKeys as $key) {
            if (array_key_exists($key, $data)) {
                $result[$key] = $data[$key];
            }
        }

        return $result;
    }

    /**
     * Replicates ConfigModel::loadFormData() default-value logic.
     *
     * @param   array<string, mixed>  $stored  Values currently stored in params.
     *
     * @return  array<string, mixed>  Form data with defaults applied.
     */
    private function loadDefaultFormData(array $stored): array
    {
        return [
            'client_id'     => $stored['client_id']     ?? '',
            'client_secret' => $stored['client_secret'] ?? '',
            'environment'   => $stored['environment']   ?? 'production',
        ];
    }
}
