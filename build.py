import os
import re
import zipfile

PLUGIN_SLUG = "ahmed-elementor-addons"
MAIN_FILE = "ahmed-elementor-addons.php"
OUTPUT_ZIP = f"{PLUGIN_SLUG}.zip"

EXCLUDE_DIRS = {".git", ".github", "__pycache__", "node_modules"}
EXCLUDE_FILES = {"build.py", "test.py", ".gitignore", "README.md", "ROADMAP.md", "release_notes.md", OUTPUT_ZIP}


def get_version() -> str:
    with open(MAIN_FILE, "r", encoding="utf-8") as f:
        content = f.read()
    match = re.search(r"Version:\s*([0-9]+\.[0-9]+(?:\.[0-9]+)?)", content)
    return match.group(1) if match else "1.0.0"


def build_zip() -> None:
    with zipfile.ZipFile(OUTPUT_ZIP, "w", zipfile.ZIP_DEFLATED) as zf:
        for root, dirs, files in os.walk("."):
            dirs[:] = [d for d in dirs if d not in EXCLUDE_DIRS]
            for file in files:
                if file in EXCLUDE_FILES or file.endswith(".zip"):
                    continue
                file_path = os.path.join(root, file)
                rel_path = os.path.relpath(file_path, ".")
                arcname = os.path.join(PLUGIN_SLUG, rel_path)
                zf.write(file_path, arcname)
    print(f"Built {OUTPUT_ZIP} (v{get_version()}) successfully.")


if __name__ == "__main__":
    build_zip()