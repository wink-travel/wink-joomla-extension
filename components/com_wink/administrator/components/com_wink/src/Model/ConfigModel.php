<?php

/**
 * @package     Wink.Component
 * @subpackage  com_wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Wink\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\Registry\Registry;

/**
 * Model for the Wink Travel configuration page.
 *
 * Reads and writes component parameters stored in #__extensions.params.
 *
 * @since  1.0.0
 */
class ConfigModel extends AdminModel
{
    /**
     * Returns the component parameters as a Registry instance.
     *
     * @return  Registry
     *
     * @since   1.0.0
     */
    public function getParams(): Registry
    {
        return ComponentHelper::getParams('com_wink');
    }

    /**
     * Saves the provided form data as component parameters.
     *
     * Only the allowed keys are persisted to prevent mass-assignment vulnerabilities.
     *
     * @param   array<string, mixed>  $data  The form data to save.
     *
     * @return  bool  True on success, false on failure.
     *
     * @since   1.0.0
     */
    public function saveParams(array $data): bool
    {
        $allowedKeys = ['client_id', 'client_secret', 'environment'];
        $params      = $this->getParams();

        foreach ($allowedKeys as $key) {
            if (array_key_exists($key, $data)) {
                $params->set($key, $data[$key]);
            }
        }

        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->update($db->quoteName('#__extensions'))
            ->set($db->quoteName('params') . ' = ' . $db->quote($params->toString()))
            ->where($db->quoteName('element') . ' = ' . $db->quote('com_wink'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'));

        $db->setQuery($query);

        try {
            $db->execute();
        } catch (\RuntimeException $e) {
            $this->setError($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * Returns the form definition for the configuration view.
     *
     * @param   array<string, mixed>  $data    Form data to pre-populate.
     * @param   bool                  $loadData  Whether to auto-load existing data.
     *
     * @return  Form|bool
     *
     * @since   1.0.0
     */
    public function getForm($data = [], $loadData = true): Form|bool
    {
        $form = $this->loadForm(
            'com_wink.config',
            'config',
            ['control' => 'jform', 'load_data' => $loadData]
        );

        return $form ?: false;
    }

    /**
     * Loads the data used to pre-populate the form from component params.
     *
     * @return  array<string, mixed>
     *
     * @since   1.0.0
     */
    protected function loadFormData(): array
    {
        $params = $this->getParams();

        return [
            'client_id'     => $params->get('client_id', ''),
            'client_secret' => $params->get('client_secret', ''),
            'environment'   => $params->get('environment', 'production'),
        ];
    }

    /**
     * Returns a stub item — required by AdminModel but not used here.
     *
     * @param   int|null  $pk  Primary key (unused).
     *
     * @return  \stdClass
     *
     * @since   1.0.0
     */
    public function getItem($pk = null): \stdClass
    {
        return (object) $this->loadFormData();
    }

    /**
     * Returns a stub table — required by AdminModel contract but not used.
     *
     * @param   string  $name    Table name (unused).
     * @param   string  $prefix  Prefix (unused).
     * @param   array   $config  Configuration (unused).
     *
     * @return  \Joomla\CMS\Table\Table
     *
     * @since   1.0.0
     */
    public function getTable($name = '', $prefix = '', $config = []): \Joomla\CMS\Table\Table
    {
        // This model does not use a database table directly.
        throw new \BadMethodCallException('ConfigModel does not use a direct table.');
    }
}
