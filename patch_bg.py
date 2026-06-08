from PIL import Image
import base64, io, re

imgs = ['3d_bg_about', '3d_bg_services', '3d_bg_contact', '3d_bg_cta']
base = r'c:\Users\imthi\Desktop\portfolio-AntiG (10)\portfolio-AntiG\assets\images\backgrounds'
index_path = r'c:\Users\imthi\Desktop\portfolio-AntiG (10)\portfolio-AntiG\index.php'

# Build replacement CSS lines
css_lines = []
for name in imgs:
    path = f'{base}\\{name}.png'
    img = Image.open(path).convert('RGB')
    w, h = img.size
    nw = 1200
    nh = int(h * nw / w)
    img = img.resize((nw, nh), Image.LANCZOS)
    buf = io.BytesIO()
    img.save(buf, format='WEBP', quality=42, method=6)
    b64 = base64.b64encode(buf.getvalue()).decode()
    short = name.replace('3d_bg_','')
    css_lines.append(f"    .bg-{short}::after {{ background-image: url('data:image/webp;base64,{b64}'); }}")
    print(f"{name}: {len(buf.getvalue())//1024}KB webp -> {len(b64)//1024}KB base64")

# Read index.php
with open(index_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the 4 bg-* CSS rules with embedded base64 ones
old_pattern = r"    \.bg-about::after\s*\{[^}]+\}\s*\n\s*\.bg-services::after\s*\{[^}]+\}\s*\n\s*\.bg-contact::after\s*\{[^}]+\}\s*\n\s*\.bg-cta::after\s*\{[^}]+\}"
replacement = '\n'.join(css_lines)
new_content = re.sub(old_pattern, replacement, content, flags=re.DOTALL)

if new_content == content:
    print("WARNING: Pattern not matched - trying simpler replacement")
    # Try to find and replace individual lines
    for name in imgs:
        short = name.replace('3d_bg_','')
        # Find the line with this class
        old = f".bg-{short}::after"
        for line in css_lines:
            if f".bg-{short}::after" in line:
                # Find and replace in content
                import re as re2
                old_rule = re2.search(rf"    \.bg-{short}::after\s*\{{[^}}]+\}}", content, re.DOTALL)
                if old_rule:
                    new_content = content.replace(old_rule.group(0), line)
                    content = new_content
                    print(f"Replaced .bg-{short}::after")

with open(index_path, 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done! index.php updated.")
