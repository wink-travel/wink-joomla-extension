<?php

/**
 * Stubs for Joomla\CMS\MVC\Model namespace.
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\CMS\MVC\Model;

if (!class_exists(AdminModel::class)) {
    abstract class AdminModel
    {
        protected mixed $db = null;
        private string $error = '';

        public function getError(): string
        {
            return $this->error;
        }

        protected function setError(string $message): void
        {
            $this->error = $message;
        }

        protected function getDatabase(): mixed
        {
            return $this->db;
        }

        protected function loadForm(string $name, string $source, array $options = []): mixed
        {
            return null;
        }

        abstract public function getForm($data = [], $loadData = true): mixed;

        abstract public function getItem($pk = null): mixed;

        abstract public function getTable($name = '', $prefix = '', $config = []): mixed;
    }
}
