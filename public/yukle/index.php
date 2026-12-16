<?php
require_once dirname(__DIR__, 2) . "/src/init.php";
use \Core\TemplateManager as TM;
use \Uygulama\Uzman as Uzman;
?>
<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Horroz.org depo</title>

        <link rel="stylesheet" href="../assets/css/genel.css">
    </head>
    <body>
        <h1>Hızlıca yükleme yap geç.</h1>
        
        <input type="file" id="dosya_input"/>
        <br><br>

        <div class="bblok"><div>Dosya adı:</div><div class="bilgi kod" id="dosya_adi">-</div></div>
        <div class="bblok"><div>Dosya boyutu:</div><div class="bilgi kod" id="dosya_boyutu">-</div></div>
        <br>
        
        <button id="yukle" disabled>Yükle</button>
        
        <br><br>
        <div style="border: none; height: 1px; width: 20%; background-color: gray">
        <br>
        
        <?php TM::print("footer", ["durum" => "91.2GiB / 18.1TiB", "doluluk" => "0.49%"]) ?>

        <script src="../assets/js/yukle.js"></script>
    </body>
</html>

