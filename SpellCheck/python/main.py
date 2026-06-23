from key_finder import KeyFinder
from read_file import extract_words_from_file


simple_text_dictionary = [
    "a", "and", "are", "beautiful", "birds", "chirping", "day", "in",
    "is", "neighborhood", "shining", "sun", "the", "today"
]

complex_text_dictionary = [
    "a", "anemia", "and", "analyzed", "are", "assess", "blood",
    "conditions",
    "diagnose", "health", "healthcare", "helping", "iron", "levels",
    "monitor",
    "overall", "providers", "routinely", "such", "tests", "to"
]


key_finder = KeyFinder(simple_text_dictionary)

paragraph_to_correct = extract_words_from_file("data/text.txt")


print("### Simple text before correction ###")
print(" ")
print(" ".join(paragraph_to_correct))
print(" ")


corrected_paragraph = []

for word in paragraph_to_correct:
    key_word_found = key_finder.spell_checker(word)
    corrected_paragraph.append(
        key_word_found if key_word_found else word
    )


print("### Simple text after correction ###")
print(" ")
print(" ".join(corrected_paragraph))
