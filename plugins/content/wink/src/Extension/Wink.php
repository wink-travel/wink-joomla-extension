<?php

/**
 * @package     Wink.Plugin
 * @subpackage  Content.Wink
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Plugin\Content\Wink\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;

/**
 * Wink Travel Content Plugin.
 *
 * Replaces shortcode-style tags in article content with the corresponding
 * Wink Travel web component HTML elements.
 *
 * Supported shortcodes
 * --------------------
 *  {wink-content layout="HOTEL" id="abc123"}  → <wink-content-loader layout="HOTEL" id="abc123"></wink-content-loader>
 *  {wink-lookup}                               → <wink-lookup></wink-lookup>
 *  {wink-search}                               → <wink-search-button></wink-search-button>
 *  {wink-account}                              → <wink-account-button></wink-account-button>
 *  {wink-itinerary}                            → <wink-itinerary-button></wink-itinerary-button>
 *  {wink-cart}                                 → <wink-shopping-cart-button></wink-shopping-cart-button>
 *
 * @since  1.0.0
 */
class Wink extends CMSPlugin implements SubscriberInterface
{
    /**
     * Map of simple (no-attribute) shortcodes to their web component element names.
     *
     * @var    array<string, string>
     * @since  1.0.0
     */
    private const SIMPLE_SHORTCODE_MAP = [
        'wink-lookup'    => 'wink-lookup',
        'wink-search'    => 'wink-search-button',
        'wink-account'   => 'wink-account-button',
        'wink-itinerary' => 'wink-itinerary-button',
        'wink-cart'      => 'wink-shopping-cart-button',
    ];

    /**
     * Returns the events this subscriber listens to.
     *
     * @return  array<string, string>
     *
     * @since   1.0.0
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onContentPrepare' => 'onContentPrepare',
        ];
    }

    /**
     * Processes article content and replaces Wink shortcodes with web component HTML.
     *
     * @param   Event  $event  The content prepare event.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function onContentPrepare(Event $event): void
    {
        /** @var string $context */
        [$context, $article] = $event->getArguments();

        // Skip processing when building search indexes or in admin context.
        if ($context === 'com_finder.indexer') {
            return;
        }

        if (!isset($article->text) || $article->text === '') {
            return;
        }

        // When strip_in_view is enabled we remove all Wink shortcodes instead of expanding them.
        if ((int) $this->params->get('strip_in_view', 0) === 1) {
            $article->text = $this->stripAllShortcodes($article->text);
            return;
        }

        $article->text = $this->replaceShortcodes($article->text);
    }

    /**
     * Replaces all recognised Wink shortcodes in the provided text.
     *
     * @param   string  $text  The raw article text.
     *
     * @return  string  The text with shortcodes replaced by web component elements.
     *
     * @since   1.0.0
     */
    public function replaceShortcodes(string $text): string
    {
        $text = $this->replaceContentShortcode($text);
        $text = $this->replaceSimpleShortcodes($text);

        return $text;
    }

    /**
     * Replaces `{wink-content layout="..." id="..."}` shortcodes.
     *
     * Only the `layout` and `id` attributes are forwarded; all other attributes
     * are ignored to prevent arbitrary HTML injection.
     *
     * @param   string  $text  The input text.
     *
     * @return  string
     *
     * @since   1.0.0
     */
    private function replaceContentShortcode(string $text): string
    {
        $pattern = '/\{wink-content\s+([^}]+)\}/i';

        return preg_replace_callback(
            $pattern,
            function (array $matches): string {
                $attrs  = $this->parseAttributes($matches[1]);
                $layout = isset($attrs['layout']) ? $this->sanitiseAttributeValue($attrs['layout']) : '';
                $id     = isset($attrs['id']) ? $this->sanitiseAttributeValue($attrs['id']) : '';

                if ($layout === '' || $id === '') {
                    // Missing required attributes — remove the shortcode silently.
                    return '';
                }

                return sprintf(
                    '<wink-content-loader layout="%s" id="%s"></wink-content-loader>',
                    $layout,
                    $id
                );
            },
            $text
        ) ?? $text;
    }

    /**
     * Replaces simple (no-attribute) Wink shortcodes.
     *
     * @param   string  $text  The input text.
     *
     * @return  string
     *
     * @since   1.0.0
     */
    private function replaceSimpleShortcodes(string $text): string
    {
        foreach (self::SIMPLE_SHORTCODE_MAP as $shortcode => $element) {
            $pattern = '/\{' . preg_quote($shortcode, '/') . '\s*\}/i';
            $replacement = sprintf('<%1$s></%1$s>', $element);
            $text = preg_replace($pattern, $replacement, $text) ?? $text;
        }

        return $text;
    }

    /**
     * Strips all Wink shortcodes from the text without replacing them.
     *
     * @param   string  $text  The input text.
     *
     * @return  string
     *
     * @since   1.0.0
     */
    private function stripAllShortcodes(string $text): string
    {
        // Strip {wink-content ...} tags.
        $text = preg_replace('/\{wink-content\s+[^}]*\}/i', '', $text) ?? $text;

        // Strip all simple shortcodes.
        foreach (array_keys(self::SIMPLE_SHORTCODE_MAP) as $shortcode) {
            $text = preg_replace('/\{' . preg_quote($shortcode, '/') . '\s*\}/i', '', $text) ?? $text;
        }

        return $text;
    }

    /**
     * Parses an HTML-attribute-style string into a key→value array.
     *
     * Supports both quoted and unquoted values, e.g.:
     *   layout="HOTEL" id="abc123"
     *   layout=HOTEL id=abc123
     *
     * @param   string  $attributeString  Raw attribute string from the shortcode.
     *
     * @return  array<string, string>
     *
     * @since   1.0.0
     */
    public function parseAttributes(string $attributeString): array
    {
        $attributes = [];
        $pattern    = '/(\w[\w-]*)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|(\S+)))?/';

        preg_match_all($pattern, $attributeString, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $key   = strtolower($match[1]);
            $value = $match[2] !== '' ? $match[2]
                : ($match[3] !== '' ? $match[3]
                : ($match[4] ?? ''));

            $attributes[$key] = $value;
        }

        return $attributes;
    }

    /**
     * Sanitises a value destined for an HTML attribute.
     *
     * Strips tags, trims whitespace, and encodes HTML special characters.
     *
     * @param   string  $value  The raw attribute value.
     *
     * @return  string  The sanitised value, safe for use inside a double-quoted HTML attribute.
     *
     * @since   1.0.0
     */
    public function sanitiseAttributeValue(string $value): string
    {
        $stripped = strip_tags(trim($value));

        return htmlspecialchars($stripped, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
