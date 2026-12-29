<?php
require_once __DIR__ . "/../src/init.php";
require_once BASE_PATH . "/src/CLI/Utils.php";

use \Core\Utils;

if(file_exists(DEPO_YOLU)){
    $yn = yesno("-> Zaten depo var, sil baştan mı olsun?", false);
    if($yn){
        if(yesno("-> Emin misin lan? Harbi mi?", false)){
            deleteDirectory(DEPO_YOLU);
            echo(":: Sildik geçmiş olsun."); echo("\n");
        }
        else{
            echo(":: Bak az daha gidiyodu ha."); echo("\n");
            die();
        }
    }
    else{
        echo(":: Tmm kolay gelsin o zaman."); echo("\n");
        die();
    }

    echo("\n");
}

main();

function main(){
    echo("             88 88\n");
    echo("oooo   oooo ooooooo    oooooooo8 ooooooooooo\n");
    echo(" 888  o88 o888   888o 888         888    88\n");
    echo(" 888888   888     888  888oooooo  888ooo8\n");
    echo(" 888  88o 888o   o888         888 888    oo\n");
    echo("o888o o888o 88ooo88   o88oooo888 o888ooo8888\n");
    echo("888888888888888888888888888888888 Arşivcilik\n");
    echo("\n");
    echo("(2001 - ) Köse Arşivcilik LTD. Şti. ortaklığı ile:\n");
    echo("Horroz.org Depolama Sistemleri Kurulum Sihirbazı'na hoş geldiniz oğlum!\n");
    if(!yesno("-> Hazır mısın?", true)){
        echo(":: Hazır ol da gel o zaman.\n");
        die();
    }
    echo("\n");

    global $pdo, $dbPath;
    $pdo = new PDO("sqlite:" . $dbPath);

    echo("Depo düzeni oluşturuluyor.\n");
    depoDuzeni(); echo("\n");

    echo("Hızlı depo veritabanı oluşturuluyor.\n");
    hizliDBOlustur(); echo("\n");

    echo("Hayırlı olsun.\n");
}

function depoDuzeni() {
    mkdir(DEPO_YOLU);

    mkdir(DEPO_YOLU . "/hizli");

    mkdir(DEPO_YOLU . "/depo");

    echo(":: Depo klasör düzeni tmm.\n");
}

function hizliDBOlustur() {
    $pdo = new PDO("sqlite:" . HIZLI_DB);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS dosyalar (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            orijinal_isim TEXT NOT NULL,
            dosya_not TEXT NOT NULL,
            sifreleme TEXT NOT NULL,
            sil_sifre_hash TEXT NOT NULL,
            hash TEXT NOT NULL,
            olusum_tarihi TIMESTAMP NOT NULL
        )
    ");

    echo(":: Tablo oluşturuldu: dosyalar\n");
}

function klasorVarsaSilSonraOlustur(string $dir){
    if(file_exists($dir)){
        deleteDirectory($dir);
    }

    mkdir($dir);
}

function deleteDirectory(string $dir){
    if (!file_exists($dir)) {
        return true;
    }

    if (!is_dir($dir) || is_link($dir)) {
        return unlink($dir);
    }

    foreach (scandir($dir) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        if (!deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
            return false;
        }
    }

    return rmdir($dir);
}