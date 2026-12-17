#! /bin/sh

# To render Chinese text, touch the file
#    touch .chinese
# in this folder so as to run the LaTex to make Chinese output

# To typeset the book in EasyReading Pro, touch the file
#    touch .easyreading
# in this folder. The font itself is not part of this repo (licensed to
# this project only) - install it locally first, the build just refers
# to it by family name.

# Pick your Python
MY_PYTHON=python
if which python3; then
MY_PYTHON=python3
fi
echo Using python command: $MY_PYTHON

# Keep UTF-8. ascii//TRANSLIT rewrote Kraków as Krak'ow. Pandoc's
# EPUB and Word output, and the PDF's T1 fonts, can typeset the real characters.

# For yucks make the epub
cat epub-metadata.txt *.mkd | grep -v '^%' | $MY_PYTHON pre-html.py | $MY_PYTHON verbatim.py | tr -d '\001' | pandoc --default-image-extension=svg --css=epub.css -o book.epub

# For yucks make the word
cat epub-metadata.txt *.mkd | grep -v '^%' | $MY_PYTHON pre-html.py | $MY_PYTHON verbatim.py | tr -d '\001' | pandoc --default-image-extension=svg -t docx -o book.docx

rm tmp.* *.tmp *.aux
pandoc A0-preface.mkd -o tmp.prefacex.tex
sed < tmp.prefacex.tex 's/section{/section*{/' > tmp.preface.tex
# pandoc -s -N -f markdown+definition_lists -t latex --toc --default-image-extension=eps -V fontfamily:arev -V fontsize:10pt -V documentclass:book --template=template.latex [0-9]*.mkd [A][A-Z]*.mkd -o tmp.tex
if [ -f .chinese ] ; then
    # pandoc -o c.pdf --latex-engine=xelatex -V mainfont='Adobe Ming Std' 01-intro.mkd
    cat [0-9]*.mkd | $MY_PYTHON verbatim.py | iconv -f utf8 -t ascii//TRANSLIT | tr -d '\001' | tee tmp.verbatim | pandoc -s -N -f markdown+definition_lists -t latex --toc --default-image-extension=eps -V fontsize:10pt -V documentclass:book -V mainfont='Noto Serif CJK SC' --template=template.latex -o tmp.tex
    pandoc -V mainfont='Noto Serif CJK SC' [A-Z][A-Z]*.mkd -o tmp.app.tex
elif [ -f .easyreading ] ; then
    cat [0-9]*.mkd | $MY_PYTHON verbatim.py | tr -d '\001' > tmp.verbatim
    pandoc -s -N --wrap=none -f markdown+definition_lists -t latex --toc --default-image-extension=jpg -V fontsize:10pt -V documentclass:book -V mainfont='EasyReadingPRO' --pdf-engine=xelatex --template=template.latex -o tmp.tex < tmp.verbatim
    pandoc [A-Z][A-Z]*.mkd -o tmp.app.tex
else
    cat [0-9]*.mkd | $MY_PYTHON verbatim.py | tr -d '\001' > tmp.verbatim
    pandoc -s -N -f markdown+definition_lists -t latex --toc --default-image-extension=jpg -V fontsize:10pt -V documentclass:book --template=template.latex -o tmp.tex < tmp.verbatim
    pandoc [A-Z][A-Z]*.mkd -o tmp.app.tex
fi

sed < tmp.app.tex -e 's/subsubsection{/xyzzy{/' -e 's/subsection{/plugh{/' -e 's/section{/chapter{/' -e 's/xyzzy{/subsection{/' -e 's/plugh{/section{/'  > tmp.appendix.tex

sed < tmp.tex '/includegraphics/s/jpg/eps/' | sed 's"includegraphics{../photos"includegraphics[height=3.0in]{../photos"' | tr -d '\001' > tmp.sed
diff tmp.sed tmp.tex
$MY_PYTHON texpatch.py < tmp.sed | tr -d '\001' > tmp.patch

mv tmp.patch tmp.tex
if [ -f .chinese ] || [ -f .easyreading ] ; then
    xelatex tmp
    makeindex tmp
    xelatex tmp
    mv tmp.pdf book.pdf
else
    latex tmp
    makeindex tmp
    latex tmp
    dvipdf tmp.dvi book.pdf
    # dvips tmp.dvi
    # ps2pdf13 -dProcessColorModel=/DeviceGray -sColorConversionStrategy=Gray -dPDFSETTINGS=/prepress -dEmbedAllFonts=true tmp.ps x13.pdf
    # ps2pdf14 -dProcessColorModel=/DeviceGray -sColorConversionStrategy=Gray -dPDFSETTINGS=/prepress -dEmbedAllFonts=true tmp.ps x14.pdf
fi

cp tmp.tex book.tex

if [ -n "${ALLBOOKS:-}" ]; then
  echo "PDF is book.pdf"
elif [[ "$OSTYPE" == "darwin"* ]]; then
  open book.pdf
elif [[ "$OSTYPE" == "linux-gnu" && -n "$DISPLAY" ]]; then
  xdg-open book.pdf
else
  echo "Output on book.pdf"
fi

rm tmp.*
