<?php
require_once dirname(__DIR__, 1) . "/src/init.php";
use \Core\TemplateManager as TM;
use \Uygulama\Uzman as Uzman;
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
        
        <div class="bblok"><div>Bişeyler yükle:</div><a href="./yukle/">Burdan</a></div>
        
        <br>
        <div style="border: none; height: 1px; width: 20%; background-color: gray">
        <br>
        
        <?php TM::print("footer", ["durum" => "91.2GiB / 18.1TiB", "doluluk" => "0.49%"]) ?>
    </body>
</html>

