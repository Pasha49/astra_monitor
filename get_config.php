<?php
    require_once("includes/config.php");
    require_once("includes/utils.php");
    require_once("includes/mysql.php");

    $config_request = new db_query();
    
    $cfg_data=$config_request->assoc_array("select * from astra_instance
                                                     where astra_id='".intval($data['astra_id'])."'");

    if(!$cfg_data['control_server_addr'])
    {
        $cfg_data['control_server_addr'] = '0.0.0.0';
    }

    if($cfg_data['control_server_port'])
    {
        $config['control_server'] = 'http://'.$cfg_data['control_server_addr'].':'.$cfg_data['control_server_port'];
    }

    if($cfg_data['event_request'])
    {
        $config['event_request'] = $cfg_data['event_request'];
    } 

    if($cfg_data['event_request_interval'])
    {
        $config['event_request_interval'] = $cfg_data['event_request_interval'];
    }

    
    $config_request->result("select * from config
                                      where astra_id='".intval($data['astra_id'])."'");
    while(is_array($cfg_data=$config_request->fetch_assoc()))
    {
        $config[$cfg_data['name']] = $cfg_data['value'];
    }
    
    //echo json_encode($config, JSON_PRETTY_PRINT | JSON_FORCE_OBJECT);
    
    $config_request->result("select dvb_input.* from channel
                                    left join input using(channel_id)
                                    left join dvb_input using(dvb_input_id)
                                    where input.type='dvb' and astra_id='".intval($data['astra_id'])."'
                                    group by dvb_input_id");
    
    while(is_array($cfg_data=$config_request->fetch_assoc()))
    {
            unset($dvb);
            $dvb['id'] = 'dvb_'.$cfg_data['dvb_input_id'];
            $dvb['adapter'] = $cfg_data['adapter'];
            if ($cfg_data['device']) $dvb['device'] = $cfg_data['device'];
            $dvb['type'] = $cfg_data['type'];
            if ($cfg_data['mac']) $dvb['mac'] = $cfg_data['mac'];
            if ($cfg_data['budget'] == 'true' ) $dvb['budget'] = $cfg_data['budget'];
            if ($cfg_data['modulation'] ) $dvb['modulation'] = $cfg_data['modulation'];
            if ($cfg_data['fec'] ) $dvb['fec'] = $cfg_data['fec'];
            switch ($cfg_data['type'])
            {
                case 'S':
                    $dvb['tp'] = $cfg_data['frequency'].':'.$cfg_data['polarization'].':'.$cfg_data['symbolrate'];
                    $dvb['lnb'] = $cfg_data['lof1'].':'.$cfg_data['lof2'].':'.$cfg_data['slof'];
                    if($cfg_data['lnb_sharing'] == 'true') $dvb['lnb_sharing'] = 'true';
                    if($cfg_data['tone'] == 'true') $dvb['tone'] = 'true';
                    if($cfg_data['diseqc'] ) $dvb['diseqc'] = $cfg_data['diseqc'];
                    break;
                case 'S2':
                    $dvb['tp'] = $cfg_data['frequency'].':'.$cfg_data['polarization'].':'.$cfg_data['symbolrate'];
                    $dvb['lnb'] = $cfg_data['lof1'].':'.$cfg_data['lof2'].':'.$cfg_data['slof'];
                    if($cfg_data['lnb_sharing'] == 'true') $dvb['lnb_sharing'] = 'true';
                    if($cfg_data['tone'] == 'true') $dvb['tone'] = 'true';
                    if($cfg_data['diseqc'] ) $dvb['diseqc'] = $cfg_data['diseqc'];
                    if($cfg_data['rolloff'] ) $dvb['rolloff'] = $cfg_data['rolloff'];
                    break;
                case 'T':
                    $dvb['frequency'] = $cfg_data['frequency'];
                    if($cfg_data['bandwidth'] ) $dvb['bandwidth'] = $cfg_data['bandwidth'];
                    if($cfg_data['guardinterval'] ) $dvb['guardinterval'] = $cfg_data['guardinterval'];
                    if($cfg_data['transmitmode'] ) $dvb['transmitmode'] = $cfg_data['transmitmode'];
                    if($cfg_data['hierarchy'] ) $dvb['hierarchy'] = $cfg_data['hierarchy'];
                    break;
                case 'T2':
                    $dvb['frequency'] = $cfg_data['frequency'];
                    if($cfg_data['bandwidth'] ) $dvb['bandwidth'] = $cfg_data['bandwidth'];
                    if($cfg_data['guardinterval'] ) $dvb['guardinterval'] = $cfg_data['guardinterval'];
                    if($cfg_data['transmitmode'] ) $dvb['transmitmode'] = $cfg_data['transmitmode'];
                    if($cfg_data['hierarchy'] ) $dvb['hierarchy'] = $cfg_data['hierarchy'];
                    break;
                case 'C':
                     $dvb['frequency'] = $cfg_data['frequency'];
                     $dvb['symbolrate'] = $cfg_data['symbolrate'];
                    break;
                case 'ASI':
                    break;
                default:
                    break;
            }
            $config['dvb_tune'][]=$dvb;
    }
    
     $config_request->result("select newcamd.* from channel
                                     left join input using(channel_id)
                                     left join newcamd using(newcamd_id)
                                     where input.cam='newcamd' and astra_id='".intval($data['astra_id'])."'");
    
    while(is_array($cfg_data=$config_request->fetch_assoc()))
    {
            unset($cam);
            $cam['id'] = 'cam_'.$cfg_data['newcamd_id'];
            $cam['name'] = $cfg_data['name'];
            $cam['host'] = $cfg_data['host'];
            $cam['port'] = $cfg_data['port'];
            $cam['user'] = $cfg_data['user'];
            $cam['pass'] = $cfg_data['pass'];
            $cam['key'] = $cfg_data['key'];
            if ($cfg_data['timeout']) $cam['timeout'] = $cfg_data['timeout'];
            if ($cfg_data['disable_emm'] == 'true') $cam['disable_emm'] = $cfg_data['disable_emm'];

            $config['newcamd'][]=$cam;
    }
    
    $config_request->result("select channel_id as id, name, event, enable from channel
                                    where astra_id='".intval($data['astra_id'])."'");
    
    $io_request = new db_query();
    $filter_request = new db_query();
    $mixaudio_request = new db_query();

    while(is_array($cfg_data=$config_request->fetch_assoc()))
    {
        $channel=$cfg_data;
        
        $io_request->result("select input.*, dvb_input.no_sdt, dvb_input.no_eit
                                      from input left join dvb_input using(dvb_input_id)
                                      where channel_id=".$cfg_data['id'].
                                      ' order by priority');
        //INPUT
        $separator = '#';
        while(is_array($input_cfg=$io_request->fetch_assoc()))
        {
            switch ($input_cfg['type'])
            {
                case 'dvb':
                    $input = 'dvb://dvb_'.$input_cfg['dvb_input_id'];
                    if ($input_cfg['no_sdt'] == 'true')
                    {
                        $input = $input.$separator.'no_sdt';
                        $separator = '&';
                    }
                    if ($input_cfg['no_eit'] == 'true')
                    {
                        $input = $input.$separator.'no_eit';
                        $separator = '&';
                    }
                    break;
                case 'file':
                #file://path
                    $input="file://".$input_cfg['path'];
                    if ($input_cfg['loop'] == 'true')
                    {
                        $input = $input.$separator.'lock';
                        $separator = '&';
                    }
                    if ($input_cfg['lock'])
                    {
                        $input = $input.$separator.'lock='.$input_cfg['lock'];
                        $separator = '&';
                    }
                    break;
                case 'udp':
                #udp://interface@address:port
                    $input = $input_cfg['address'].':'.$input_cfg['port'];
                    if ($input_cfg['interface'])
                    {
                        $input = $input_cfg['interface'].'@'.$input;
                    }
                    if ($input_cfg['renew'])
                    {
                        $input = $input.$separator.'renew='.$input_cfg['renew'];
                        $separator = '&';
                    }
                    if ($input_cfg['socket_size'])
                    {
                        $input = $input.$separator.'socket_size='.$input_cfg['socket_size'];
                        $separator = '&';
                    }
                    $input = 'udp://'.$input;
                    break;
                case 'http':
                    #http://login:password@host:port/uri
                    $input = $input_cfg['address'].':'.$input_cfg['port'];
                    if ($input_cfg['login'] && $input_cfg['password'])
                    {
                        $input = $input_cfg['login'].':'.$input_cfg['password'].'@'.$input;
                    }
                    if( $input_cfg['path'][0]=='/' ) $input_cfg['path'] = substr($input_cfg['path'],1);
                    $input = 'http://'.$input.'/'.$input_cfg['path'];
                    break;
            }
            $input = $input.$separator.'pnr='.$input_cfg['pnr'];
            $separator = '&';
            if($input_cfg['set_pnr']){
                $input = $input.$separator.'set_pnr='.$input_cfg['set_pnr'];
            }
            if($input_cfg['biss'] && $input_cfg['cam'] == 'biss') {
                $input = $input.$separator.'biss='.$input_cfg['biss'];
            }
            if($input_cfg['cam'] == 'hardware') {
                $input = $input.$separator.'cam';
            }
            if($input_cfg['newcamd_id'] && $input_cfg['cam'] == 'newcamd' ) {
                $input = $input.$separator.'cam=cam_'.$input_cfg['newcamd_id'];
                if ($input_cfg['cas_data'])
                {
                    $input = $input.$separator.'cas_data='.$input_cfg['cas_data'];
                }
            }

            $filter_request->result("select * from filter where input_id=".$input_cfg['input_id']);
            $filter='';
            while (is_array($filter_cfg=$filter_request->fetch_assoc()))
            {
                $filter[]=$filter_cfg['pid'];
            }
            if (is_array($filter))
            {
               $filter = implode(',',$filter);
               $input=$input.$separator.'filter='.$filter;
            }
            $input=$input.$separator.'id='.$input_cfg['input_id'];
            
            $channel['input'][] = $input;
        }
        
        $io_request->result("select * from map
                                      where channel_id=".$cfg_data['id']);
        $map='';
        while(is_array($map_cfg = $io_request->fetch_assoc()))
        {
            $map[] = $map_cfg['input_pid'].'='.$map_cfg['output_pid'];
        }
        if (is_array($map)) $channel['map'] = $map;
        
                //OUTPUT
        $io_request->result("select * from output
                                      where channel_id=".$cfg_data['id']);

        $separator = '#';
        while(is_array($output_cfg=$io_request->fetch_assoc()))
        {
            switch ($output_cfg['type'])
            {
                case 'udp':
                    $output = $output_cfg['address'].':'.$output_cfg['port'];
                    if ($output_cfg['interface'])
                    {
                        $output = $output_cfg['interface'].'@'.$output;
                    }
                    if ($output_cfg['rtp'] == 'true')
                    {
                        $output = $output.$separator.'rtp';
                        $separator = '&';
                    }
                    if ($output_cfg['socket_size'])
                    {
                        $output = $output.$separator.'socket_size='.$output_cfg['socket_size'];
                        $separator = '&';
                    }
                    $output = 'udp://'.$output;
                    break;
                case 'file':
                    $output = 'file://'.$output_cfg['path'];
                    if ($output_cfg['m2ts'] == 'true')
                    {
                        $output = $output.$separator.'m2ts';
                        $separator = '&';
                    }
                    break;
                case 'http:':
                    $output = $output_cfg['address'].':'.$output_cfg['port'];
                    
                    if ($output_cfg['buffer_size'])
                    {
                        $output = $output.$separator.'buffer_size='.$output_cfg['buffer_size'];
                        $separator = '&';
                    }
                    
                    if ($output_cfg['buffer_fill'])
                    {
                        $output = $output.$separator.'buffer_fill='.$output_cfg['buffer_fill'];
                        $separator = '&';
                    }
                    
                    if ($output_cfg['buffer_prefill'])
                    {
                        $output = $output.$separator.'buffer_prefill='.$output_cfg['buffer_prefill'];
                        $separator = '&';
                    }
                    
                    if( $output_cfg['path'][0]=='/' ) $output_cfg['path'] = substr($output_cfg['path'],1 );
                    $output = 'http://'.$output.'/'.$output_cfg['path'];
                    break;
            }
            
            
            $mixaudio_request->result("select * from mixaudio where output_id='".$output_cfg['output_id']."'");
            $mixaudio='';
            while (is_array($mixaudio_cfg=$mixaudio_request->fetch_assoc()))
            {
                $mixaudio[]='mixaudio='.$mixaudio_cfg['pid'].'/'.$mixaudio_cfg['mode'];
            }
            if (is_array($mixaudio))
            {
               $mixaudio = implode('&',$mixaudio);
               $output=$output.$separator.$mixaudio;
            }
            
            if($output_cfg['biss']) {
                $output = $output.$separator.'biss='.$output_cfg['biss'];
            }
                
            if($output_cfg['sync'] == 'true') {
                $output = $output.$separator.'sync';
            }
            $channel['output'][] = $output;
        }
        
        $config['make_channel'][] = $channel;        
        
    }
    //echo array_to_json($config);
    echo json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

?>

