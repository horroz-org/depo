<?php
require_once dirname(__DIR__, 1) . "/src/init.php";
use \Uygulama\HizliDepo;
use \Uygulama\Helper;
use \Uygulama\Uzman;
?>
<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Horroz.org depo</title>

        <link rel="stylesheet" href="assets/css/genel.css">
    </head>
    <body>
        <h1>Depoya hoş geldiniz oğlum!</h1>
        <br>
        
        <div class="bblok"><div>Hızlı yükle:</div><a href="./hizli/">Burdan</a></div>
        <br><br>

        <div style="border: none; height: 1px; width: 20%; background-color: gray"></div>
        <br><br>
        
        <?php Helper::footerBas() ?>
    </body>
</html>

