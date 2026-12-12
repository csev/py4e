#!/bin/bash
# Build every English book product:
#   book.pdf, book.epub, book.docx, book.tex from book.sh
#   book.mobi from mobi.sh when kindlegen is installed
#   ../html3/*.php from phpbook.sh
#   zips/html.zip from htmlbook.sh
#   amazon.pdf and amazon.epub from amazonbook.sh

set -euo pipefail

cd "$(dirname "$0")"
export ALLBOOKS=1

run() {
    echo
    echo "==== $1 ===="
    bash "$1"
}

require() {
    for f in "$@"; do
        if [ ! -f "$f" ]; then
            echo "allbooks: $f was not produced" >&2
            exit 1
        fi
    done
}

run book.sh
require book.pdf book.epub book.docx book.tex

run mobi.sh
if command -v kindlegen >/dev/null 2>&1; then
    require book.mobi
fi

run phpbook.sh
require ../html3/01-intro.php

run htmlbook.sh
require zips/html.zip

run amazonbook.sh
require amazon.pdf amazon.epub

echo
echo "Book outputs:"
echo "  book.pdf"
echo "  book.epub"
echo "  book.docx"
echo "  book.tex"
if [ -f book.mobi ]; then
    echo "  book.mobi"
fi
echo "  amazon.pdf"
echo "  amazon.epub"
echo "  zips/html.zip"
echo "  ../html3/"
