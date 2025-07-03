#!/bin/sh

#sudo -u sks ssh 192.168.30.198 ./k18epics_html/print_epics.sh
#exit
# new epics line

set -e

stdout=/dev/null
stderr=/dev/null

# stdout=/dev/stdout
# stderr=/dev/stderr

density=400

#______________________________________________________________________________
function make_one_page()
{
  echo $1
  wkhtmltopdf $1 tmp_$2.pdf >$stdout 2>$stderr
  pdfcrop --margins "2 2" /tmp/tmp_$2.pdf /tmp/tmp_c$2.pdf \
	  >$stdout 2>$stderr
}

#______________________________________________________________________________
export PATH=/usr/local/bin:$PATH

date

cd /tmp

rm -f /tmp/tmp_*.pdf
location=http://k18server2.intra.j-parc.jp/k18epics/epics/php

target=(
  make_acc_status_table.php
  make_separator_table.php
  make_magnet_table.php
  make_slit_table.php
  make_mppc_table.php
  make_gas_table.php
  "make_caenhv_table.php?board=Mod._A1832&desc=Neg._6kV_200uA&host=192.168.30.11&type=SY2527&crate=2&slot=0&maxch=12"
  "make_caenhv_table.php?board=Mod._A1535&desc=Pos._3.5kV_3mA&host=192.168.30.11&type=SY2527&crate=2&slot=2&maxch=24"
  "make_caenhv_table.php?board=Mod._A1832&desc=Neg._6kV_200uA&host=192.168.30.11&type=SY2527&crate=2&slot=6&maxch=12"
  "make_caenhv_table.php?board=Mod._A7435S&desc=Neg._3.5kV_3.5mA&host=192.168.30.12&type=SY1527&crate=3&slot=2&maxch=24"
  "make_caenhv_table.php?board=Mod._A1535&desc=Neg._3.5kV_3mA&host=192.168.30.12&type=SY1527&crate=3&slot=6&maxch=24"
  "make_caenhv_table.php?board=Mod._A1535&desc=Neg._3.5kV_3mA&host=192.168.30.12&type=SY1527&crate=3&slot=9&maxch=24"
  "make_caenhv_table.php?board=Mod._A7435S&desc=Neg._3.5kV_3.5mA&host=192.168.30.12&type=SY1527&crate=3&slot=13&maxch=24"
  # "make_caenhv_table.php?board=Mod._A1832&desc=Neg._6kV_200uA&host=192.168.30.11&type=SY2527&crate=2&slot=6&maxch=12"
  "make_caenhv_table.php?board=Mod._A7030D&desc=Neg._3kV_1mA&host=192.168.30.92&type=SY2527&crate=4&slot=0&maxch=12"
  make_air_table.php
  make_v895_table.php
  make_pps_status_table.php # 16
)

echo -e "\n${#target[@]} pages will be processed\n"

output=epics_`date +%Y%m%d_%H%M%S`.pdf

n=0
for t in ${target[@]}
do
  nn=`printf %02d $n`
  make_one_page "$location/$t" $nn &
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

# echo start convert

sleep 0.2
convert -append -density $density -colorspace RGB \
	/tmp/tmp_c00.pdf /tmp/tmp_c01.pdf \
	/tmp/tmp_c00-c01.pdf >$stdout 2>$stderr &

convert -append -density $density -colorspace RGB \
	/tmp/tmp_c03.pdf /tmp/tmp_c04.pdf \
	/tmp/tmp_c03-c04.pdf >$stdout 2>$stderr &

convert -append -density $density -colorspace RGB \
    	/tmp/tmp_c05.pdf /tmp/tmp_c06.pdf \
	/tmp/tmp_c05-c06.pdf >$stdout 2>$stderr &

convert -append -density $density -colorspace RGB \
    	/tmp/tmp_c13.pdf /tmp/tmp_c16.pdf \
	/tmp/tmp_c13-c16.pdf >$stdout 2>$stderr &

convert -append -density $density -colorspace RGB \
    	/tmp/tmp_c08.pdf /tmp/tmp_c14.pdf \
	/tmp/tmp_c08-c14.pdf >$stdout 2>$stderr &

# echo end convert

while true
do
  # echo waiting...
  sleep 0.2
  if [ ! -f /tmp/tmp_c00-c01.pdf ]; then continue; fi
  if [ ! -f /tmp/tmp_c03-c04.pdf ]; then continue; fi
  if [ ! -f /tmp/tmp_c05-c06.pdf ]; then continue; fi
  if [ ! -f /tmp/tmp_c13-c16.pdf ]; then continue; fi
  if [ ! -f /tmp/tmp_c08-c14.pdf ]; then continue; fi
  sleep 0.2
  break
done

sleep 1

margins="0 0"
pdfcrop --margins "$margins" /tmp/tmp_c00-c01.pdf /tmp/tmp_c00-c01.pdf \
	>$stdout 2>$stderr
pdfcrop --margins "$margins" /tmp/tmp_c03-c04.pdf /tmp/tmp_c03-c04.pdf \
	>$stdout 2>$stderr
pdfcrop --margins "$margins" /tmp/tmp_c05-c06.pdf /tmp/tmp_c05-c06.pdf \
	>$stdout 2>$stderr
pdfcrop --margins "$margins" /tmp/tmp_c13-c16.pdf /tmp/tmp_c13-c16.pdf \
	>$stdout 2>$stderr
pdfcrop --margins "$margins" /tmp/tmp_c08-c14.pdf /tmp/tmp_c08-c14.pdf \
	>$stdout 2>$stderr

# for pdf in c00-c01 c02
# do
#   rot=90
#   mogrify -rotate $rot -density $density -colorspace RGB \
# 	  /tmp/tmp_$pdf.pdf >$stdout 2>$stderr
# done

pdfunite  \
	/tmp/tmp_c00-c01.pdf \
	/tmp/tmp_c02.pdf \
	/tmp/tmp_c03-c04.pdf \
	/tmp/tmp_c05-c06.pdf \
	/tmp/tmp_c07.pdf \
	/tmp/tmp_c09.pdf \
	/tmp/tmp_c10.pdf \
	/tmp/tmp_c11.pdf \
	/tmp/tmp_c12.pdf \
	/tmp/tmp_c08-c14.pdf \
	/tmp/tmp_c13-c16.pdf \
	/tmp/tmp_c15.pdf \
	/tmp/tmp_out.pdf \
	>$stdout 2>$stderr

# end=tmp_c16_c17

# pdfnup --a4paper --no-landscape --nup 5x3 /tmp/$end-joined.pdf \
#        >$stdout 2>$stderr

pdfcrop --margins "5 5" /tmp/tmp_out.pdf \
       >$stdout 2>$stderr

#mv /tmp/tmp_out-crop.pdf /tmp/$output
echo
echo "Print /tmp/$output"
# lpr -o landscape -o number-up=16 -o fit-to-page /tmp/tmp_out-crop.pdf #$output
lpr -o landscape -o number-up=6 -o fit-to-page -o nopdfAutoRotate \
    /tmp/tmp_out-crop.pdf #$output
# # lpr -o fit-to-page $output
rm -f tmp_*.pdf # $output
