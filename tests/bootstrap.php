<?php

/**
 * @package     Wink.Tests
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 *
 * PHPUnit bootstrap: loads the Composer autoloader and then the Joomla
 * framework stubs so that plugin/component classes can be instantiated
 * without a full Joomla installation.
 *
 * Stub files are loaded in dependency order (base types first).
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Joomla framework stubs — loaded in dependency order.
require_once __DIR__ . '/Stubs/EventNamespace.php';
require_once __DIR__ . '/Stubs/RegistryNamespace.php';
require_once __DIR__ . '/Stubs/CMSApplicationNamespace.php';
require_once __DIR__ . '/Stubs/CMSPluginNamespace.php';
require_once __DIR__ . '/Stubs/MVCModelNamespace.php';
require_once __DIR__ . '/Stubs/ComponentHelperNamespace.php';

// Define the Joomla security constant so plugin files don't die().
if (!defined('_JEXEC')) {
    define('_JEXEC', 1);
}
