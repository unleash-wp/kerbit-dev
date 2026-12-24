"""Reads a page from stdin and fails when it carries JavaScript in its markup that is not from WordPress."""
import re
import sys

DATA = ('application/json', 'importmap', 'speculationrules', 'application/ld+json')
bad = 0
for attrs, code in re.findall(r'<script\b([^>]*)>(.*?)</script>', sys.stdin.read(), re.S):
    kind = re.search(r'type="([^"]*)"', attrs)
    if re.search(r'\ssrc=', attrs) or (kind and kind.group(1) in DATA) or 'wp-emoji' in code:
        continue
    print('inline script:', ' '.join(code.split())[:80])
    bad = 1
sys.exit(bad)
