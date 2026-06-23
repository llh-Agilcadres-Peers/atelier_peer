<?php

declare(strict_types=1);

final class KeyFinder
{
    /** @var list<string> */
    public array $dictionary = [];

    public string $alphabet = 'abcdefghijklmnopqrstuvwxyz';

    /**
     * @param list<string> $dictionary
     */
    public function __construct(array $dictionary)
    {
        $this->dictionary = $dictionary;
    }

    public function spell_checker(string $word): ?string
    {
        $candidates = [$word];
        $keyword_found = null;

        for ($i = 0, $length = strlen($word); $i < $length; $i++) {
            foreach (str_split($this->alphabet) as $letter) {
                $candidates[] =
                    substr($word, 0, $i)
                    . $letter
                    . substr($word, $i);
            }

            foreach ($candidates as $candidate) {
                foreach ($this->dictionary as $keyword) {
                    if ($keyword === $candidate) {
                        $keyword_found = $candidate;
                    }
                }
            }
        }

        return $keyword_found;
    }
}
