<?php

/**
 * Stubs for Joomla\CMS\Plugin namespace.
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\CMS\Plugin;

if (!class_exists(CMSPlugin::class)) {
    abstract class CMSPlugin
    {
        /** @var \Joomla\Registry\Registry */
        protected $params;

        /** @var mixed */
        protected $app;

        public function __construct($dispatcher = null, array $config = [])
        {
            $this->params = new \Joomla\Registry\Registry();
        }
    }
}
