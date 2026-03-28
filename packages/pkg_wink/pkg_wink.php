<?php

/**
 * @package     Wink.Package
 * @subpackage  pkg_wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerScript;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;

/**
 * Package installation script for Wink Travel.
 *
 * @since  1.0.0
 */
class Pkg_WinkInstallerScript extends InstallerScript
{
    /**
     * Minimum PHP version required.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $minimumPhp = '8.1';

    /**
     * Minimum Joomla version required.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $minimumJoomla = '4.0';

    /**
     * Called after any installation action.
     *
     * @param   string            $type    The action being performed (install, update, uninstall, discover_install).
     * @param   InstallerAdapter  $parent  The installer object.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function postflight(string $type, $parent): void
    {
        if ($type === 'install' || $type === 'update') {
            $this->enableExtensions();
        }
    }

    /**
     * Enable all Wink plugins after installation.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function enableExtensions(): void
    {
        $db = Factory::getDbo();

        $pluginsToEnable = [
            ['type' => 'plugin', 'element' => 'wink', 'folder' => 'system'],
            ['type' => 'plugin', 'element' => 'wink', 'folder' => 'content'],
        ];

        foreach ($pluginsToEnable as $extension) {
            $query = $db->getQuery(true)
                ->update($db->quoteName('#__extensions'))
                ->set($db->quoteName('enabled') . ' = 1')
                ->where($db->quoteName('type') . ' = ' . $db->quote($extension['type']))
                ->where($db->quoteName('element') . ' = ' . $db->quote($extension['element']))
                ->where($db->quoteName('folder') . ' = ' . $db->quote($extension['folder']));

            $db->setQuery($query);

            try {
                $db->execute();
            } catch (\RuntimeException $e) {
                Log::add(
                    Text::sprintf('PKG_WINK_ENABLE_PLUGIN_ERROR', $extension['element'], $e->getMessage()),
                    Log::WARNING,
                    'pkg_wink'
                );
            }
        }
    }
}
