<?php
require_once dirname(__DIR__, 2) . "/src/init.php";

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

    <link rel="stylesheet" href="../assets/css/genel.css">
</head>

<body>
    <h1>Hızlıca yükleme yap geç.</h1>

    <input type="file" id="dosya_input" />
    <br><br>

    <div class="bblok">
        <div>Dosya adı:</div>
        <div class="bilgi kod" id="dosya_adi">-</div>
    </div>
    <div class="bblok">
        <div>Dosya boyutu:</div>
        <div class="bilgi kod" id="dosya_boyutu">-</div>
    </div>
    <br><br>

    <textarea id="not_input" placeholder="Not yazınız..."></textarea>
    <br><br>

    <div class="sifreleme-field">
        <label for="sifreleme_select">Şifreleme:</label>
        <select name="sifreleme_select" id="sifreleme_select">
            <option value="yok" selected>Yok</option>
            <option value="pgp">PGP</option>
            <option value="aes">AES-256</option>
        </select>
    </div>
    <br><br>

    <div class="pubkey-field">
        <label for="pubkey_select">Public key:</label>
        <select name="pubkey_select" id="pubkey_select">
            <?php
            $selected = "selected";
            foreach (HIZLI_PUBKEYLER as $keyname => $path) {
                echo "<option value='$path' $selected>$keyname</option>";
                $selected = "";
            }
            ?>
            <option value="ozel">Özel Key</option>
        </select>
        <br><br>
        <textarea id="custom_pubkey" placeholder="PGP Public Key girin..."></textarea>
        <br><br>
    </div>

    <div class="aes-field">
        <label for="aes_input">Anahtar:</label>
        <input type="password" name="aes_input" id="aes_input" />
        <br><br><br>
    </div>

    <button id="yukle" disabled>Yükle</button>
    <br>
    <div id="yukleme_durum" class="bilgi">Hazır.</div>

    <br><br>
    <div style="border: none; height: 1px; width: 20%; background-color: gray"></div>
    <br><br>

    <?php Helper::footerBas() ?>

    <script src="../assets/js/hizli.js"></script>
</body>

</html>