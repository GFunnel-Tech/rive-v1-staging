"""Tidy the static export for the staging host. Usage: python3 -I postprocess.py <site dir> <base url ending in />"""
import os, re, sys
site, base = sys.argv[1], sys.argv[2]
for root, _, files in os.walk(site):
    for f in files:
        p = os.path.join(root, f)
        if '?ver=' in f:
            q = os.path.join(root, f.split('?')[0]); os.replace(p, q); p = q
        if p.endswith(('.html', '.css', '.js', '.txt')):
            s = open(p, encoding='utf-8').read()
            s = re.sub(r'\?ver=[0-9.]+', '', s)
            s = s.replace('http://127.0.0.1:9400/', base).replace('http:\\/\\/127.0.0.1:9400\\/', base.replace('/', '\\/'))
            s = s.replace('http://127.0.0.1:9400', base.rstrip('/'))
            if 'class="rive-form"' in s:
                s = re.sub(r'(<form class="rive-form" method="post" action=")[^"]*', r'\1#contact', s)
                s = s.replace('<form class="rive-form"', '<p class="form-note" role="note"><span class="ph">[Staging preview: this form is not connected yet. It sends leads by email once the site is on Rive\'s WordPress host.]</span></p>\n<form class="rive-form" onsubmit="return false"', 1)
            open(p, 'w', encoding='utf-8').write(s)
open(os.path.join(site, '.nojekyll'), 'w').close()
print('ok')
