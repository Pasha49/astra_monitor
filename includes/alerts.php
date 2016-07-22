<?php
if (isset($channel_name_problem['name'])) {
    if (defined('API_KEY')) {alert_pushbullet($channel_name_problem['name'], $channel_name_problem['astraname'], "проблемы");}
}
else if (isset($channel_name_ok['name'])) {
    if (defined('API_KEY')) {alert_pushbullet($channel_name_ok['name'], $channel_name_ok['astraname'], "работает");}
}

if (isset($channel_name_problem['name'])) {
    if (defined('TELEGRAM')) {alert_telegram($channel_name_problem['name'], $channel_name_problem['astraname'], "проблемы", "\xE2\x9D\x97");}
}
else if (isset($channel_name_ok['name'])) {
    if (defined('TELEGRAM')) {alert_telegram($channel_name_ok['name'], $channel_name_ok['astraname'], "работает", "\xE2\x9C\x85");}
}



function alert_pushbullet($alert_channel, $alert_astra, $text) {
$api_array = explode(" ", API_KEY);
    foreach($api_array as $api_ar_k=>$api_key) {
        if (extension_loaded('curl')) {
            //$api_key = API_KEY;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.pushbullet.com/v2/pushes");
            curl_setopt($ch, CURLOPT_HEADER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_POSTFIELDS, 'type=note&title='.$alert_channel.': '.$text.'&body='.$alert_astra.'');
            curl_setopt($ch, CURLOPT_USERPWD, $api_key);
            curl_exec($ch);
            curl_close($ch);
        }
        else{
            exec ("curl https://api.pushbullet.com/v2/pushes -u '$api_key': -d type=note -d title='$alert_channel $text' -d body='$alert_astra' -X POST --max-time 5");
        }
    }
}

function alert_telegram($alert_channel, $alert_astra, $text, $smile) {
    exec ("includes/telegam/send.py '$smile' '$alert_channel' '($alert_astra)' '$text'");
}

?>
