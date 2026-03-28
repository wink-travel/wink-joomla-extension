<?php

/**
 * Stubs for Joomla\Registry namespace.
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Registry;

if (!class_exists(Registry::class)) {
    class Registry
    {
        private array $data = [];

        public function get(string $key, mixed $default = null): mixed
        {
            return $this->data[$key] ?? $default;
        }

        public function set(string $key, mixed $value): void
        {
            $this->data[$key] = $value;
        }

        public function toString(): string
        {
            return json_encode($this->data) ?: '{}';
        }
    }
}
