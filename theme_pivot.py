import os

def replace_colors(filepath):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # CSS variables in welcome.blade.php
    content = content.replace('--color-primary: #6366f1;', '--color-primary: #3b82f6;') # blue-500
    content = content.replace('--color-accent: #a855f7;', '--color-accent: #0ea5e9;') # sky-500
    content = content.replace('#8b5cf6', '#0ea5e9') # inline purple gradients to sky
    
    # Tailwind classes
    content = content.replace('indigo-', 'blue-')
    content = content.replace('purple-', 'cyan-')
    
    # Specific backgrounds to more elegant navy/slate (optional, but requested "mavi lacivert")
    # "#0f0f1a" was deep indigo dark. "#0b1120" is modern deep navy.
    content = content.replace('#0f0f1a', '#0b1120')
    content = content.replace('#13131f', '#0f172a')
    content = content.replace('#1a1a2e', '#1e293b')
    
    # Remove the ugly top border from guest.blade.php using regex or exact match
    # Since we replaced indigo with blue, we should check both
    ugly_border = '<div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 via-cyan-500 to-blue-500 opacity-80"></div>'
    content = content.replace(ugly_border, '')
    
    ugly_border_orig = '<div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-500 opacity-80"></div>'
    content = content.replace(ugly_border_orig, '')

    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(content)

files = [
    'resources/views/welcome.blade.php',
    'resources/views/layouts/guest.blade.php',
    'resources/views/auth/login.blade.php',
    'resources/views/auth/register.blade.php'
]

for file in files:
    if os.path.exists(file):
        replace_colors(file)
        print(f"Updated {file}")
