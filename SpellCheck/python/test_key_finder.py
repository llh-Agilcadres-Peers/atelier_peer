import unittest
from key_finder import KeyFinder

class TestKeywordFinder(unittest.TestCase):
    key_finder = KeyFinder(["insurance"])

    def test_find_keyword_trivial_case(self):
        self.assertEqual(self.key_finder.spell_checker("insurance"),
                         'insurance')

    def test_find_keyword_with_one_typo(self):
        self.assertEqual(self.key_finder.spell_checker("isurance"),
                         "insurance")

if __name__ == '__main__':
    unittest.main()