<?php
  function plugin_adapters_main() {
          global $data;
          
          $query = new db_query();
          $query->result("select dvb_input.*, input_id
                                 from dvb_input left join input on dvb_input.dvb_input_id = input.dvb_input_id and input.type='dvb' group by dvb_input_id");
          
          $num = 0;
          
          $adapters = Array();
          $adapters['list'] = '';
          
          while (is_array($adapter = $query->fetch_assoc()))
          {
              $num++;  
              $adapter['num'] = $num;
              $adapter['delete_display'] = $adapter['input_id']?'display: none':'';
              htmlspecialchars_array($adapter);
              
              $adapters['list'] .= template_parse('adapters/adapter.html',$adapter);
          }
          
          $data['page'] = template_parse('adapters/adapters_list.html',$adapters);
  }
  
  function plugin_adapters_delete_adapter() {
          global $data;
          
          $query = new db_query();
          
          
          if (!is_array($query->assoc_array("select intput_id from input
                                                    where type='dvb' and dvb_input_id=".intval($data['dvb_input_id']))))
          {
                $query->result("delete from dvb_input where dvb_input_id=".intval($data['dvb_input_id']));    
          }
          
          header('Location: '.$_SERVER['PHP_SELF '].'?plugin=adapters',true, 303);
          exit;
  }
  
  function plugin_adapters_add_adapter() {
          global $data;
          
          $query = new db_query();
          
          $data['lnb_sharing']=isset($data['lnb_sharing'])?'true':'false';
          $data['tone']=isset($data['tone'])?'true':'false';
          $data['budget']=isset($data['budget'])?'true':'false';
          $data['no_sdt']=isset($data['no_sdt'])?'true':'false';
          $data['no_eit']=isset($data['no_eit'])?'true':'false';
          
          switch ($data['type']) {
              case 'S':
                $query->result("insert into dvb_input set name = '".mysql_escape_string($data['name'])."',
                                       type = 'S',
                                       adapter = '".intval($data['adapter'])."',
                                       device = '".intval($data['device'])."',
                                       mac = '".mysql_escape_string($data['mac'])."',
                                       budget = '".mysql_escape_string($data['budget'])."',
                                       no_sdt = '".mysql_escape_string($data['no_sdt'])."',
                                       no_eit = '".mysql_escape_string($data['no_eit'])."',
                                       modulation = '".mysql_escape_string($data['modulation'])."',
                                       fec = '".mysql_escape_string($data['fec'])."',
                                       frequency = '".intval($data['frequency'])."',
                                       polarization = '".mysql_escape_string($data['polarization'])."',
                                       symbolrate = '".intval($data['symbolrate'])."',
                                       lof1 = '".intval($data['lof1'])."',
                                       lof2 = '".intval($data['lof2'])."',
                                       slof = '".intval($data['slof'])."',
                                       lnb_sharing = '".mysql_escape_string($data['lnb_sharing'])."',
                                       tone = '".mysql_escape_string($data['tone'])."',
                                       diseqc = '".intval($data['diseqc'])."'");
                break;
              case 'S2':
                   $query->result("insert into dvb_input set name = '".mysql_escape_string($data['name'])."',
                                       type = 'S2',
                                       adapter = '".intval($data['adapter'])."',
                                       device = '".intval($data['device'])."',
                                       mac = '".mysql_escape_string($data['mac'])."',
                                       budget = '".mysql_escape_string($data['budget'])."',
                                       modulation = '".mysql_escape_string($data['modulation'])."',
                                       fec = '".mysql_escape_string($data['fec'])."',
                                       frequency = '".intval($data['frequency'])."',
                                       polarization = '".mysql_escape_string($data['polarization'])."',
                                       symbolrate = '".intval($data['symbolrate'])."',
                                       lof1 = '".intval($data['lof1'])."',
                                       lof2 = '".intval($data['lof2'])."',
                                       slof = '".intval($data['slof'])."',
                                       lnb_sharing = '".mysql_escape_string($data['lnb_sharing'])."',
                                       tone = '".mysql_escape_string($data['tone'])."',
                                       no_sdt = '".mysql_escape_string($data['no_sdt'])."',
                                       no_eit = '".mysql_escape_string($data['no_eit'])."',
                                       diseqc = '".intval($data['diseqc'])."',
                                       rolloff = '".mysql_escape_string($data['rolloff'])."'");
                break;
              case 'T':
                   $query->result("insert into dvb_input set name = '".mysql_escape_string($data['name'])."',
                                       type = 'T',
                                       adapter = '".intval($data['adapter'])."',
                                       device = '".intval($data['device'])."',
                                       mac = '".mysql_escape_string($data['mac'])."',
                                       budget = '".mysql_escape_string($data['budget'])."',
                                       no_sdt = '".mysql_escape_string($data['no_sdt'])."',
                                       no_eit = '".mysql_escape_string($data['no_eit'])."',
                                       modulation = '".mysql_escape_string($data['modulation'])."',
                                       fec = '".mysql_escape_string($data['fec'])."',
                                       frequency = '".intval($data['frequency'])."',
                                       bandwidth = '".mysql_escape_string($data['bandwidth'])."',
                                       guardinterval = '".mysql_escape_string($data['guardinterval'])."',
                                       transmitmode = '".mysql_escape_string($data['transmitmode'])."',
                                       hierarchy = '".mysql_escape_string($data['hierarchy'])."'");
                break;
              case 'T2':
                   $query->result("insert into dvb_input set name = '".mysql_escape_string($data['name'])."',
                                       type = 'T2',
                                       adapter = '".intval($data['adapter'])."',
                                       device = '".intval($data['device'])."',
                                       mac = '".mysql_escape_string($data['mac'])."',
                                       budget = '".mysql_escape_string($data['budget'])."',
                                       no_sdt = '".mysql_escape_string($data['no_sdt'])."',
                                       no_eit = '".mysql_escape_string($data['no_eit'])."',
                                       modulation = '".mysql_escape_string($data['modulation'])."',
                                       fec = '".mysql_escape_string($data['fec'])."',
                                       frequency = '".intval($data['frequency'])."',
                                       bandwidth = '".mysql_escape_string($data['bandwidth'])."',
                                       guardinterval = '".mysql_escape_string($data['guardinterval'])."',
                                       transmitmode = '".mysql_escape_string($data['transmitmode'])."',
                                       hierarchy = '".mysql_escape_string($data['hierarchy'])."'");

                break;
              case "C":
                   $query->result("insert into dvb_input set name = '".mysql_escape_string($data['name'])."',
                                       type = 'C',
                                       adapter = '".intval($data['adapter'])."',
                                       device = '".intval($data['device'])."',
                                       mac = '".mysql_escape_string($data['mac'])."',
                                       budget = '".mysql_escape_string($data['budget'])."',
                                       no_sdt = '".mysql_escape_string($data['no_sdt'])."',
                                       no_eit = '".mysql_escape_string($data['no_eit'])."',
                                       modulation = '".mysql_escape_string($data['modulation'])."',
                                       fec = '".mysql_escape_string($data['fec'])."',
                                       frequency = '".intval($data['frequency'])."',
                                       symbolrate = '".intval($data['symbolrate'])."'");

                break;
              case 'ASI':
                $query->result("insert into dvb_input set name = '".mysql_escape_string($data['name'])."',
                                      type = 'ASI',
                                      adapter = '".intval($data['adapter'])."',
                                      device = '".intval($data['device']).",
                                      budget = '".mysql_escape_string($data['budget'])."',
                                      no_sdt = '".mysql_escape_string($data['no_sdt'])."',
                                      no_eit = '".mysql_escape_string($data['no_eit'])."'");
                
                break;
          }
          
          header('Location: '.$_SERVER['PHP_SELF '].'?plugin=adapters',true, 303);
          exit;
  }
  
  function plugin_adapters_edit_adapter() {
          global $data;
          
          if(intval($data['dvb_input_id']))         
          {
              $data['lnb_sharing']=isset($data['lnb_sharing'])?'true':'false';
              $data['tone']=isset($data['tone'])?'true':'false';
              $data['budget']=isset($data['budget'])?'true':'false';
              $query = new db_query();
              
              switch ($data['type']) {
                  case 'S':
                    $query->result("update dvb_input set name = '".mysql_escape_string($data['name'])."',
                                           type = 'S',
                                           adapter = '".intval($data['adapter'])."',
                                           device = '".intval($data['device'])."',
                                           mac = '".mysql_escape_string($data['mac'])."',
                                           budget = '".mysql_escape_string($data['budget'])."',
                                           modulation = '".mysql_escape_string($data['modulation'])."',
                                           fec = '".mysql_escape_string($data['fec'])."',
                                           frequency = '".intval($data['frequency'])."',
                                           polarization = '".mysql_escape_string($data['polarization'])."',
                                           symbolrate = '".intval($data['symbolrate'])."',
                                           lof1 = '".intval($data['lof1'])."',
                                           lof2 = '".intval($data['lof2'])."',
                                           slof = '".intval($data['slof'])."',
                                           lnb_sharing = '".mysql_escape_string($data['lnb_sharing'])."',
                                           tone = '".mysql_escape_string($data['tone'])."',
                                           diseqc = '".intval($data['diseqc'])."' where dvb_input_id=".intval($data['dvb_input_id']));
                    break;
                  case 'S2':
                       $query->result("update dvb_input set name = '".mysql_escape_string($data['name'])."',
                                           type = 'S2',
                                           adapter = '".intval($data['adapter'])."',
                                           device = '".intval($data['device'])."',
                                           mac = '".mysql_escape_string($data['mac'])."',
                                           budget = '".mysql_escape_string($data['budget'])."',
                                           modulation = '".mysql_escape_string($data['modulation'])."',
                                           fec = '".mysql_escape_string($data['fec'])."',
                                           frequency = '".intval($data['frequency'])."',
                                           polarization = '".mysql_escape_string($data['polarization'])."',
                                           symbolrate = '".intval($data['symbolrate'])."',
                                           lof1 = '".intval($data['lof1'])."',
                                           lof2 = '".intval($data['lof2'])."',
                                           slof = '".intval($data['slof'])."',
                                           lnb_sharing = '".mysql_escape_string($data['lnb_sharing'])."',
                                           tone = '".mysql_escape_string($data['tone'])."',
                                           diseqc = '".intval($data['diseqc'])."',
                                           rolloff = '".mysql_escape_string($data['rolloff'])."' where dvb_input_id=".intval($data['dvb_input_id']));
                    break;
                  case 'T':
                       $query->result("update dvb_input set name = '".mysql_escape_string($data['name'])."',
                                           type = 'T',
                                           adapter = '".intval($data['adapter'])."',
                                           device = '".intval($data['device'])."',
                                           mac = '".mysql_escape_string($data['mac'])."',
                                           budget = '".mysql_escape_string($data['budget'])."',
                                           modulation = '".mysql_escape_string($data['modulation'])."',
                                           fec = '".mysql_escape_string($data['fec'])."',
                                           frequency = '".intval($data['frequency'])."',
                                           bandwidth = '".mysql_escape_string($data['bandwidth'])."',
                                           guardinterval = '".mysql_escape_string($data['guardinterval'])."',
                                           transmitmode = '".mysql_escape_string($data['transmitmode'])."',
                                           hierarchy = '".mysql_escape_string($data['hierarchy'])."' where dvb_input_id=".intval($data['dvb_input_id']));
                    break;
                  case 'T2':
                       $query->result("update dvb_input set name = '".mysql_escape_string($data['name'])."',
                                           type = 'T2',
                                           adapter = '".intval($data['adapter'])."',
                                           device = '".intval($data['device'])."',
                                           mac = '".mysql_escape_string($data['mac'])."',
                                           budget = '".mysql_escape_string($data['budget'])."',
                                           modulation = '".mysql_escape_string($data['modulation'])."',
                                           fec = '".mysql_escape_string($data['fec'])."',
                                           frequency = '".intval($data['frequency'])."',
                                           bandwidth = '".mysql_escape_string($data['bandwidth'])."',
                                           guardinterval = '".mysql_escape_string($data['guardinterval'])."',
                                           transmitmode = '".mysql_escape_string($data['transmitmode'])."',
                                           hierarchy = '".mysql_escape_string($data['hierarchy'])."' where dvb_input_id=".intval($data['dvb_input_id']));

                    break;
                  case "C":
                       $query->result("update dvb_input set name = '".mysql_escape_string($data['name'])."',
                                           type = 'C',
                                           adapter = '".intval($data['adapter'])."',
                                           device = '".intval($data['device'])."',
                                           mac = '".mysql_escape_string($data['mac'])."',
                                           budget = '".mysql_escape_string($data['budget'])."',
                                           modulation = '".mysql_escape_string($data['modulation'])."',
                                           fec = '".mysql_escape_string($data['fec'])."',
                                           frequency = '".intval($data['frequency'])."',
                                           symbolrate = '".intval($data['symbolrate'])."' where dvb_input_id=".intval($data['dvb_input_id']));

                    break;
                  case 'ASI':
                    $query->result("update dvb_input set name = '".mysql_escape_string($data['name'])."',
                                          type = 'ASI',
                                          adapter = '".intval($data['adapter'])."',
                                          device = '".intval($data['device']).",
                                          budget = '".mysql_escape_string($data['budget'])."' where dvb_input_id=".intval($data['dvb_input_id']));
                    
                    break;
              }

              
          }
          header('Location: '.$_SERVER['PHP_SELF '].'?plugin=adapters',true, 303);
          exit;
  }
  
  
  function plugin_adapters_get_adapter_params() {
          global $data;
          
          $query = new db_query();
          //$ret='alert('.intval($data['dvb_input_id']).');';
          
          $adapter = $query->assoc_array("select * from dvb_input where dvb_input_id=".intval($data['dvb_input_id']));
          
          if(is_array($adapter))
          {
              foreach($adapter as $key => $value )
              {
                  if($value=='true' || $value=='false')
                  {
                      if ($value == 'true') {
                          $ret.="\$('#adapter-edit-form #".$key."').attr('checked', 'checked');\n";    
                      }else{
                          $ret.="\$('#adapter-edit-form #".$key."').removeAttr('checked');\n";    
                      }
                  }else{
                      $ret.="\$('#adapter-edit-form #".$key."').val('".$value."');\n";    
                  }
                  //$ret.='alert("'.$key.'");';
              }
          }
          echo $ret;
          exit;
  }
  
  
?>
