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
            # Feeds only exist on a live WordPress host, not on the static staging copy.
            s = re.sub(r'<link rel="alternate" type="application/(rss|atom)\+xml"[^>]*>\s*', '', s)
            s = s.replace('http://127.0.0.1:9400/', base).replace('http:\\/\\/127.0.0.1:9400\\/', base.replace('/', '\\/'))
            s = s.replace('http://127.0.0.1:9400', base.rstrip('/'))
            if 'class="rive-form"' in s:
                s = re.sub(r'(<form class="rive-form" method="post" action=")[^"]*', r'\1#contact', s)
                s = s.replace('<form class="rive-form"', '<p class="form-note" role="note"><span class="ph">[Staging preview: this form is not connected yet. It sends leads by email once the site is on Rive\'s WordPress host.]</span></p>\n<form class="rive-form" onsubmit="return false"', 1)
            open(p, 'w', encoding='utf-8').write(s)
open(os.path.join(site, '.nojekyll'), 'w').close()
# QC helper (staging only, not part of the theme): the site at phone size, side by side.
open(os.path.join(site, 'qc-phone.html'), 'w').write('''<!doctype html><html><head><meta charset="utf-8"><meta name="robots" content="noindex"><title>Rive V1: phone check</title>
<style>body{margin:0;background:#222;display:flex;gap:24px;padding:16px;font:13px sans-serif;color:#ddd;overflow-x:auto}iframe{width:390px;height:844px;border:6px solid #000;border-radius:28px;background:#fff}</style></head>
<body><div>Home (390 x 844)<br><iframe src="./"></iframe></div><div>Nike<br><iframe src="category-winners/nike/"></iframe></div><div>Short page<br><iframe src="category-winners/vela/"></iframe></div></body></html>
''')
print('ok')
