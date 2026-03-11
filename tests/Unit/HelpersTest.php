<?php

/**
 * Unit Tests for Helper Functions
 * 
 * Tests the global helper functions defined in core/helpers.php.
 * Only tests pure functions that don't require Application instance.
 */

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    // ---------------------------------------------------------------
    // e() — HTML escaping
    // ---------------------------------------------------------------

    public function testEscapeHtmlBasic(): void
    {
        $this->assertEquals('&lt;script&gt;', e('<script>'));
    }

    public function testEscapeHtmlQuotes(): void
    {
        $this->assertEquals('&quot;hello&quot;', e('"hello"'));
    }

    public function testEscapeHtmlSingleQuotes(): void
    {
        $this->assertEquals('it&#039;s', e("it's"));
    }

    public function testEscapeHtmlAmpersand(): void
    {
        $this->assertEquals('a &amp; b', e('a & b'));
    }

    public function testEscapeHtmlNull(): void
    {
        $this->assertEquals('', e(null));
    }

    public function testEscapeHtmlEmptyString(): void
    {
        $this->assertEquals('', e(''));
    }

    public function testEscapeHtmlPlainText(): void
    {
        $this->assertEquals('hello world', e('hello world'));
    }

    public function testEscapeHtmlComplexXss(): void
    {
        $input = '<img src="x" onerror="alert(\'xss\')">';
        $result = e($input);
        // e() converts < > " ' to HTML entities, making it safe for display
        $this->assertStringNotContainsString('<img', $result);
        $this->assertStringNotContainsString('<', $result);
        $this->assertStringContainsString('&lt;', $result);
        $this->assertStringContainsString('&gt;', $result);
    }

    // ---------------------------------------------------------------
    // calculate_reading_level() — Phil-IRI levels
    // ---------------------------------------------------------------

    public function testReadingLevelIndependentAt97(): void
    {
        $this->assertEquals('independent', calculate_reading_level(97.0));
    }

    public function testReadingLevelIndependentAt100(): void
    {
        $this->assertEquals('independent', calculate_reading_level(100.0));
    }

    public function testReadingLevelIndependentAt99(): void
    {
        $this->assertEquals('independent', calculate_reading_level(99.5));
    }

    public function testReadingLevelInstructionalAt90(): void
    {
        $this->assertEquals('instructional', calculate_reading_level(90.0));
    }

    public function testReadingLevelInstructionalAt96(): void
    {
        $this->assertEquals('instructional', calculate_reading_level(96.0));
    }

    public function testReadingLevelInstructionalAt96Point9(): void
    {
        $this->assertEquals('instructional', calculate_reading_level(96.9));
    }

    public function testReadingLevelFrustrationAt89(): void
    {
        $this->assertEquals('frustration', calculate_reading_level(89.0));
    }

    public function testReadingLevelFrustrationAt89Point9(): void
    {
        $this->assertEquals('frustration', calculate_reading_level(89.9));
    }

    public function testReadingLevelFrustrationAt50(): void
    {
        $this->assertEquals('frustration', calculate_reading_level(50.0));
    }

    public function testReadingLevelFrustrationAtZero(): void
    {
        $this->assertEquals('frustration', calculate_reading_level(0.0));
    }

    // Boundary tests
    public function testReadingLevelBoundary97(): void
    {
        $this->assertEquals('independent', calculate_reading_level(97.0));
        $this->assertEquals('instructional', calculate_reading_level(96.99));
    }

    public function testReadingLevelBoundary90(): void
    {
        $this->assertEquals('instructional', calculate_reading_level(90.0));
        $this->assertEquals('frustration', calculate_reading_level(89.99));
    }

    // ---------------------------------------------------------------
    // calculate_wpm() — Words Per Minute
    // ---------------------------------------------------------------

    public function testCalculateWpmBasic(): void
    {
        // 60 words in 60 seconds = 60 WPM
        $this->assertEquals(60.0, calculate_wpm(60, 60));
    }

    public function testCalculateWpmFastReader(): void
    {
        // 100 words in 30 seconds = 200 WPM
        $this->assertEquals(200.0, calculate_wpm(100, 30));
    }

    public function testCalculateWpmSlowReader(): void
    {
        // 10 words in 60 seconds = 10 WPM
        $this->assertEquals(10.0, calculate_wpm(10, 60));
    }

    public function testCalculateWpmZeroSeconds(): void
    {
        $this->assertEquals(0, calculate_wpm(100, 0));
    }

    public function testCalculateWpmNegativeSeconds(): void
    {
        $this->assertEquals(0, calculate_wpm(100, -5));
    }

    public function testCalculateWpmZeroWords(): void
    {
        $this->assertEquals(0.0, calculate_wpm(0, 60));
    }

    public function testCalculateWpmReturnsFloat(): void
    {
        $result = calculate_wpm(7, 10);
        // 7 words in 10 seconds = 42 WPM
        $this->assertEquals(42.0, $result);
        $this->assertIsFloat($result);
    }

    public function testCalculateWpmRoundsToOneDecimal(): void
    {
        // 1 word in 7 seconds = 8.571... WPM -> 8.6
        $result = calculate_wpm(1, 7);
        $this->assertEquals(8.6, $result);
    }

    // ---------------------------------------------------------------
    // url() — URL generation
    // ---------------------------------------------------------------

    public function testUrlBasicPath(): void
    {
        $this->assertEquals('/dashboard', url('dashboard'));
    }

    public function testUrlWithLeadingSlash(): void
    {
        $this->assertEquals('/dashboard', url('/dashboard'));
    }

    public function testUrlNestedPath(): void
    {
        $this->assertEquals('/learners/create', url('learners/create'));
    }

    public function testUrlEmptyPath(): void
    {
        $this->assertEquals('/', url(''));
    }

    // ---------------------------------------------------------------
    // asset() — Asset URL generation
    // ---------------------------------------------------------------

    public function testAssetBasicPath(): void
    {
        $this->assertEquals('/css/app.css', asset('css/app.css'));
    }

    public function testAssetWithLeadingSlash(): void
    {
        $this->assertEquals('/js/app.js', asset('/js/app.js'));
    }

    public function testAssetNestedPath(): void
    {
        $this->assertEquals('/images/logo.png', asset('images/logo.png'));
    }

    // ---------------------------------------------------------------
    // now() — Current datetime
    // ---------------------------------------------------------------

    public function testNowReturnsCurrentDate(): void
    {
        $result = now();
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $result);
    }

    public function testNowReturnsValidDatetime(): void
    {
        $result = now();
        $parsed = \DateTime::createFromFormat('Y-m-d H:i:s', $result);
        $this->assertInstanceOf(\DateTime::class, $parsed);
    }

    public function testNowIsCloseToCurrentTime(): void
    {
        $before = time();
        $result = now();
        $after = time();

        $resultTimestamp = strtotime($result);
        $this->assertGreaterThanOrEqual($before, $resultTimestamp);
        $this->assertLessThanOrEqual($after, $resultTimestamp);
    }

    // ---------------------------------------------------------------
    // format_date() — Date formatting
    // ---------------------------------------------------------------

    public function testFormatDateDefault(): void
    {
        $result = format_date('2024-06-15');
        $this->assertEquals('Jun 15, 2024', $result);
    }

    public function testFormatDateCustomFormat(): void
    {
        $result = format_date('2024-06-15', 'Y/m/d');
        $this->assertEquals('2024/06/15', $result);
    }

    public function testFormatDateWithTime(): void
    {
        $result = format_date('2024-06-15 14:30:00', 'M d, Y h:i A');
        $this->assertEquals('Jun 15, 2024 02:30 PM', $result);
    }

    public function testFormatDateNull(): void
    {
        $this->assertEquals('', format_date(null));
    }

    public function testFormatDateEmptyString(): void
    {
        $this->assertEquals('', format_date(''));
    }

    public function testFormatDateTimestamp(): void
    {
        $timestamp = mktime(0, 0, 0, 1, 1, 2024);
        $result = format_date($timestamp, 'Y-m-d');
        $this->assertEquals('2024-01-01', $result);
    }

    // ---------------------------------------------------------------
    // method_field() — HTTP method spoofing
    // ---------------------------------------------------------------

    public function testMethodFieldPut(): void
    {
        $result = method_field('put');
        $this->assertEquals('<input type="hidden" name="_method" value="PUT">', $result);
    }

    public function testMethodFieldDelete(): void
    {
        $result = method_field('delete');
        $this->assertEquals('<input type="hidden" name="_method" value="DELETE">', $result);
    }

    public function testMethodFieldPatch(): void
    {
        $result = method_field('patch');
        $this->assertEquals('<input type="hidden" name="_method" value="PATCH">', $result);
    }

    public function testMethodFieldUppercase(): void
    {
        $result = method_field('PUT');
        $this->assertEquals('<input type="hidden" name="_method" value="PUT">', $result);
    }

    // ---------------------------------------------------------------
    // env() — Environment variable getter
    // ---------------------------------------------------------------

    public function testEnvReadsSetVariable(): void
    {
        $_ENV['TEST_HELPERS_VAR'] = 'test_value';
        putenv('TEST_HELPERS_VAR=test_value');

        $result = env('TEST_HELPERS_VAR');
        $this->assertEquals('test_value', $result);

        // Cleanup
        unset($_ENV['TEST_HELPERS_VAR']);
        putenv('TEST_HELPERS_VAR');
    }

    public function testEnvReturnsDefault(): void
    {
        $result = env('NONEXISTENT_VAR_12345', 'default_value');
        $this->assertEquals('default_value', $result);
    }

    public function testEnvConvertsTrueString(): void
    {
        $_ENV['TEST_BOOL_TRUE'] = 'true';
        putenv('TEST_BOOL_TRUE=true');

        $result = env('TEST_BOOL_TRUE');
        $this->assertTrue($result);

        unset($_ENV['TEST_BOOL_TRUE']);
        putenv('TEST_BOOL_TRUE');
    }

    public function testEnvConvertsFalseString(): void
    {
        $_ENV['TEST_BOOL_FALSE'] = 'false';
        putenv('TEST_BOOL_FALSE=false');

        $result = env('TEST_BOOL_FALSE');
        $this->assertFalse($result);

        unset($_ENV['TEST_BOOL_FALSE']);
        putenv('TEST_BOOL_FALSE');
    }

    public function testEnvConvertsNullString(): void
    {
        $_ENV['TEST_NULL'] = 'null';
        putenv('TEST_NULL=null');

        $result = env('TEST_NULL');
        $this->assertNull($result);

        unset($_ENV['TEST_NULL']);
        putenv('TEST_NULL');
    }

    public function testEnvConvertsEmptyString(): void
    {
        $_ENV['TEST_EMPTY'] = 'empty';
        putenv('TEST_EMPTY=empty');

        $result = env('TEST_EMPTY');
        $this->assertEquals('', $result);

        unset($_ENV['TEST_EMPTY']);
        putenv('TEST_EMPTY');
    }

    public function testEnvDefaultNull(): void
    {
        $result = env('TOTALLY_MISSING_VAR');
        $this->assertNull($result);
    }

    public function testEnvParenthesizedTrue(): void
    {
        $_ENV['TEST_PAREN_TRUE'] = '(true)';
        putenv('TEST_PAREN_TRUE=(true)');

        $result = env('TEST_PAREN_TRUE');
        $this->assertTrue($result);

        unset($_ENV['TEST_PAREN_TRUE']);
        putenv('TEST_PAREN_TRUE');
    }

    public function testEnvParenthesizedFalse(): void
    {
        $_ENV['TEST_PAREN_FALSE'] = '(false)';
        putenv('TEST_PAREN_FALSE=(false)');

        $result = env('TEST_PAREN_FALSE');
        $this->assertFalse($result);

        unset($_ENV['TEST_PAREN_FALSE']);
        putenv('TEST_PAREN_FALSE');
    }

    // ---------------------------------------------------------------
    // Edge cases
    // ---------------------------------------------------------------

    public function testEscapeHtmlWithNumbers(): void
    {
        $this->assertEquals('42', e(42));
    }

    public function testCalculateWpmWithFractionalSeconds(): void
    {
        // 5 words in 2.5 seconds = 120 WPM
        $result = calculate_wpm(5, 2.5);
        $this->assertEquals(120.0, $result);
    }

    public function testUrlWithQueryParamsInPath(): void
    {
        $result = url('search?q=test');
        $this->assertEquals('/search?q=test', $result);
    }
}
