<?php
require_once dirname(__DIR__, 2) . "/src/init.php";

use Core\Utils;

// plaintext vercez
header("Content-Type: text/plain; charset=utf-8");

$queryData = Utils::getQueryData(["keyname"]);

// key ismi steril mi diye bakalım
if(preg_match('/^[a-zA-Z0-9]+$/', $queryData["keyname"]) !== 1 || strlen($queryData["keyname"]) > 64){
    http_response_code(400);
    echo("Sen kimi kandırıyon atın oğlu?");
    die();
}

$keyPath = BASE_PATH . "/pgp/" . $queryData["keyname"] . ".asc";

// öyle bi key var mı diye bakalım
if(!file_exists($keyPath)){
    http_response_code(404);
    echo("Böyle bi key yok.");
    die();
}

// tamam keyi verek
echo file_get_contents($keyPath);
die();