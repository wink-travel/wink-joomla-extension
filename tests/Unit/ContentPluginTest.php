<?php

/**
 * @package     Wink.Tests
 * @subpackage  Unit
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Wink\Tests\Unit;

use Joomla\Plugin\Content\Wink\Extension\Wink;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the Wink Travel content plugin.
 *
 * @since  1.0.0
 */
#[CoversClass(Wink::class)]
class ContentPluginTest extends TestCase
{
    /**
     * The plugin instance under test.
     *
     * @var  Wink
     */
    private Wink $plugin;

    /**
     * {@inheritdoc}
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Instantiate the plugin without the Joomla DI container by using
        // a minimal stub for dispatcher and params.
        $this->plugin = $this->createPluginInstance();
    }

    // -------------------------------------------------------------------------
    // replaceShortcodes — wink-content
    // -------------------------------------------------------------------------

    public function testReplaceContentShortcodeWithLayoutAndId(): void
    {
        $input    = '{wink-content layout="HOTEL" id="abc123"}';
        $expected = '<wink-content-loader layout="HOTEL" id="abc123"></wink-content-loader>';

        self::assertSame($expected, $this->plugin->replaceShortcodes($input));
    }

    public function testReplaceContentShortcodeIsCaseInsensitive(): void
    {
        $input    = '{WINK-CONTENT layout="HOTEL" id="abc123"}';
        $expected = '<wink-content-loader layout="HOTEL" id="abc123"></wink-content-loader>';

        self::assertSame($expected, $this->plugin->replaceShortcodes($input));
    }

    public function testReplaceContentShortcodeWithSingleQuotedAttributes(): void
    {
        $input    = "{wink-content layout='VILLA' id='xyz789'}";
        $expected = '<wink-content-loader layout="VILLA" id="xyz789"></wink-content-loader>';

        self::assertSame($expected, $this->plugin->replaceShortcodes($input));
    }

    public function testReplaceContentShortcodeMissingIdIsStripped(): void
    {
        $input  = '{wink-content layout="HOTEL"}';
        $result = $this->plugin->replaceShortcodes($input);

        self::assertSame('', $result);
    }

    public function testReplaceContentShortcodeMissingLayoutIsStripped(): void
    {
        $input  = '{wink-content id="abc123"}';
        $result = $this->plugin->replaceShortcodes($input);

        self::assertSame('', $result);
    }

    public function testReplaceContentShortcodeXssInLayoutIsSanitised(): void
    {
        $input  = '{wink-content layout="<script>alert(1)</script>" id="abc"}';
        $result = $this->plugin->replaceShortcodes($input);

        self::assertStringNotContainsString('<script>', $result);
    }

    public function testReplaceContentShortcodeXssInIdIsSanitised(): void
    {
        // The injected payload uses single-quotes to try to break out of the
        // double-quoted HTML attribute and add an event handler.
        // htmlspecialchars() must encode the single-quote to &#039; so that
        // the injection string can never close the attribute and inject JS.
        $input  = '{wink-content layout="HOTEL" id="\' onmouseover=\'alert(1)"}';
        $result = $this->plugin->replaceShortcodes($input);

        // The raw single-quote character must not appear inside the id attribute.
        self::assertStringNotContainsString("id=\"' onmouseover", $result);
        // Verify the XSS payload is encoded (&#039; not bare ').
        self::assertStringContainsString('&#039;', $result);
    }

    // -------------------------------------------------------------------------
    // replaceShortcodes — simple shortcodes
    // -------------------------------------------------------------------------

    /**
     * @return array<string, array{string, string}>
     */
    public static function simpleShortcodeProvider(): array
    {
        return [
            'wink-lookup'    => ['{wink-lookup}',    '<wink-lookup></wink-lookup>'],
            'wink-search'    => ['{wink-search}',    '<wink-search-button></wink-search-button>'],
            'wink-account'   => ['{wink-account}',   '<wink-account-button></wink-account-button>'],
            'wink-itinerary' => ['{wink-itinerary}', '<wink-itinerary-button></wink-itinerary-button>'],
            'wink-cart'      => ['{wink-cart}',      '<wink-shopping-cart-button></wink-shopping-cart-button>'],
        ];
    }

    #[DataProvider('simpleShortcodeProvider')]
    public function testSimpleShortcodesAreExpanded(string $input, string $expected): void
    {
        self::assertSame($expected, $this->plugin->replaceShortcodes($input));
    }

    public function testSimpleShortcodeWithExtraWhitespaceIsExpanded(): void
    {
        $input    = '{wink-search  }';
        $expected = '<wink-search-button></wink-search-button>';

        self::assertSame($expected, $this->plugin->replaceShortcodes($input));
    }

    public function testMultipleShortcodesInOneString(): void
    {
        $input = 'Before {wink-search} middle {wink-cart} after.';

        $result = $this->plugin->replaceShortcodes($input);

        self::assertStringContainsString('<wink-search-button>', $result);
        self::assertStringContainsString('<wink-shopping-cart-button>', $result);
        self::assertStringContainsString('Before', $result);
        self::assertStringContainsString('after.', $result);
    }

    public function testUnknownShortcodeIsLeftUnchanged(): void
    {
        $input = '{wink-unknown}';

        self::assertSame($input, $this->plugin->replaceShortcodes($input));
    }

    public function testEmptyStringReturnsEmptyString(): void
    {
        self::assertSame('', $this->plugin->replaceShortcodes(''));
    }

    public function testTextWithNoShortcodesIsUnchanged(): void
    {
        $input = '<p>Hello world! No Wink shortcodes here.</p>';

        self::assertSame($input, $this->plugin->replaceShortcodes($input));
    }

    // -------------------------------------------------------------------------
    // parseAttributes
    // -------------------------------------------------------------------------

    public function testParseAttributesWithDoubleQuotes(): void
    {
        $result = $this->plugin->parseAttributes('layout="HOTEL" id="abc123"');

        self::assertSame(['layout' => 'HOTEL', 'id' => 'abc123'], $result);
    }

    public function testParseAttributesWithSingleQuotes(): void
    {
        $result = $this->plugin->parseAttributes("layout='HOTEL' id='abc123'");

        self::assertSame(['layout' => 'HOTEL', 'id' => 'abc123'], $result);
    }

    public function testParseAttributesWithUnquotedValues(): void
    {
        $result = $this->plugin->parseAttributes('layout=HOTEL id=abc123');

        self::assertSame(['layout' => 'HOTEL', 'id' => 'abc123'], $result);
    }

    public function testParseAttributesNormalisesKeyToLowercase(): void
    {
        $result = $this->plugin->parseAttributes('LAYOUT="HOTEL"');

        self::assertArrayHasKey('layout', $result);
    }

    public function testParseAttributesWithEmptyString(): void
    {
        $result = $this->plugin->parseAttributes('');

        self::assertSame([], $result);
    }

    // -------------------------------------------------------------------------
    // sanitiseAttributeValue
    // -------------------------------------------------------------------------

    public function testSanitiseAttributeValueStripsHtmlTags(): void
    {
        $result = $this->plugin->sanitiseAttributeValue('<b>HOTEL</b>');

        self::assertSame('HOTEL', $result);
    }

    public function testSanitiseAttributeValueEncodesDoubleQuotes(): void
    {
        $result = $this->plugin->sanitiseAttributeValue('"value"');

        self::assertStringNotContainsString('"', $result);
    }

    public function testSanitiseAttributeValueTrimsWhitespace(): void
    {
        $result = $this->plugin->sanitiseAttributeValue('  HOTEL  ');

        self::assertSame('HOTEL', $result);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Creates a testable Wink content plugin instance.
     *
     * The stub CMSPlugin constructor accepts a null dispatcher and an empty
     * config array, so we instantiate the real class directly.
     *
     * @return  Wink
     */
    private function createPluginInstance(): Wink
    {
        return new Wink(null, []);
    }
}
