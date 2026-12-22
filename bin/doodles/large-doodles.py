#!/usr/bin/env python3
"""Export large two-colour doodles for the bold booklets, from the client's packs.

Lines are deep plum, so they show on a plum page. Each drawing is taken from its pack artboard (see assets/images/doodles/README.md)
and enlarged with smooth edges. The area inside its outline is filled with a
flat colour, like the client's references (22 Dec 2026). The lines are the
pack's own; nothing is drawn.

Usage: bin/doodles/large-doodles.py [packs folder]
"""
import glob, io, os, re, sys, zipfile
from PIL import Image, ImageChops, ImageDraw, ImageFilter

PACKS = sys.argv[1] if len(sys.argv) > 1 else os.path.expanduser('~/Downloads/Stock and fonts')
THEME = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
OUT = os.path.join(THEME, 'assets/images/doodles/large')
ZIPS = {'Self Care': 'self-care', 'Hygge': 'hygge', 'Bubble': 'bubble-doodle', 'Labour': 'labour',
        'Playful': 'playful', 'Back To Work': 'back-to-work', 'Love': 'love', 'Heart': 'heart-doodle',
        'Morning Routine': 'morning-routine', 'Spring': 'spring', 'Gardening': 'gardening',
        'Cozy Winter': 'cozy-winter', 'Home Cozy': 'home-cozy', 'Kitchen': 'kitchen-set'}
PLUM, WHITE, MINT = (0x33, 0x26, 0x59), (255, 255, 255), (0xa8, 0xdd, 0xd4)
# name: (line colour, fill colour)
WANT = {'armchair': (PLUM, WHITE), 'kettle': (PLUM, WHITE), 'blanket': (PLUM, WHITE), 'sun-hat': (PLUM, WHITE), 'window': (PLUM, WHITE),
        'jar-of-hearts': (PLUM, WHITE), 'handshake': (PLUM, MINT), 'stethoscope': (PLUM, WHITE), 'two-mugs': (PLUM, WHITE)}
SIZE = 1700  # longest side in pixels: 330dpi at 130mm

rows = {}
for line in open(os.path.join(THEME, 'assets/images/doodles/README.md')):
    m = re.match(r'\| ([a-z-]+)\.webp \| (.+?) \| (\d+) \|', line)
    if m:
        rows[m[1]] = (m[2], int(m[3]))
os.makedirs(OUT, exist_ok=True)
for name, (line_c, fill_c) in WANT.items():
    pack, num = rows[name]
    key = next(k for k in ZIPS if pack.startswith(k))
    z = zipfile.ZipFile(glob.glob(os.path.join(PACKS, ZIPS[key] + '*.zip'))[0])
    im = Image.open(io.BytesIO(z.read([x for x in z.namelist() if x.split('/')[-1] == 'Artboard %d.png' % num][0]))).convert('RGBA')
    ink = ImageChops.multiply(ImageChops.invert(im.convert('L')), im.getchannel('A'))
    ink = ink.crop(ink.point(lambda v: 255 if v > 20 else 0).getbbox())
    top = max(i for i, n in enumerate(ink.histogram()) if n > 20)
    ink = ink.point(lambda v: min(255, int(v * 255 / top)))
    k = SIZE / max(ink.size)
    ink = ink.resize((round(ink.width * k), round(ink.height * k)), Image.LANCZOS).filter(ImageFilter.GaussianBlur(k * 0.6))
    ink = ink.point(lambda v: max(0, min(255, (v - 100) * 5)))
    pad = 40
    big = Image.new('L', (ink.width + 2 * pad, ink.height + 2 * pad), 0); big.paste(ink, (pad, pad))
    # Close small gaps in the outline, then everything the outside can't reach is inside.
    shut = big.point(lambda v: 255 if v > 90 else 0).filter(ImageFilter.MaxFilter(13))
    ImageDraw.floodfill(shut, (0, 0), 128)
    inside = shut.point(lambda v: 0 if v == 128 else 255).filter(ImageFilter.MinFilter(21)).filter(ImageFilter.GaussianBlur(1))  # tucked under the line, so no pale edge shows
    alpha = ImageChops.lighter(inside, big)
    rgb = Image.composite(Image.new('RGB', big.size, line_c), Image.new('RGB', big.size, fill_c), big)
    rgb.putalpha(alpha)
    rgb.save(os.path.join(OUT, name + '.png'), optimize=True)
    print(name, im.size, '->', rgb.size, 'inside share %.2f' % (sum(inside.histogram()[128:]) / (big.width * big.height)))
