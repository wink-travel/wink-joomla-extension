<?php

/**
 * @package     Wink.Component
 * @subpackage  com_wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

/** @var \Joomla\Component\Wink\Administrator\View\Config\HtmlView $this */

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');

?>
<form
    action="<?php echo Route::_('index.php?option=com_wink&view=config'); ?>"
    method="post"
    name="adminForm"
    id="adminForm"
    class="form-validate"
>
    <div class="row">
        <div class="col-lg-9">

            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="card-title"><?php echo Text::_('COM_WINK_CONFIG_TITLE'); ?></h2>
                </div>

                <div class="card-body">

                    <p class="text-muted mb-4">
                        <?php echo Text::_('COM_WINK_CONFIG_INTRO'); ?>
                    </p>

                    <?php if ($this->form) : ?>
                        <?php foreach ($this->form->getFieldsets() as $fieldset) : ?>
                            <fieldset class="options-grid-form options-grid-form-full">
                                <?php if (!empty($fieldset->label)) : ?>
                                    <legend class="visually-hidden">
                                        <?php echo Text::_($fieldset->label); ?>
                                    </legend>
                                <?php endif; ?>

                                <?php foreach ($this->form->getFieldset($fieldset->name) as $field) : ?>
                                    <div class="control-group">
                                        <div class="control-label">
                                            <?php echo $field->label; ?>
                                        </div>
                                        <div class="controls">
                                            <?php echo $field->input; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </fieldset>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div><!-- .card-body -->
            </div><!-- .card -->

        </div><!-- .col-lg-9 -->

        <div class="col-lg-3">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title"><?php echo Text::_('COM_WINK_CONFIG_HELP_TITLE'); ?></h3>
                </div>
                <div class="card-body">
                    <p><?php echo Text::_('COM_WINK_CONFIG_HELP_INTRO'); ?></p>
                    <ul>
                        <li>
                            <a href="https://docs.wink.travel" target="_blank" rel="noopener noreferrer">
                                <?php echo Text::_('COM_WINK_CONFIG_HELP_DOCS_LINK'); ?>
                            </a>
                        </li>
                        <li>
                            <a href="https://studio.wink.travel" target="_blank" rel="noopener noreferrer">
                                <?php echo Text::_('COM_WINK_CONFIG_HELP_STUDIO_LINK'); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div><!-- .col-lg-3 -->

    </div><!-- .row -->

    <input type="hidden" name="task" value="" />
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
