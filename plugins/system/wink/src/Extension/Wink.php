<?php

/**
 * @package     Wink.Plugin
 * @subpackage  System.Wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Plugin\System\Wink\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\DispatcherInterface;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;

/**
 * Wink Travel System Plugin.
 *
 * Loads the Wink Travel CDN scripts and styles into the page head/footer
 * and optionally injects the <wink-app-loader> web component.
 *
 * @since  1.0.0
 */
class Wink extends CMSPlugin implements SubscriberInterface
{
    /**
     * CDN base URLs keyed by environment name.
     *
     * @var    array<string, string>
     * @since  1.0.0
     */
    private const CDN_URLS = [
        'production' => 'https://elements.wink.travel',
        'staging'    => 'https://staging-elements.wink.travel',
    ];

    /**
     * The application instance.
     *
     * @var    CMSApplicationInterface
     * @since  1.0.0
     */
    protected $app;

    /**
     * Returns an array of events this subscriber wants to listen to.
     *
     * @return  array<string, string>
     *
     * @since   1.0.0
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeCompileHead' => 'onBeforeCompileHead',
            'onAfterRender'       => 'onAfterRender',
        ];
    }

    /**
     * Injects CDN <link> and <script> tags into the document head.
     *
     * Triggered by the onBeforeCompileHead event.
     *
     * @param   Event  $event  The event object.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function onBeforeCompileHead(Event $event): void
    {
        // Only act on the front-end site, not the administrator.
        if ($this->app->isClient('administrator')) {
            return;
        }

        $document = $this->app->getDocument();

        // Only inject into HTML documents.
        if ($document->getType() !== 'html') {
            return;
        }

        $cdnBase = $this->getCdnBase();

        // Inject the Wink Travel stylesheet when configured.
        if ((int) $this->params->get('load_css', 1) === 1) {
            $document->addStyleSheet(
                $cdnBase . '/wink-elements.css',
                ['version' => 'auto', 'relative' => false],
                ['type' => 'text/css', 'rel' => 'stylesheet']
            );
        }

        // Inject the Wink Travel ES module script (deferred, non-blocking).
        $document->addScript(
            $cdnBase . '/wink-elements.esm.js',
            ['version' => 'auto', 'relative' => false],
            ['type' => 'module']
        );

        // Inject legacy browser fallback script.
        $document->addScript(
            $cdnBase . '/wink-elements.js',
            ['version' => 'auto', 'relative' => false],
            ['nomodule' => true, 'defer' => true]
        );
    }

    /**
     * Optionally injects <wink-app-loader> into the rendered HTML body.
     *
     * Triggered by the onAfterRender event.
     *
     * @param   Event  $event  The event object.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function onAfterRender(Event $event): void
    {
        if ($this->app->isClient('administrator')) {
            return;
        }

        if ((int) $this->params->get('inject_app_loader', 1) !== 1) {
            return;
        }

        $clientId = trim((string) $this->params->get('client_id', ''));

        if ($clientId === '') {
            return;
        }

        $environment = $this->getEnvironment();
        $cdnBase     = $this->getCdnBase();

        // Build the <wink-app-loader> element with required attributes.
        $appLoader = sprintf(
            '<wink-app-loader client-id="%s" environment="%s" base-url="%s"></wink-app-loader>',
            htmlspecialchars($clientId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            htmlspecialchars($environment, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            htmlspecialchars($cdnBase, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        );

        // Append just before </body>.
        $body = $this->app->getBody();
        $body = str_ireplace('</body>', $appLoader . "\n</body>", $body);
        $this->app->setBody($body);
    }

    /**
     * Returns the resolved CDN base URL for the configured environment.
     *
     * @return  string
     *
     * @since   1.0.0
     */
    private function getCdnBase(): string
    {
        $env = $this->getEnvironment();

        return self::CDN_URLS[$env] ?? self::CDN_URLS['production'];
    }

    /**
     * Returns the sanitised environment identifier ('production' or 'staging').
     *
     * @return  string
     *
     * @since   1.0.0
     */
    private function getEnvironment(): string
    {
        $env = (string) $this->params->get('environment', 'production');

        return isset(self::CDN_URLS[$env]) ? $env : 'production';
    }
}
