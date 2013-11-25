<?php
	define('SQL_HOST','iptv.server.my');
	define('SQL_DB','tv_monitor');
	define('SQL_USER','tv_monitor_user');
	define('SQL_PASSWORD','tv_monitor_password');

    //
    define('LANG','en');
	//Рсккомментируйте и впишите сервер, если хотите получать уведомления.
    //define('XMPPLOGIN','iptv@server.my'); // Имя пользователя
    define('XMPPPASS','iptvpass'); // пароль
    define('XMPPDOMAIN','server.my');   // имя домена  
    define('XMPPHOST','xmpp.server.my');   //  сервер для подключения  
    define('XMPPPORT','5222');   // порт
    define('XMPPALERTJID','your_jid@server.my'); // адрес назначения куда слать уведомления

    //Смс через через devinotele.com (в php необходима поддержка soap):
    //define('DEVINO_LOGIN','devinologin'); // логин для devinotele.com
    define('DEVINO_PASSWORD','devinopassword'); // пароль для devinotele.com
    define('DEVINO_FROM','IPTVMONITOR'); // Отправитель sms
    define('DEVINO_PHONE','+74957777777'); // Куда отправлять
    //Колическтво строк, хранящихся в логе
    define('LOG_LINES',300);
    
    define('PAGE_RELOAD_TIME',60);//время автообновления страниц, секунды
    
    //Поддержка udpxy для плеера
    //define('UDPXY_HOST','iptv2.server.my');
    //define('UDPXY_HOSTONSERVER',true);
    define('UDPXY_PORT','4050');
    
	setlocale (LC_ALL,'ru_RU.UTF-8');

//-------System
	$path_parts = pathinfo($_SERVER['SCRIPT_FILENAME']);
	define('SCRIPT_DIR',$path_parts["dirname"]);
	$path_parts = pathinfo($_SERVER["PHP_SELF"]);

	$path_parts["dirname"]=='/'?'':$path_parts["dirname"];
	define('SCRIPT_WEBDIR',$path_parts["dirname"]);
	unset ($path_parts);

	$data=Array();
    read_request($data);
	
    function read_request(&$data) {
          
          foreach ($_REQUEST as $key => $val)
          {
              $data[$key] = trim(stripslashes($val));
          }
          $data['remote_ip'] = $_SERVER["REMOTE_ADDR"];
    }
    
    
?>