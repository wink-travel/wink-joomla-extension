<?php

/**
 * @package     Wink.Component
 * @subpackage  com_wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Factory;

/** @var \Joomla\CMS\Application\AdministratorApplication $app */
$app = Factory::getApplication();

// Dispatch the component through the MVC layer.
$app->bootComponent('com_wink')
    ->getDispatcher($app)
    ->dispatch();
