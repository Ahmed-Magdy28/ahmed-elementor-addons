"""Pre-push QA test suite for Ahmed Elementor Addons."""

import os
import re
import shutil
import subprocess
import sys
import zipfile

PLUGIN_SLUG = "ahmed-elementor-addons"
MAIN_FILE = "ahmed-elementor-addons.php"
REGISTRY_FILE = os.path.join("includes", "class-widget-registry.php")
PLUGIN_FILE = os.path.join("includes", "class-plugin.php")
ZIP_FILE = f"{PLUGIN_SLUG}.zip"

MAX_LINES = 150
APPROVED_CATEGORIES = {
    "basic",
    "general",
    "pro-elements",
    "theme-elements",
    "theme-elements-single",
    "woocommerce-elements",
}
EXCLUDE_DEV = {".git", ".github", "build.py", "test.py", "README.md", "ROADMAP.md", ".gitignore", "release_notes.md"}
RISKY_PATTERNS = [
    (r"\beval\s*\(", "eval()"),
    (r"\bexec\s*\(", "exec()"),
    (r"\bshell_exec\s*\(", "shell_exec()"),
    (r"\bunserialize\s*\(", "unserialize()"),
    (r"\bextract\s*\(", "extract()"),
]


def find_php_files() -> list[str]:
    result = []
    for root, dirs, files in os.walk("."):
        dirs[:] = [d for d in dirs if d not in {".git", ".github", "node_modules", "__pycache__"}]
        for f in files:
            if f.endswith(".php"):
                result.append(os.path.join(root, f))
    return sorted(result)


def check_php_syntax(files: list[str]) -> bool:
    php_bin = shutil.which("php")
    if not php_bin:
        print("[WARN] PHP CLI not found — skipping `php -l` syntax checks.")
        return True
    ok = True
    for path in files:
        proc = subprocess.run([php_bin, "-l", path], capture_output=True, text=True)
        if proc.returncode != 0:
            print(f"[FAIL] Syntax error in {path}: {proc.stderr or proc.stdout}")
            ok = False
    if ok:
        print(f"[PASS] php -l passed on {len(files)} files.")
    return ok


def check_line_limits(files: list[str]) -> bool:
    counts = []
    failed = False
    for path in files:
        with open(path, "r", encoding="utf-8") as fh:
            n = sum(1 for _ in fh)
        counts.append((n, path))
        if n >= MAX_LINES:
            print(f"[FAIL] Line limit exceeded ({n} >= {MAX_LINES}): {path}")
            failed = True
    counts.sort(reverse=True)
    print("[INFO] Top 5 longest PHP files:")
    for n, p in counts[:5]:
        print(f"       {n:4d}  {p}")
    if not failed:
        print(f"[PASS] All {len(files)} PHP files are under {MAX_LINES} lines.")
    return not failed


def check_security(files: list[str]) -> bool:
    ok = True
    for path in files:
        with open(path, "r", encoding="utf-8") as fh:
            content = fh.read()
        if "ABSPATH" not in content:
            print(f"[FAIL] Missing ABSPATH guard: {path}")
            ok = False
        for pattern, label in RISKY_PATTERNS:
            if re.search(pattern, content):
                print(f"[FAIL] Risky call {label} found in {path}")
                ok = False
    if ok:
        print(f"[PASS] Security static checks passed on {len(files)} files.")
    return ok


def check_registrations() -> bool:
    ok = True
    with open(REGISTRY_FILE, "r", encoding="utf-8") as fh:
        reg = fh.read()
    for fname in re.findall(r"'(class-[a-z0-9\-]+\.php)'", reg):
        in_core = os.path.isfile(os.path.join("widgets", fname))
        in_woo = os.path.isfile(os.path.join("widgets", "woocommerce", fname))
        if not (in_core or in_woo):
            print(f"[FAIL] Registered widget file missing: {fname}")
            ok = False

    with open(PLUGIN_FILE, "r", encoding="utf-8") as fh:
        plugin_src = fh.read()
    for asset in re.findall(r"'(assets/[a-zA-Z0-9_\-/\.]+)'", plugin_src):
        if not os.path.isfile(asset):
            print(f"[FAIL] Registered asset missing: {asset}")
            ok = False

    valid_handles = set(re.findall(r"'(aea-[a-z0-9\-]+)'\s*=>", plugin_src))
    valid_handles.add("aea-woocommerce")
    for root, _, files in os.walk("widgets"):
        for f in files:
            if not f.endswith(".php"):
                continue
            path = os.path.join(root, f)
            with open(path, "r", encoding="utf-8") as fh:
                src = fh.read()
            m_cat = re.search(r"get_categories\(\):\s*array\s*\{\s*return\s*\[\s*'([^']+)'\s*\];", src)
            if not m_cat or m_cat.group(1) not in APPROVED_CATEGORIES:
                print(f"[FAIL] Invalid category in {path}: {m_cat.group(1) if m_cat else 'missing'}")
                ok = False
            for dep in re.findall(r"get_(?:style|script)_depends\(\):\s*array\s*\{\s*return\s*\[\s*'([^']+)'\s*\];", src):
                if dep not in valid_handles:
                    print(f"[FAIL] Invalid asset handle '{dep}' in {path}")
                    ok = False

    if ok:
        print("[PASS] Widget, category, and asset registration integrity passed.")
    return ok


def check_version_and_zip() -> bool:
    ok = True
    with open(MAIN_FILE, "r", encoding="utf-8") as fh:
        main_src = fh.read()
    m_hdr = re.search(r"Version:\s*([0-9]+\.[0-9]+(?:\.[0-9]+)?)", main_src)
    m_cst = re.search(r"define\(\s*'AEA_VERSION',\s*'([0-9]+\.[0-9]+(?:\.[0-9]+)?)'\s*\)", main_src)
    if not m_hdr or not m_cst or m_hdr.group(1) != m_cst.group(1):
        print("[FAIL] Version header does not match AEA_VERSION constant.")
        ok = False
    else:
        print(f"[PASS] Version matches: v{m_hdr.group(1)}")

    proc = subprocess.run([sys.executable, "build.py"], capture_output=True, text=True)
    if proc.returncode != 0 or not os.path.isfile(ZIP_FILE):
        print(f"[FAIL] build.py failed: {proc.stderr or proc.stdout}")
        return False

    with zipfile.ZipFile(ZIP_FILE, "r") as zf:
        for name in zf.namelist():
            norm = name.replace("\\", "/")
            if not norm.startswith(f"{PLUGIN_SLUG}/"):
                print(f"[FAIL] Entry outside top-level {PLUGIN_SLUG}/: {norm}")
                ok = False
            parts = norm.split("/")
            if any(p in EXCLUDE_DEV for p in parts) or norm.endswith(".zip"):
                print(f"[FAIL] Dev file leaked into ZIP: {norm}")
                ok = False
    os.remove(ZIP_FILE)
    if ok:
        print("[PASS] ZIP structure and exclusions verified cleanly.")
    return ok


def main() -> int:
    php_files = find_php_files()
    checks = [
        check_php_syntax(php_files),
        check_line_limits(php_files),
        check_security(php_files),
        check_registrations(),
        check_version_and_zip(),
    ]
    if all(checks):
        print("\nALL CHECKS PASSED.")
        return 0
    print("\nTEST SUITE FAILED.")
    return 1


if __name__ == "__main__":
    sys.exit(main())
