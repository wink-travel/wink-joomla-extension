<?php

/**
 * Stubs for Joomla\CMS\Component namespace.
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\CMS\Component;

if (!class_exists(ComponentHelper::class)) {
    class ComponentHelper
    {
        public static function getParams(string $option): \Joomla\Registry\Registry
        {
            return new \Joomla\Registry\Registry();
        }
    }
}
