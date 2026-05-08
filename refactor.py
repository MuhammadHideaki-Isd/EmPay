import os
import re

controllers_dir = r"c:\Users\Lenovo\Herd\empay\app\Http\Controllers"

for root, _, files in os.walk(controllers_dir):
    for file in files:
        if file.endswith(".php"):
            filepath = os.path.join(root, file)
            with open(filepath, "r", encoding="utf-8") as f:
                content = f.read()

            if "view(" not in content:
                continue

            if "use Inertia\\Inertia;" not in content:
                content = re.sub(r"(namespace App\\Http\\Controllers[\\]?[\w]*;\n)", r"\1\nuse Inertia\\Inertia;\n", content)

            def replacer(match):
                view_name = match.group(1)
                args = match.group(2) 
                
                parts = view_name.split('.')
                inertia_component = "/".join([p.capitalize() for p in parts])
                
                if args and "compact(" in args:
                    vars_str = args.replace("compact(", "").replace(")", "").replace("'", "").replace('"', "").replace(" ", "")
                    vars_list = vars_str.split(',')
                    array_pairs = [f"'{v}' => ${v}" for v in vars_list if v]
                    array_str = "[" + ", ".join(array_pairs) + "]"
                    return f"Inertia::render('{inertia_component}', {array_str})"
                elif args:
                    return f"Inertia::render('{inertia_component}', {args})"
                else:
                    return f"Inertia::render('{inertia_component}')"

            new_content = re.sub(r"view\(\s*['\"]([^'\"]+)['\"]\s*(?:,\s*(compact\([^)]+\)|\[[^\]]+\]|\$[^)]+))?\s*\)", replacer, content)

            with open(filepath, "w", encoding="utf-8") as f:
                f.write(new_content)

print("Controllers refactored.")
