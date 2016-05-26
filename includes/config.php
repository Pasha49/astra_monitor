<?php

//Можно создать conf.php, в который поместить данные для авторизауии в базе, для более удобного обновления.
if (file_exists("conf.php")) {
    include_once("conf.php");
} else {
    //Параметры для подключения к базе
    define('SQL_HOST','localhost');
    define('SQL_DB','astra');
    define('SQL_USER','user');
    define('SQL_PASSWORD','pas');
}
    //Длина вывода input
    define('LEN_INPUT','25');

    //API_KEY для отправки уведомлений в pushbullet. Раскомментировать для отправки.
    //define('API_KEY','123123123qweqweqwe');

    //Названия для кастомизирования столбцов
    define('OPT_1','custom 1');
    define('OPT_2','custom 2');
    define('OPT_3','{opt 3}');
    define('OPT_4','{opt 4}');
    define('STR_1','{str 1}');

    //Язык для выбора шаблона
    define('LANG','ru');

    //Раскомментируйте и впишите сервер, если хотите получать уведомления.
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
              $data[$key] = rtrim(stripslashes($val));
          }
          $data['remote_ip'] = $_SERVER["REMOTE_ADDR"];
    }
    
?>