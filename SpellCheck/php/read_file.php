<?php

declare(strict_types=1);

/**
 * @return list<string>
 */
function extract_words_from_file(string $file_path): array
{
    $text = file_get_contents($file_path);

    if ($text === false) {
        throw new RuntimeException(
            sprintf('Unable to read file: %s', $file_path)
        );
    }

    preg_match_all(
        '/[a-zA-Z]+/',
        strtolower($text),
        $matches
    );

    /** @var list<string> $words */
    $words = $matches[0];

    return $words;
}
