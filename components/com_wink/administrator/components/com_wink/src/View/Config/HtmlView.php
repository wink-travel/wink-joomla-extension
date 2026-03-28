<?php

/**
 * @package     Wink.Component
 * @subpackage  com_wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Wink\Administrator\View\Config;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Registry\Registry;

/**
 * HTML view for the Wink Travel configuration page.
 *
 * @since  1.0.0
 */
class HtmlView extends BaseHtmlView
{
    /**
     * The configuration form instance.
     *
     * @var    Form|null
     * @since  1.0.0
     */
    protected ?Form $form = null;

    /**
     * The current component parameters.
     *
     * @var    Registry|null
     * @since  1.0.0
     */
    protected ?Registry $params = null;

    /**
     * Renders the configuration view.
     *
     * @param   string  $tpl  Optional template override.
     *
     * @return  void
     *
     * @since   1.0.0
     *
     * @throws  \Exception  When the model or form cannot be loaded.
     */
    public function display($tpl = null): void
    {
        /** @var \Joomla\Component\Wink\Administrator\Model\ConfigModel $model */
        $model = $this->getModel();

        $this->form   = $model->getForm();
        $this->params = $model->getParams();

        if ($this->form === false) {
            throw new \RuntimeException(Text::_('COM_WINK_ERROR_FORM_LOAD_FAILED'));
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    /**
     * Builds the administrator toolbar for this view.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function addToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_WINK_CONFIG_TITLE'), 'cog');
        ToolbarHelper::apply('config.apply');
        ToolbarHelper::save('config.save');
        ToolbarHelper::cancel('config.cancel', 'JTOOLBAR_CLOSE');
    }
}
