<?php

require_once "../config.php";

if(!isset($_GET['page'])){
    include ROOTH_PATH."/view/index.php";
}elseif(in_array($_GET['page'],PUBLIC_PAGES)){
 include  ROOTH_PATH."/view/".$_GET['page'].".php";
}
else{
    //appel de l'erreur 404
  include  ROOTH_PATH."/view/404.php";
}

