<?php
namespace Uygulama;

use Core\OutputManager;

class HizliDepo {
    public static function kapasiteAl(){
        // MiB -> B
        return HIZLI_DEPO_KAPASITE * 1024 * 1024;
    }

    public static function kullanimAl(){
        $cache = self::cacheTick();
        return $cache["kullanim"];
    }

    public static function bosYerAl(){
        // 512 B headroom
        return self::kapasiteAl() - self::kullanimAl() - 512;
    }

    private static function cacheTick(){
        $cacheFile = HIZLI_DEPO_BILGI_CACHE;
        if(file_exists($cacheFile)){
            $cache = json_decode(file_get_contents($cacheFile), true);
            if(time() - $cache["timestamp"] < HIZLI_DEPO_BILGI_CACHE_TIMEOUT * 60){
                return $cache;
            }
        }

        return self::cacheYenile();
    }

    public static function cacheYenile(){
        $cacheYeni = [
            "kullanim" => self::kullanimHesapla(),
            "timestamp" => time()
        ];
        
        file_put_contents(HIZLI_DEPO_BILGI_CACHE, json_encode($cacheYeni));

        return $cacheYeni;
    }

    private static function kullanimHesapla(){
        return array_sum(array_map('filesize', glob(DEPO_YOLU . "/hizli/*")));
    }

    public static function yeniDosya(string $fid){
        return DEPO_YOLU . "/hizli/" . $fid . ".bin";
    }

    public static function dbKoy($orijinalIsim, $not, $sifreleme, $silSifreHash, $hash, $olusumTarihi){
        $pdo = new \PDO("sqlite:" . HIZLI_DB);

        $sql = "INSERT INTO dosyalar (orijinal_isim, dosya_not, sifreleme, sil_sifre_hash, hash, olusum_tarihi) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$orijinalIsim, $not, $sifreleme, $silSifreHash, $hash, $olusumTarihi]);
    }
}