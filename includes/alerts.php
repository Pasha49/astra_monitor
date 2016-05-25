<?php
if (isset($channel_name_problem['name'])) {
    if (defined('API_KEY')) {alert_pushbullet($channel_name_problem['name'], "проблемы");}
}
else if (isset($channel_name_ok['name'])) {
    if (defined('API_KEY')) {alert_pushbullet($channel_name_ok['name'], "работает");}
}



function alert_pushbullet($alert_channel, $text) {
    $api_key = API_KEY;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.pushbullet.com/v2/pushes");
    curl_setopt($ch, CURLOPT_HEADER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, 'type=note&title='.$alert_channel.'&body='.$text.'');
    curl_setopt($ch, CURLOPT_USERPWD, $api_key);
    curl_exec($ch);
    curl_close($ch);
}


?>
