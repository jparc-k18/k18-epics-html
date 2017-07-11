#!/bin/sh

\cp -fv Template_side_menu.php side_menu.php

i=30
while read line
do
    if [ -z "$line" ]; then
	continue
    fi
    ini=`echo $line | cut -c 1`
    if [ "$ini" = '#' ]; then
	continue
    fi
    channel=`echo $line | tr ':' '_'`

    \cp -fv Template.php $channel.php
    sed -i -e "s/Template/$channel/g" $channel.php
    sed -i -e "${i}i \ \ \ \ <li><a href=\"$channel.php\">$channel</a></li>" side_menu.php
    i=`expr $i + 1`
done < channel_list.txt