<?php
  function plugin_adapters_main() {
          global $data;
          
          $query = new db_query();
          $query->result("select * from dvb_input");
          
          $num = 0;
          
          $adapters = Array();
          $adapters['list'] = '';
          
          while (is_array($adapter = $query->fetch_assoc()))
          {
              $num++;  
              $adapter['num'] = $num;
              
              htmlspecialchars_array($adapter);
              
              $adapters['list'] .= template_parse('adapters/adapter.html',$adapter);
          }
          
          $data['page'] = template_parse('adapters/adapters_list.html',$adapters);
  }
  
  function plugin_adapters_delete_adapter() {
          global $data;
          
          $query = new db_query();
          $query->result("delete from adapters where adapter_id=".intval($data['adapter_id']));
          header('Location: '.$_SERVER['PHP_SELF '].'?plugin=adapters',true, 303);
          exit;
  }
  
  function plugin_adapters_add_adapter() {
          global $data;
          
          $query = new db_query();
          $query->result("insert into adapters set adapter = '".mysql_escape_string($data['adapter'])."',
                                                password = '".mysql_escape_string($data['password'])."'");
          header('Location: '.$_SERVER['PHP_SELF '].'?plugin=adapters',true, 303);
          exit;
  }
  
  function plugin_adapters_edit_adapter() {
          global $data;
          if(intval($data['adapter_id']))         
          {
              $query = new db_query();
              $query->result("update adapters set adapter = '".mysql_escape_string($data['adapter'])."',
                                               password = '".mysql_escape_string($data['password'])."'
                                               where adapter_id=".intval($data['adapter_id']));
          }
          header('Location: '.$_SERVER['PHP_SELF '].'?plugin=adapters',true, 303);
          exit;
  }
  
  
  
?>
