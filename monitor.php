<?php
require_once("includes/config.php");
require_once("includes/mysql.php");

$json_request = json_decode(file_get_contents('php://input'), true);

$query = new db_query();

foreach ($json_request as $input_info)
{
        $input_info['scrambled']=$input_info['scrambled']?'true':'false';
        $input_info['onair']=$input_info['onair']?'true':'false';

        $ret = $query->result("update input set
                                      scrambled = '".mysql_escape_string($input_info['scrambled'])."',
                                      cc_error = '".mysql_escape_string($input_info['cc_error'])."',
                                      pes_error = '".mysql_escape_string($input_info['pes_error'])."',
                                      bitrate = '".mysql_escape_string($input_info['bitrate'])."',
                                      onair = '".mysql_escape_string($input_info['onair'])."',
                                      last_update = now()
                                      where channel_id = '".mysql_escape_string($input_info['channel_id'])."'
                                      and input_id = '".mysql_escape_string($input_info['input_id'])."'");
}

?>

