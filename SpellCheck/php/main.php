<?php

declare(strict_types=1);

require_once __DIR__ . '/KeyFinder.php';
require_once __DIR__ . '/read_file.php';


$simple_text_dictionary = [
    'a', 'and', 'are', 'beautiful', 'birds', 'chirping', 'day', 'in',
    'is', 'neighborhood', 'shining', 'sun', 'the', 'today',
];

$complex_text_dictionary = [
    'a', 'anemia', 'and', 'analyzed', 'are', 'assess', 'blood',
    'conditions',
    'diagnose', 'health', 'healthcare', 'helping', 'iron', 'levels',
    'monitor',
    'overall', 'providers', 'routinely', 'such', 'tests', 'to',
];


$key_finder = new KeyFinder($simple_text_dictionary);

$paragraph_to_correct = extract_words_from_file(
    __DIR__ . '/data/text.txt'
);


echo "### Simple text before correction ###\n";
echo " \n";
echo implode(' ', $paragraph_to_correct) . "\n";
echo " \n";


$corrected_paragraph = [];

foreach ($paragraph_to_correct as $word) {
    $key_word_found = $key_finder->spell_checker($word);

    $corrected_paragraph[] =
        $key_word_found ? $key_word_found : $word;
}


echo "### Simple text after correction ###\n";
echo " \n";
echo implode(' ', $corrected_paragraph) . "\n";
