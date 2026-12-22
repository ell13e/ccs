#!/usr/bin/env bash
# Print each care guide booklet (inc/care-guide-booklets.php) to
# assets/guides/<slug>.pdf with headless Chrome.
#
#   bin/build-booklets.sh [site-url] [slug ...]
#
# site-url defaults to the Local site. With no slugs, builds every booklet
# listed by /?ccs_booklet_list=1. Rebuild after changing a booklet's wording.
set -euo pipefail
cd "$(dirname "$0")/.."
SITE="${1:-http://continuitycareservices.local}"
shift || true
CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
[ -x "$CHROME" ] || { echo "Google Chrome not found at $CHROME" >&2; exit 1; }
SLUGS=("$@")
if [ ${#SLUGS[@]} -eq 0 ]; then
	read -r -a SLUGS <<< "$(curl -fsS "$SITE/?ccs_booklet_list=1")"
fi
for slug in "${SLUGS[@]}"; do
	out="assets/guides/$slug.pdf"
	"$CHROME" --headless=new --disable-gpu --no-pdf-header-footer --run-all-compositor-stages-before-draw \
		--virtual-time-budget=8000 --print-to-pdf="$out" "$SITE/?ccs_booklet=$slug" 2>/dev/null
	sheets=$(curl -fsS "$SITE/?ccs_booklet=$slug" | grep -o 'data-sheets="[0-9]*"' | grep -o '[0-9]*')
	pages=$(python3 -c "import re,sys;print(len(re.findall(rb'/Type\s*/Page[^s]',open(sys.argv[1],'rb').read())))" "$out")
	echo "built $out ($(du -h "$out" | cut -f1), $pages pages)"
	over=$("$CHROME" --headless=new --disable-gpu --virtual-time-budget=8000 --dump-dom "$SITE/?ccs_booklet=$slug" 2>/dev/null | grep -o 'data-overflow="[^"]*"' | sed 's/data-overflow="//;s/"$//' || true)
	if [ -n "$over" ]; then
		echo "  WARNING: text runs past the page on: $over" >&2
	fi
	if [ -n "$sheets" ] && [ "$pages" != "$sheets" ]; then
		echo "  WARNING: $pages pages for $sheets sheets: some page's content is too long" >&2
	fi
done
