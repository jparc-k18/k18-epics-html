#!/bin/sh

PATH=/usr/local/bin:$PATH

date

cd /tmp

location=http://k18server.intra.j-parc.jp/sksd4/epics/php

target=(
    make_acc_status_table.php
    make_magnet_table.php
    make_separator_table.php
    make_slit_table.php
    make_temp_table.php
    make_caenhv1-0_table.php
    # make_caenhv1-2_table.php
    # make_caenhv1-3_table.php
    # make_caenhv1-5_table.php
    make_caenhv2-0_table.php
    # make_caenhv2-1_table.php
    make_caenhv2-2_table.php
    make_caenhv2-6_table.php
    make_caenhv2-13_table.php
    make_caenhv3-0_table.php
    make_caenhv3-2_table.php
    # make_caenhv3-3_table.php
    make_caenhv3-4_table.php
    make_caenhv3-6_table.php
    make_caenhv3-9_table.php
    # make_caenhv3-8_table.php
    # make_caenhv3-11_table.php
    make_caenhv3-12_table.php
    make_caenhv4-2_table.php
    # make_caenhv4-3_table.php
)

output=epics_`date +%Y%m%d_%H%M%S`.pdf

n=0
for t in ${target[@]}
do
    nn=`printf %02d $n`
    echo Print $location/$t
    wkhtmltopdf $location/$t /tmp/tmp_$nn.pdf
    # wkhtmltoimage $location/$t /tmp/tmp_$nn.png
    pdfcrop --margins "5 5" /tmp/tmp_$nn.pdf /tmp/tmp_c$nn.pdf >2
    n=`expr $n + 1`
done

echo
echo "Marge $output"

convert -append -density 800 -colorspace RGB \
    /tmp/tmp_c00.pdf /tmp/tmp_c02.pdf \
    /tmp/tmp_c00-c02.pdf

convert -append -density 800 -colorspace RGB \
    /tmp/tmp_c03.pdf /tmp/tmp_c04.pdf \
    /tmp/tmp_c03-c04.pdf

convert -append -density 800 -colorspace RGB \
    /tmp/tmp_c06.pdf /tmp/tmp_c08.pdf \
    /tmp/tmp_c06-c08.pdf

mogrify -rotate 270 -density 800 -colorspace RGB /tmp/tmp_c00-c02.pdf

pdfjoin --no-landscape \
    /tmp/tmp_c00-c02.pdf /tmp/tmp_c01.pdf /tmp/tmp_c03-c04.pdf \
    /tmp/tmp_c05.pdf /tmp/tmp_c06-c08.pdf /tmp/tmp_c07.pdf \
    /tmp/tmp_c09.pdf /tmp/tmp_c10.pdf /tmp/tmp_c11.pdf

pdfnup --no-landscape --nup 3x3 tmp_c11-joined.pdf
pdfcrop --margins "10 10" tmp_c11-joined-nup.pdf >2

mv tmp_c11-joined-nup-crop.pdf $output

ls -l $output
# echo
# echo "Print $output"
# lpr -o fit-to-page $output

echo
echo "Deleting tempolary files..."

rm -f tmp_*.pdf # $output

echo
echo "Finished"
