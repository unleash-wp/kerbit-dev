"""Rules that need no WordPress."""
import hashlib, json, pathlib, re, subprocess, sys

root = pathlib.Path(__file__).resolve().parent.parent
fails = []

theme = json.loads((root / 'theme.json').read_text())
presets = {
    'color': {c['slug'] for c in theme['settings']['color']['palette']},
    'spacing': {s['slug'] for s in theme['settings']['spacing']['spacingSizes']},
    'font-size': {s['slug'] for s in theme['settings']['typography']['fontSizes']},
    'font-family': {s['slug'] for s in theme['settings']['typography']['fontFamilies']},
}

for path in root.rglob('*'):
    if {'.git', 'node_modules'} & set(path.parts) or not path.is_file():
        continue
    rel = path.relative_to(root)
    text = path.read_text(errors='ignore')
    if rel.parts[0] != 'tests' and path.name != 'package-lock.json' and path.suffix not in ('.webp', '.png', '.woff2') and 'fonts' not in rel.parts and re.search('[\u2013\u2014\u00b7]', text):
        fails.append(f'{rel}: dash or middle dot')
    if path.suffix == '.json':
        json.loads(text)
    if (path.suffix in ('.css', '.scss') and '.min.' not in path.name) or path.name == 'theme.json':
        if any(p != '1' for p in re.findall(r'(\d*\.?\d+)px', re.sub(r'outline-width: 2px', '', text))):
            fails.append(f'{rel}: px other than a hairline')
        for n in re.findall(r'(\d*\.?\d+)rem', text):
            if float(n) % 0.25:
                fails.append(f'{rel}: {n}rem is no step of 0.25')
        for n in re.findall(r'(?<![\d.])(\d*\.\d{3,})', text):
            fails.append(f'{rel}: {n} is a computed value')
    if path.suffix in ('.css', '.scss'):
        if re.search(r'#[0-9a-fA-F]{3,8}\b|\b(rgb|hsl)a?\(', text):
            fails.append(f'{rel}: color outside theme.json')
        if '!important' in text:
            fails.append(f'{rel}: !important')
        for kind, slug in re.findall(r'--wp--preset--(color|spacing|font-size|font-family)--([a-z0-9-]+)', text):
            if slug not in presets[kind]:
                fails.append(f'{rel}: unknown preset {kind} {slug}')
    if path.suffix == '.php' and rel.parts[0] == 'blocks' and "'easy_fields'" in text and 'autoRegister' in text:
        fails.append(f'{rel}: autoRegister beside fields loses values without the plugin')
    if path.suffix == '.php' and rel.parts[0] not in ('demo', 'tests'):
        for domain in re.findall(r"(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_x|_x)\(\s*'(?:[^'\\]|\\.)*'\s*,(?:\s*'[^']*'\s*,)?\s*'([^']*)'\s*\)", text):
            if domain != 'kerbit-dev':
                fails.append(f'{rel}: text domain {domain}')
        # The structured data is no script, although it stands in the same element.
        code = re.sub(r'wp_print_inline_script_tag\((?:(?!\);).)*?application/ld\+json', '', text, flags=re.S)
        if re.search(r'<script|_inline_script_tag|currentScript', code):
            fails.append(f'{rel}: inline script')

# Nobody's photo is shown without a name.
credits, table = (root / 'demo/photos.php').read_text(), (root / 'demo/PHOTOS.md').read_text()
listed = set(re.findall(r"^\t'([a-z-]+)'", credits, re.M))
for photo in {p.stem for p in [*(root / 'demo/photos').iterdir(), *(root / 'assets/images').iterdir()]} ^ listed:
    fails.append(f'{photo}: photo without an entry in demo/photos.php, or entry without a photo')
for name, author in re.findall(r"^\t'([a-z-]+)'\s+=> \S+ '[^']*', '([^']*)'", credits, re.M):
    if f'| `{name}.webp` | {author} |' not in table:
        fails.append(f'{name}: not in demo/PHOTOS.md')

# The browser gets the small files. Their version comes from the readable ones, so both have to be from the same build.
versions = dict(re.findall(r"'([^']+)' => '([0-9a-f]+)'", (root / 'assets/versions.php').read_text()))
sources = [f for folder in ('assets', 'blocks') for kind in ('css', 'js') for f in (root / folder).rglob(f'*.{kind}') if '.min.' not in f.name]
for source in sources:
    name = source.relative_to(root).as_posix()
    if versions.pop(name, '') != hashlib.sha256(source.read_bytes()).hexdigest()[:12]:
        fails.append(f'{name}: changed after the last npm run build')
    if not source.with_suffix(f'.min{source.suffix}').exists():
        fails.append(f'{name}: the small file is missing')
fails += [f'{name}: in assets/versions.php, but gone' for name in versions]

# A block is a folder. Its output is a named function and a render.php, never a function inside the definition.
for block in sorted((root / 'blocks').iterdir()):
    if not block.is_dir():
        continue
    if "'extends'" in (block / 'block.php').read_text():
        continue  # Only fields for a block of WordPress.
    for name in ('block.php', 'render.php', 'style.css'):
        if not (block / name).exists():
            fails.append(f'{block.name}: {name} is missing')
    if not (block / 'style.scss').exists():
        fails.append(f'{block.name}: style.scss is missing')
    definition = (block / 'block.php').read_text()
    if re.search(r'\b(function|fn)\s*\(', definition):
        fails.append(f'{block.name}: function inside the definition')
    for key in ("'title'", "'description'", "'icon'"):
        if key not in definition:
            fails.append(f'{block.name}: {key} is missing')
    if "'easy_fields'" in definition and "'edit_mode'" not in definition:
        fails.append(f'{block.name}: edit_mode is missing')
    for selector in re.findall(r'\.(wp-block-uwp-kerbit-[a-z-]+)', (block / 'style.css').read_text()):
        if not any(selector == f'wp-block-uwp-kerbit-{b.name}' for b in (root / 'blocks').iterdir()) and '__' not in selector and '--' not in selector:
            fails.append(f'{block.name}: {selector} is no block')

for style in (root / 'styles').glob('*.json'):
    slugs = {c['slug'] for c in json.loads(style.read_text())['settings']['color']['palette']}
    if slugs != presets['color']:
        fails.append(f'{style.name}: palette differs from theme.json')

# WCAG contrast of the pairs the theme puts on each other.
def lum(hex_):
    parts = [int(hex_[i:i + 2], 16) / 255 for i in (1, 3, 5)]
    r, g, b = [c / 12.92 if c <= 0.04045 else ((c + 0.055) / 1.055) ** 2.4 for c in parts]
    return 0.2126 * r + 0.7152 * g + 0.0722 * b

for name, data in [('theme.json', theme)] + [(s.name, json.loads(s.read_text())) for s in (root / 'styles').glob('*.json')]:
    colors = {c['slug']: c['color'] for c in data['settings']['color']['palette']}
    pairs = [(fg, bg) for fg in ('contrast', 'muted', 'accent') for bg in ('base', 'surface')]
    pairs += [(fg, 'paper') for fg in ('ink', 'ink-muted', 'ink-accent')]
    pairs += [(fg, 'smoke') for fg in ('glow', 'ember')]
    for fg, bg in pairs:
        a, b = sorted((lum(colors[fg]), lum(colors[bg])), reverse=True)
        ratio = (a + 0.05) / (b + 0.05)
        if ratio < 4.5:
            fails.append(f'{name}: {fg} on {bg} is {ratio:.2f}')

# Every text can be translated (those without a text domain are words of WordPress): it stands in the POT, and no pattern prints words of its own.
known = (root / 'languages/kerbit-dev.pot').read_text().replace('"\n"', '')
for path in (p for d in ('inc', 'blocks', 'patterns', '.') for p in (root / d).glob('*.php' if d in ('.', 'inc', 'patterns') else '**/*.php')):
    code = path.read_text()
    for text in re.findall(r"\b(?:_(?:_|e|x|ex|n|nx)|esc_(?:html|attr)_(?:_|e|x))\(\s*'((?:[^'\\]|\\.)*)'\s*,", code):
        if 'msgid "' + re.sub(r'\\(.)', r'\1', text).replace('"', r'\"') + '"' not in known:
            fails.append(f'{path.name}: not in the POT: {text}')
    if path.parent.name == 'patterns':
        for text in re.findall(r'>([^<>]*[^\W\d_][^<>]*)<', re.sub(r'<\?php.*?(\?>|\Z)|<!--.*?-->', '', code, flags=re.S)):
            fails.append(f'{path.name}: fixed words {text.strip()}')

# Words take their color from the ground around them. On the same element they would take it from outside.
for path in (p for d in ('inc', 'blocks', 'patterns', 'parts', 'templates') for p in (root / d).rglob('*') if p.suffix in ('.php', '.html')):
    for text in re.findall(r"'[^']*'|\"[^\"]*\"", path.read_text()):
        if {'uwp-ground', 'uwp-text'} <= set(text.strip("'\"").split()):
            fails.append(f'{path.relative_to(root)}: ground and text on one element')

# The ZIP is for people who change the theme: they can build it, and it brings no example content.
listed = subprocess.run(['git', '-C', str(root), 'archive', '--worktree-attributes', 'HEAD'], capture_output=True).stdout
packed = subprocess.run(['tar', '-t'], input=listed, capture_output=True).stdout.decode().split()
for needed in ('src/', 'bin/minify.mjs', 'package.json', 'package-lock.json', 'README.md', 'AGENTS.md'):
    if needed not in packed:
        fails.append(f'the ZIP lacks {needed}')
for extra in ('tests/', 'demo/', '.claude/'):
    if extra in packed:
        fails.append(f'the ZIP has {extra}')
# Every part names its maker and the same license.
for name in ('style.css', 'readme.txt'):
    head = (root / name).read_text()
    if 'Author: UnleashWP\nAuthor URI: https://www.unleash-wp.com\n' not in head:
        fails.append(f'{name} does not name UnleashWP as the author')
    if 'License: UnleashWP Starter Theme License, PHP code GPL-2.0-or-later\nLicense URI: https://github.com/unleash-wp/kerbit-dev/blob/main/LICENSE.md\n' not in head:
        fails.append(f'{name} names another license')
if not (root / 'LICENSE.md').read_text().startswith('# UnleashWP Starter Theme License\n\nCopyright'):
    fails.append('LICENSE.md is not our license')
if 'GNU GENERAL PUBLIC LICENSE' not in (root / 'licenses/GPL-2.0.txt').read_text():
    fails.append('licenses/GPL-2.0.txt is not the GPL')
# The simple rule of the license stands wherever somebody reads about it, with the same words.
for name in ('README.md', 'AGENTS.md', 'readme.txt'):
    for rule in ('Your own website, private or for your own company: free.', 'Free projects for the community: free.', 'Websites for clients, a paid product or SaaS: Enterprise License, business@unleash-wp.com.'):
        if rule not in (root / name).read_text():
            fails.append(f'{name} misses the rule: {rule}')
# Settings of a single person must never get into the repository.
settings = subprocess.run(['git', '-C', str(root), 'ls-files', '.claude'], capture_output=True).stdout.decode().split()
if settings != ['.claude/settings.json']:
    fails.append(f'.claude holds more or less than settings.json: {settings}')
shot = root / 'screenshot.png'
if not shot.is_file() or shot.read_bytes()[16:24] != bytes([0, 0, 4, 0xb0, 0, 0, 3, 0x84]):
    fails.append('screenshot.png is missing or not 1200 by 900')

print('\n'.join(fails) or 'static: ok')
sys.exit(1 if fails else 0)
