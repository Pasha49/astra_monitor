<?php

function reload_astra($astra_id)
{
    $query = new db_query();
    $astra = $query->assoc_array("select * from astra_instance where astra_id=".intval($astra_id));

    if (isset($astra['auth_api'])) {
        $astra['event_request'] = preg_replace('/http:\/\//', 'http://'.$astra['auth_api'].'@', $astra['event_request']);
    }
    post_json($astra['event_request'].'/control/');
}


function post_json($url)
{
    if (extension_loaded('curl')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "$url");
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '{"cmd":"restart"}');
        curl_exec($ch);
        curl_close($ch);
    }
    else{
        exec ("curl -X POST -d '{\"cmd\":\"restart\"}' '$url'");
    }
}

?>
