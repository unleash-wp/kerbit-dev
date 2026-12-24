"""Reads every page of the sitemap and checks what search engines get: description, preview and structured data.

    python3 tests/seo.py http://127.0.0.1:8888
"""
import html
import json
import re
import sys
import urllib.error
import urllib.request

NEEDS = {
    'Restaurant': ['name', 'url', 'address'],
    'ProfessionalService': ['name', 'url', 'address'],
    'PostalAddress': ['streetAddress', 'addressLocality'],
    'OpeningHoursSpecification': ['dayOfWeek', 'opens', 'closes'],
    'WebSite': ['name', 'url'],
    'WebPage': ['name', 'url', 'isPartOf'],
    'CollectionPage': ['name', 'url', 'isPartOf'],
    'BreadcrumbList': ['itemListElement'],
    'ListItem': ['position', 'name'],
    'BlogPosting': ['headline', 'image', 'datePublished', 'dateModified', 'author'],
    'Menu': ['name'],
    'MenuSection': ['name', 'hasMenuItem'],
    'MenuItem': ['name'],
    'Offer': ['price', 'priceCurrency'],
    'Person': ['name'],
    'FAQPage': ['mainEntity'],
    'Question': ['name', 'acceptedAnswer'],
    'Answer': ['text'],
    'ImageObject': ['contentUrl', 'width', 'height'],
}
fails = 0
menus = {}


def fail(url, what):
    global fails
    fails += 1
    print(f'FAIL {url}: {what}')


def get(url):
    try:
        with urllib.request.urlopen(url) as answer:
            return answer.read().decode()
    except urllib.error.HTTPError as error:
        return error.read().decode()


def walk(value, visit):
    if isinstance(value, dict):
        visit(value)
    for inner in value.values() if isinstance(value, dict) else value if isinstance(value, list) else []:
        walk(inner, visit)


def check(url, silent=False):
    text = get(url)
    head = text.split('</head>')[0]
    meta = re.findall(r'<meta (?:name|property)="(description|og:[a-z_:]+|twitter:card)" content="([^"]*)"', head)
    blocks = re.findall(r'<script[^>]*application/ld\+json[^>]*>(.*?)</script>', text, re.S)
    if silent:
        if meta or blocks:
            fail(url, 'says something, but has nothing of its own')
        return
    names = [name for name, _ in meta]
    if len(names) != len(set(names)):
        fail(url, 'a description or preview stands there twice')
    for name in ('description', 'og:title', 'og:url', 'og:type', 'og:image'):
        if name not in names:
            fail(url, f'{name} is missing')
    said = html.unescape(dict(meta).get('description', ''))
    if not 50 <= len(said) <= 165:
        fail(url, f'the description has {len(said)} characters: {said}')
    if len(blocks) != 1:
        return fail(url, f'{len(blocks)} blocks of structured data')
    graph = json.loads(blocks[0])['@graph']
    if re.search(r'<meta name=.robots. content=.[^>]*noindex', head):
        fail(url, 'stands in the sitemap and says noindex')
    for entry in graph:
        if entry.get('@type') == 'Restaurant':
            whole = entry.get('hasMenu') or ''
            menus[url] = whole if isinstance(whole, str) else whole['@id'].split('#')[0]
    own = [entry['name'] for entry in graph if entry.get('@type') == 'Menu']
    if '/course/' in url and own != [html.unescape(dict(meta)['og:title'])]:
        fail(url, f'a part of the menu has the name {own}')
    ids = [entry.get('@id') for entry in graph]
    if None in ids or len(ids) != len(set(ids)):
        fail(url, 'an @id is missing or stands there twice')
    kinds = set()

    def visit(entry):
        if list(entry) == ['@id']:
            if entry['@id'] not in ids:
                fail(url, f'{entry["@id"]} leads nowhere')
            return
        kind = entry.get('@type')
        kinds.add(kind)
        for need in NEEDS.get(kind, ['unknown type']) if kind else ['@type'] if '@graph' not in entry else []:
            if entry.get(need) in (None, '', []):
                fail(url, f'{kind} {entry.get("name", "")} has no {need}')
        for key, value in entry.items():
            if isinstance(value, str) and html.unescape(value) != value:
                fail(url, f'{key} holds a code: {value[:60]}')

    walk(graph, visit)
    plain = re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', text.split('</head>')[1])))
    for entry in graph:
        for question in entry.get('mainEntity', []):
            if question['name'] not in plain:
                fail(url, f'a question is not on the page: {question["name"]}')
    print(url, ', '.join(sorted(kinds - {None})))


home = sys.argv[1].rstrip('/')
index = re.findall(r'<loc>(.*?)</loc>', get(f'{home}/wp-sitemap.xml'))
pages = [page for part in index if '-users-' not in part for page in re.findall(r'<loc>(.*?)</loc>', get(html.unescape(part)))]
if not pages:
    fail(home, 'no pages in the sitemap')
for page in pages:
    check(html.unescape(page))
if set(menus.values()) != {f'{home}/menu/'}:
    fail(home, f'the restaurant does not name the whole menu everywhere: {menus}')
# A dish without a text of its own has nothing to find. The menu does not link to it either.
if 'noindex' not in get(f'{home}/dish/cabbage/').split('</head>')[0] or any('/dish/cabbage/' in page for page in pages):
    fail(f'{home}/dish/cabbage/', 'a page without text is offered to search engines')
check(f'{home}/?s=oak', silent=True)
check(f'{home}/nothing-is-here/', silent=True)
print(fails, 'failed')
sys.exit(1 if fails else 0)
