<?php

declare(strict_types=1);

require_once __DIR__ . '/KeyFinder.php';


final class TestKeywordFinder
{
    private KeyFinder $key_finder;

    public function __construct()
    {
        $this->key_finder = new KeyFinder(['insurance']);
    }

    public function test_find_keyword_trivial_case(): void
    {
        self::assert_same(
            'insurance',
            $this->key_finder->spell_checker('insurance')
        );
    }

    public function test_find_keyword_with_one_typo(): void
    {
        self::assert_same(
            'insurance',
            $this->key_finder->spell_checker('isurance')
        );
    }

    private static function assert_same(
        mixed $expected,
        mixed $actual
    ): void {
        if ($expected !== $actual) {
            throw new RuntimeException(
                sprintf(
                    "Assertion failed.\nExpected: %s\nActual:   %s\n",
                    var_export($expected, true),
                    var_export($actual, true)
                )
            );
        }
    }
}


$test_suite = new TestKeywordFinder();

$tests = [
    'test_find_keyword_trivial_case',
    'test_find_keyword_with_one_typo',
];

$failures = 0;

foreach ($tests as $test) {
    try {
        $test_suite->{$test}();
        echo sprintf("[PASS] %s\n", $test);
    } catch (Throwable $error) {
        $failures++;

        echo sprintf(
            "[FAIL] %s\n%s\n",
            $test,
            $error->getMessage()
        );
    }
}

echo sprintf(
    "\n%d test(s), %d failure(s).\n",
    count($tests),
    $failures
);

exit($failures === 0 ? 0 : 1);
