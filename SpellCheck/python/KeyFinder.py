class KeyFinder:
	dictionary = []
	alphabet = "abcdefghijklmnopqrstuvwxyz"

	def __init__(self, dictionary):
		self.dictionary = dictionary

	def spell_checker(self, word: str) -> str | None:
		candidates = [word]
		keyword_found = None
		for i, _ in enumerate(word):
			for letter in self.alphabet:
				candidates.append(word[:i] + letter + word[i:])

			for candidate in candidates:
				for keyword in self.dictionary:
					if keyword == candidate:
						keyword_found = candidate

		return keyword_found