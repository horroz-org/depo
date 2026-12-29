<?php
require_once dirname(__DIR__, 2) . "/src/init.php";

use Core\OutputManager;
use Core\Utils;
use Uygulama\Helper;
use Uygulama\HizliDepo;
use Uygulama\Sifreleme;

$data = Utils::getFormData(["dosya", "not", "sifreleme", "anahtar"]);
$tmpDosya = $data["dosya"]["tmp_name"];

// hile hurda var mı
$sifreleme = $data["sifreleme"];
if(!in_array($sifreleme, ["pgp", "aes", "yok"])){
    OutputManager::error("Yeni şifreleme metod mu icat ettin kardeş ben bunu bilmiyom.", 400);
    die();
}

// not hile hurdası
$not = $data["not"];
if(strlen($not) > 1024){
    OutputManager::error("Not maksimum 1024 karakter olabilir denyo.", 400);
    die();
}

// uç durum çıktı boyutu boş yer uygun mu diye bakmak için
$maxCiktiSize = filesize($tmpDosya);
if($sifreleme === "aes"){
    $maxCiktiSize += 1048576; // + 1MiB, aes fix headroom koyuyomus heralde
}
if($sifreleme === "pgp"){
    $maxCiktiSize = $maxCiktiSize * 1.0005 + 1048576; // 0.05% + 1MiB
}

// boş yer varmıymış abi bakalım
if($maxCiktiSize > HizliDepo::bosYerAl()){
    OutputManager::error("Abi dosya çok büyük, yer yok. GG.", 400);
    die();
}

$anahtar = $data["anahtar"];

// tamam artık başlayak ozaman
// $uid = Utils::generateUUIDv7();
$fid = Helper::dosyaIDOlustur();

$ciktiDosya = HizliDepo::yeniDosya($fid);

// milyarda bir
if(file_exists($ciktiDosya)){
    OutputManager::error("Abi şimdi ben sana şöyle diyim, biz sana dosya kodu oluşturduk ya, o abi, işte daha önceden de aynı kod oluşmuş milyarda bir nası olduysa. Şansa bak.", 418);
    die();
}

// hash alak bide
$hash = hash_file("sha256", $tmpDosya);

if($sifreleme === "pgp"){
    $pubkeyPath = GPG_HOME . "/$fid.asc";
    file_put_contents($pubkeyPath, $anahtar);

    Sifreleme::pgpSifrele($tmpDosya, $ciktiDosya, $pubkeyPath);
}
else if($sifreleme === "aes"){
    Sifreleme::aesSifrele($tmpDosya, $ciktiDosya, $anahtar);
}
else if($sifreleme === "yok"){
    move_uploaded_file($tmpDosya, $ciktiDosya);
}

// abi şimdi adamın dosyayı silebilmesi için şifre yapak bitane
$silSifre = Helper::silSifreOlustur();
$silSifreHash = hash("sha256", $silSifre);

$orijinalIsim = basename($data["dosya"]["name"]);

// şimdi db'ye koyak
if(!HizliDepo::dbKoy($orijinalIsim, $not, $sifreleme, $silSifreHash, $hash, time())){
    OutputManager::error("Hızlı dbKoy ölümcül hata.", 500);
    die();
}

// depolama bilgi cache yenile
HizliDepo::cacheYenile();

OutputManager::outputJSON([
    "fid" => $fid,
    "sil_sifre" => $silSifre
]);