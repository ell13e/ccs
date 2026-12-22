#!/usr/bin/env python3
"""Export the booklet doodles from the client's packs, at one line weight.

For each doodle the booklets use, this takes the drawing again from its pack
(the artboard PNG named in assets/images/doodles/README.md), recolours it to
plum, crops it, and evens out its line weight so every doodle prints with
0.45mm lines at the size it appears in the section circles (24mm). Lines
are thickened or thinned by growing or shrinking the drawing's own edges;
nothing is drawn. Drawings with solid fill or hatching are kept as drawn
(AS_DRAWN); the section headers use outline drawings only.

Added 22 Dec 2026 after the client noted the doodles had different line
weights and fills ("inconsistent icon weights").

Usage: bin/doodles/print-doodles.py [packs folder]
"""
import glob, io, os, re, sys, zipfile
from PIL import Image, ImageChops, ImageFilter

PACKS = sys.argv[1] if len(sys.argv) > 1 else os.path.expanduser('~/Downloads/Stock and fonts')
THEME = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
OUT = os.path.join(THEME, 'assets/images/doodles/print')
BOX_MM = 24.0      # the drawing's size inside a section circle
TARGET_MM = 0.45   # the line weight every doodle prints at
PLUM = (0x56, 0x42, 0x98)
AS_DRAWN = {'blanket', 'calendar', 'folder', 'heart-shine', 'jar-of-hearts', 'sun-hat', 'tea-cup', 'umbrella', 'wellies'}
ZIPS = {'Self Care': 'self-care', 'Hygge': 'hygge', 'Bubble': 'bubble-doodle', 'Labour': 'labour',
        'Playful': 'playful', 'Back To Work': 'back-to-work', 'Love': 'love', 'Heart': 'heart-doodle',
        'Morning Routine': 'morning-routine', 'Spring': 'spring', 'Gardening': 'gardening',
        'Cozy Winter': 'cozy-winter', 'Home Cozy': 'home-cozy', 'Kitchen': 'kitchen-set'}

rows = {}
for line in open(os.path.join(THEME, 'assets/images/doodles/README.md')):
    m = re.match(r'\| ([a-z-]+)\.webp \| (.+?) \| (\d+) \|', line)
    if m:
        rows[m[1]] = (m[2], int(m[3]))

src = open(os.path.join(THEME, 'inc/care-guide-booklets.php')).read()
used = sorted(set(re.findall(r"'doodle'\s*=>\s*'([a-z-]+)'", src)))


def stroke_px(alpha):
    """Mean line width in pixels: twice the ink area over its edge length."""
    a = alpha.point(lambda v: 255 if v > 128 else 0)
    area = a.histogram()[255]
    edge = area - a.filter(ImageFilter.MinFilter(3)).histogram()[255]
    return (2 * area / edge if edge else 0), a, area


os.makedirs(OUT, exist_ok=True)
for name in used:
    pack, num = rows[name]
    key = next(k for k in ZIPS if pack.startswith(k))
    z = zipfile.ZipFile(glob.glob(os.path.join(PACKS, ZIPS[key] + '*.zip'))[0])
    member = [x for x in z.namelist() if x.split('/')[-1] == 'Artboard %d.png' % num][0]
    im = Image.open(io.BytesIO(z.read(member))).convert('RGBA')
    ink = ImageChops.multiply(ImageChops.invert(im.convert('L')), im.getchannel('A'))
    ink = ink.crop(ink.point(lambda v: 255 if v > 20 else 0).getbbox())
    # Drawings drawn in grey come out pale: lift them to full strength.
    hist = ink.histogram(); total = sum(hist[1:]); seen = 0; top = 255
    for v in range(255, 0, -1):
        seen += hist[v]
        if seen >= total * 0.02:
            top = v; break
    if top < 235:
        ink = ink.point(lambda v, k=255 / top: min(255, int(v * k)))
    # Even out the line weight at the printed size. The measure only works
    # on plain outlines: drawings with solid fill or hatching are kept as
    # drawn, and the booklets use outline drawings on the section pages.
    w, solid, area = stroke_px(ink)
    if name in AS_DRAWN:
        out = Image.new('RGBA', ink.size, PLUM + (0,))
        out.putalpha(ink)
        out.save(os.path.join(OUT, name + '.png'), optimize=True)
        print('%-16s kept as drawn (fill or hatching)' % name)
        continue
    mm_per_px = BOX_MM / max(ink.size)
    step = round((TARGET_MM / mm_per_px - w) / 2)   # pixels to grow (+) or shrink (-) each edge
    pad = max(0, step) + 2
    canvas = Image.new('L', (ink.size[0] + 2 * pad, ink.size[1] + 2 * pad), 0)
    canvas.paste(ink, (pad, pad))
    for _ in range(abs(step)):
        canvas = canvas.filter(ImageFilter.MaxFilter(3) if step > 0 else ImageFilter.MinFilter(3))
    after, solid, area = stroke_px(canvas)
    core = solid.filter(ImageFilter.MinFilter(max(3, int(after * 3) | 1))).histogram()[255] / max(area, 1)
    out = Image.new('RGBA', canvas.size, PLUM + (0,))
    out.putalpha(canvas)
    out.save(os.path.join(OUT, name + '.png'), optimize=True)
    flag = ''
    print('%-16s %.2fmm -> %.2fmm%s' % (name, w * mm_per_px, after * BOX_MM / max(canvas.size), flag))
