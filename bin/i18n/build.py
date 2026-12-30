"""Write languages/*.po from languages/vela.pot + translations.py."""
import json, os, sys
sys.path.insert(0, os.path.dirname(__file__))
import pot
from translations import E

DOMAIN = 'vela'
# Themes load languages/<locale>.mo (no prefix); plugins load <domain>-<locale>.mo.
PREFIX = ''
FOLDER = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..', 'languages'))
LOCALES = {'fr_FR': ('fr', 'nplurals=2; plural=(n > 1);'),
           'de_DE': ('de', 'nplurals=2; plural=(n != 1);'),
           'es_ES': ('es', 'nplurals=2; plural=(n != 1);')}

index = {(e.get('ctx'), e['msgid']): e for e in E}


def q(s):
    return json.dumps(s, ensure_ascii=False)


def header(line):
    return '"' + line.replace('"', '\\"') + '\\n"'


entries = pot.parse(os.path.join(FOLDER, DOMAIN + '.pot'))
for loc, (key, plural) in LOCALES.items():
    out = ['msgid ""', 'msgstr ""'] + [header(h) for h in (
        'Project-Id-Version: ' + DOMAIN, 'Language: ' + loc, 'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8', 'Content-Transfer-Encoding: 8bit',
        'Plural-Forms: ' + plural, 'X-Domain: ' + DOMAIN)] + ['']
    done = 0
    for e in entries:
        t = index.get((e.get('msgctxt'), e['msgid']))
        if not t or ('msgid_plural' in e and 'plural' not in t):
            continue
        if e.get('refs'):
            out.append('#: ' + ' '.join(e['refs'][:3]))
        if e.get('msgctxt'):
            out.append('msgctxt ' + q(e['msgctxt']))
        out.append('msgid ' + q(e['msgid']))
        if 'msgid_plural' in e:
            out += ['msgid_plural ' + q(e['msgid_plural']), 'msgstr[0] ' + q(t[key][0]), 'msgstr[1] ' + q(t[key][1])]
        else:
            out.append('msgstr ' + q(t[key]))
        out.append('')
        done += 1
    name = ('%s-%s.po' % (PREFIX, loc)) if PREFIX else loc + '.po'
    with open(os.path.join(FOLDER, name), 'w', encoding='utf-8') as fh:
        fh.write('\n'.join(out))
    print('%s %s: %d/%d translated' % (DOMAIN, loc, done, len(entries)))
