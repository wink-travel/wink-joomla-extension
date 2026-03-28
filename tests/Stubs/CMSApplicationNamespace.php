<?php

/**
 * Stubs for Joomla\CMS\Application namespace.
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\CMS\Application;

if (!interface_exists(CMSApplicationInterface::class)) {
    interface CMSApplicationInterface
    {
        public function isClient(string $name): bool;
        public function getDocument(): mixed;
        public function getBody(): string;
        public function setBody(string $body): void;
    }
}
