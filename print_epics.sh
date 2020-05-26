#!/bin/sh

density=400

set -e

#_______________________________________________________________________________
function make_one_page()
{
    echo $1
    wkhtmltopdf $1 /tmp/tmp_$2.pdf >/dev/null 2>&1
    # wkhtmltoimage $location/$1 /tmp/tmp_$2.png
    pdfcrop --margins "5 5" /tmp/tmp_$2.pdf /tmp/tmp_c$2.pdf \
	>/dev/null 2>&1
}

#_______________________________________________________________________________
PATH=/usr/local/bin:$PATH


date

cd /tmp

rm -f tmp_*.pdf

location=http://k18server.intra.j-parc.jp/sksd4/epics/php

target=(
    make_acc_status_table.php
    make_separator_table.php
    make_magnet_table.php
    make_slit_table.php
    make_mppc_table.php
    make_temp_table.php
    make_caenhv1-0_table.php
    make_caenhv2-0_table.php
    make_caenhv2-2_table.php
    make_caenhv2-6_table.php
    make_caenhv2-13_table.php
    make_caenhv3-9_table.php
    make_caenhv3-12_table.php
    make_caenhv4-4_table.php
    make_caenhv3-0_table.php
    make_caenhv3-2_table.php
    make_caenhv3-4_table.php
    make_caenhv3-6_table.php
)

echo -e "\n${#target[@]} pages will be processed\n"

output=epics_`date +%Y%m%d_%H%M%S`.pdf

n=0
for t in ${target[@]}
do
    nn=`printf %02d $n`
    make_one_page $location/$t $nn &
    n=`expr $n + 1`
done

while true
do
    check=0
    for i in $(seq 0 `expr $n - 1`)
    do
	ii=`printf %02d $i`
	if [ ! -f /tmp/tmp_c$ii.pdf ]; then
	    check=1
	fi
    done
    if [ $check = 0 ]; then
	break
    else
	sleep 0.2
    fi
done

convert -append -density $density -colorspace RGB \
    /tmp/tmp_c00.pdf /tmp/tmp_c01.pdf \
    /tmp/tmp_c00-c01.pdf >/dev/null &

convert -append -density $density -colorspace RGB \
    /tmp/tmp_c03.pdf /tmp/tmp_c07.pdf \
    /tmp/tmp_c03-c07.pdf >/dev/null &

# convert -append -density $density -colorspace RGB \
#     /tmp/tmp_c07.pdf /tmp/tmp_c09.pdf /tmp/tmp_c13.pdf \
#     /tmp/tmp_c07-c09-c13.pdf >/dev/null &

# convert -append -density $density -colorspace RGB \
#     /tmp/tmp_c11.pdf /tmp/tmp_c12.pdf \
#     /tmp/tmp_c11-c12.pdf >/dev/null &

while true
do
    sleep 0.2
    if [ ! -f /tmp/tmp_c00-c01.pdf ]; then continue; fi
    if [ ! -f /tmp/tmp_c03-c07.pdf ]; then continue; fi
    # if [ ! -f /tmp/tmp_c07-c09-c13.pdf ]; then continue; fi
    # if [ ! -f /tmp/tmp_c11-c12.pdf ]; then continue; fi
    break
done

for pdf in c00-c01 # c07-c09 c17-c11 c12-c13
do
    mogrify -rotate 270 -density $density -colorspace RGB \
	/tmp/tmp_$pdf.pdf >/dev/null
done

pdfjoin --no-landscape \
    /tmp/tmp_c00-c01.pdf /tmp/tmp_c02.pdf /tmp/tmp_c04.pdf \
    /tmp/tmp_c05.pdf /tmp/tmp_c03-c07.pdf /tmp/tmp_c09.pdf \
    /tmp/tmp_c13.pdf /tmp/tmp_c06.pdf \
    /tmp/tmp_c08.pdf /tmp/tmp_c10.pdf /tmp/tmp_c11.pdf \
    /tmp/tmp_c12.pdf \
    /tmp/tmp_c14.pdf /tmp/tmp_c15.pdf /tmp/tmp_c16.pdf \
    /tmp/tmp_c17.pdf \
    >/dev/null 2>&1

end=tmp_c17

pdfnup --no-landscape --nup 4x3 $end-joined.pdf \
    >/dev/null 2>&1 && \
    pdfcrop --margins "10 10" $end-joined-nup.pdf \
    >/dev/null 2>&1

mv $end-joined-nup-crop.pdf $output

echo
echo "Print $output"
lpr -o fit-to-page $output

rm -f tmp_*.pdf # $output
