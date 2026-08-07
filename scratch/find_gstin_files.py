import os

root_dir = r"d:\xampp_8_2_12\htdocs\abhi\mdidm-infoways-work\1taxcares\1taxcares"
search_str = "24FNHPM5444R1Z9"

results = []
for root, dirs, files in os.walk(root_dir):
    # Skip vendor, node_modules, .git, writable/cache
    if any(p in root for p in ["vendor", "node_modules", ".git", "writable\\cache", "writable\\logs"]):
        continue
    for file in files:
        if file.endswith((".json", ".xml", ".txt", ".xlsx", ".xls", ".csv")):
            filepath = os.path.join(root, file)
            try:
                with open(filepath, "r", encoding="utf-8", errors="ignore") as f:
                    content = f.read()
                    if search_str in content:
                        results.append(filepath)
            except Exception:
                pass

print("SEARCH RESULTS:")
for r in results:
    print(r)
