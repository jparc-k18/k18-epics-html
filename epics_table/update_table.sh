#!/bin/sh

while true
do
    php ../php/make_magnet_table.php </dev/null > tmp1 &
    php ../php/make_separator_table.php </dev/null > tmp2 &
    php ../php/make_ge_water_table.php </dev/null > tmp3 &
    php ../php/make_ge_status_table.php </dev/null > tmp4 &
    php ../php/make_pwo_coolant_table.php </dev/null > tmp5 &
    
    sleep 10 &

    wait
  
    php ../php/make_update_time.php </dev/null > last_update.html
    cat tmp1 > magnet_table.html
    cat tmp2 > separator_table.html
    cat tmp3 > ge_water_table.html
    cat tmp4 > ge_status_table.html
    cat tmp5 > pwo_coolant_table.html
    
done