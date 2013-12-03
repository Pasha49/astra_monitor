<?php

  function plugin_channels_main() {
          global $data, $lang;
          
          $query = new db_query();
          $query->result("select channel.`name` as channel_name, astra_instance.name as astra_name, enable, event, input.*, dvb_input.*,  output.output_id  from channel
                                left join astra_instance using(astra_id)
                                left join output using(channel_id)
                                left join input on (channel.channel_id = input.channel_id and onair='true')
                                left join dvb_input using(dvb_input_id)");
          
          $num = 0;
          
          $channels = Array();
          $channels['list'] = '';
          
          while (is_array($channel = $query->fetch_assoc()))
          {
                  $num++;  
                  $channel['num'] = $num;
                  
                  if ($channel['bitrate'] < 100 ){
                      $channel['bitrate_bgcolor'] = '#FDD';
                  }else{
                      $channel['bitrate_bgcolor'] = $channel['bgcolor'];
                  }
                  $channel['bitrate'] = intval($channel['bitrate'])." kBit";

                  
                  if ($channel['onair'] == 'true')
                  {
                      $channel['onair_title'] = $lang[LANG]['Connected'];
                      $channel['onair_image'] = 'connect.png';
                      $channel['onair_bgcolor'] = $channel['bgcolor'];
                  }else{
                      $channel['onair_image'] = 'disconnect.png';
                      $channel['onair_bgcolor'] = 'yellow';
                      
                      if ($channel['scrambled'] == 'true' ) {
                          $channel['onair_title'] = $lang[LANG]['No channel on the satellite, or a wrong channel number'];
                      }else{
                          $channel['onair_title'] = $lang[LANG]['It is Not Working'];
                      }
                      
                  }
                  
                  
                  if ($channel['scrambled'] == 'true' )
                  {
                      $channel['scrambled_title'] .= $lang[LANG]['Encrypted'];
                      $channel['scrambled_image'] = 'lock.png';
                      $channel['scrambled_bgcolor'] = 'orange';
                  }else{
                      $channel['scrambled_title'] = $lang[LANG]['Unscrambled'];
                      $channel['scrambled_image'] = 'lock_unlock.png';
                      $channel['scrambled_bgcolor'] = $channel['bgcolor'];
                  }
                  
                  if ($channel['last_update_period'] > 30*60 )
                  {
                      $channel['last_update_bgcolor'] = 'red';
                  }else{
                      $channel['last_update_bgcolor'] = $channel['bgcolor'];
                  }
                  
                  
                  if ($channel['cc_error'] > 5 )
                  {
                      $channel['cc_error_bgcolor'] = '#C4DEFF';
                  }else{
                      $channel['cc_error_bgcolor'] = $channel['bgcolor'];
                  }
                  
                  
                  if ($channel['pes_error'] > 5 )
                  {
                      $channel['pes_error_bgcolor'] = '#C4DEFF';
                  }else{
                      $channel['pes_error_bgcolor'] = $channel['bgcolor'];
                  }
                  
                  htmlspecialchars_array($channel);
                  $channel['output'] = make_output_url($channel['output_id']);
                  $channel['input'] = make_input_url($channel['input_id']);
                                    
                  $channels['list'] .= template_parse('channels/channel.html',$channel);
          }
         
          $data['page'] = template_parse('channels/channels_list.html',$channels);
          
          $data['page'] .= "<script type='text/javascript'>
            window.setTimeout('location.reload()', ".(PAGE_RELOAD_TIME*1000).");
          </script>";
  }
  
  function plugin_channels_delete_channel() {
          global $data;
          
          $query = new db_query();
          if (intval($data['channel_id'])) $query->result("delete from channels where channel_id=".intval($data['channel_id']));
          header('Location: '.$_SERVER['PHP_SELF'].'?plugin=channels',true, 303);
          exit;
  }
  
  function plugin_channels_play_channel() {
          global $data;
          
          $query = new db_query();
          $channel = $query->assoc_array("select * from channel where channel_id=".intval($data['channel_id']));
          
          if(defined('UDPXY_HOST') || defined('UDPXY_HOSTONSERVER') )
          {
              //http://x.x.x.x:4050/udp/224.0.90.183:1234
              $host = defined('UDPXY_HOSTONSERVER')?$channel["server"]:UDPXY_HOST;
              $channel['output'] =  make_output_url(intval($data['channel_id']));
          }else{
              $channel['output'] =  make_output_url(intval($data['channel_id']));
          }

          echo template_parse("channels/player.html", $channel);
          exit;
  }
  
  
function make_input_url($input_id)
{
            
    $query = new db_query();
    $input_cfg = $query->assoc_array("select input.*, dvb_input.name from input
                                                 left join dvb_input using(dvb_input_id)
                                                 where input_id=".$input_id);
      
    switch ($input_cfg['type'])
    {
        case 'dvb':
            $input = 'dvb://dvb_'.$input_cfg['dvb_input_id']." (".$input_cfg['name'].")";
            break;
        case 'file':
        #file://path
            $input="file://".$input_cfg['path'];
            break;
        case 'udp':
        #udp://interface@address:port
            $input = 'udp://@'.$input_cfg['address'].':'.$input_cfg['port'];
            break;
        case 'http':
            #http://login:password@host:port/uri
            $input = $input_cfg['address'].':'.$input_cfg['port'];
            if( $input_cfg['path'][0]=='/' ) $input_cfg['path'] = substr($input_cfg['path'],1);
            $input = 'http://'.$input.'/'.$input_cfg['path'];
            break;
    }
    return $input;
}

function make_output_url($output_id){
      
      $query = new db_query();
      $output_cfg = $query->assoc_array("select * from output
                                                  where output_id=".$output_id);
      
      switch ($output_cfg['type'])
            {
                case 'udp':
                    $output = $output_cfg['address'].':'.$output_cfg['port'];

                    if ($output_cfg['rtp'] == 'true')
                    {
                        $output = 'rtp://@'.$output;    
                        $separator = '&';
                    }else{
                        $output = 'udp://@'.$output;    
                        $separator = '&';
                    }
                    break;
                case 'file':
                    $output = 'file://'.$output_cfg['path'];
                    break;
                case 'http:':
                    $output = $output_cfg['address'].':'.$output_cfg['port'];
                    if( $output_cfg['path'][0]=='/' ) $output_cfg['path'] = substr($output_cfg['path'],1 );
                    $output = 'http://'.$output.'/'.$output_cfg['path'];
                    break;
            }
            return $output;
  }
  
  
?>
