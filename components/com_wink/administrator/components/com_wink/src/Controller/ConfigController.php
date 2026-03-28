<?php

/**
 * @package     Wink.Component
 * @subpackage  com_wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Wink\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

/**
 * Controller for the Wink Travel configuration form.
 *
 * Handles save, apply, and cancel actions.
 *
 * @since  1.0.0
 */
class ConfigController extends BaseController
{
    /**
     * Saves the configuration and redirects back to the config view.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function save(): void
    {
        $this->checkToken();
        $this->doSave(Route::_('index.php?option=com_wink', false));
    }

    /**
     * Saves the configuration and stays on the config view (apply).
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function apply(): void
    {
        $this->checkToken();
        $this->doSave(Route::_('index.php?option=com_wink&view=config', false));
    }

    /**
     * Cancels the edit and redirects to the Joomla home dashboard.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function cancel(): void
    {
        $this->setRedirect(Route::_('index.php', false));
    }

    /**
     * Performs the actual save operation and sets a redirect with a message.
     *
     * @param   string  $redirectUrl  The URL to redirect to after saving.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function doSave(string $redirectUrl): void
    {
        $data = $this->input->post->get('jform', [], 'array');

        /** @var \Joomla\Component\Wink\Administrator\Model\ConfigModel $model */
        $model = $this->getModel('Config');

        if (!$model->saveParams($data)) {
            $this->setMessage(
                Text::sprintf('COM_WINK_CONFIG_SAVE_ERROR', $model->getError()),
                'error'
            );
            $this->setRedirect(Route::_('index.php?option=com_wink&view=config', false));

            return;
        }

        $this->setMessage(Text::_('COM_WINK_CONFIG_SAVED'));
        $this->setRedirect($redirectUrl);
    }
}
