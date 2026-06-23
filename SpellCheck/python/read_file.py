import re


def extract_words_from_file(file_path: str) -> list[str]:
    with open(file_path, "r", encoding="utf-8") as file:
        text = file.read()

    return re.findall(r"[a-zA-Z]+", text.lower())