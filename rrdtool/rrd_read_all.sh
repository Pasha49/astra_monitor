#!/bin/bash
my_user="user"
my_pass="pas"
my_db="astra"
rrd_update_path="/var/www/astra_monitor/rrdtool"
result=`mysql -u$my_user -p$my_pass $my_db -e "select dvb_input_id as '' from dvb_input;"`
for i in ${result[@]}
    do `$rrd_update_path/rrd_update.sh $i > /dev/null`
done
