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

use Joomla\CMS\MVC\Controller\BaseController;

/**
 * Default display controller for the Wink Travel component.
 *
 * Handles the initial routing to the Config view.
 *
 * @since  1.0.0
 */
class DisplayController extends BaseController
{
    /**
     * The default view to display when no view is specified.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $default_view = 'config';

    /**
     * Displays a given view.
     *
     * Overrides BaseController::display() to enforce administrator access.
     *
     * @param   bool   $cacheable   Whether the view can be cached.
     * @param   array  $urlparams   Parameters to include in the URL for caching.
     *
     * @return  static
     *
     * @since   1.0.0
     */
    public function display($cacheable = false, $urlparams = []): static
    {
        $this->input->set('view', $this->input->get('view', $this->default_view, 'string'));

        return parent::display($cacheable, $urlparams);
    }
}
