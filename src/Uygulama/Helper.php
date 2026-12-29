<?php
namespace Uygulama;

use \Core\TemplateManager as TM;
use Core\Utils;

class Helper {
    public static function byteHavaliYaz(int $bytes, int $decimals = 2) {
        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB'];
        $value = abs($bytes);
        $i = 0;
        $last = count($units) - 1;

        while ($value >= 1024 && $i < $last) {
            $value /= 1024;
            $i++;
        }

        // avoid 1024.00KiB
        if ($i > 0 && $i < $last && round($value, $decimals) >= 1024) {
            $value /= 1024;
            $i++;
        }

        $formatted = ($i === 0)
            ? (string) $value
            : number_format($value, $decimals, '.', '');

        return "{$formatted}{$units[$i]}";
    }

    public static function depoKapasiteAl(){
        return disk_total_space(DEPO_YOLU);
    }

    public static function depoBoslukAl(){
        return disk_free_space(DEPO_YOLU);
    }

    public static function footerBas(){
        TM::print("footer", [
            "hizli-durum" => Helper::byteHavaliYaz(HizliDepo::kullanimAl()) . " / " . Helper::byteHavaliYaz(HizliDepo::kapasiteAl()),
            "hizli-doluluk" => number_format(100 * HizliDepo::kullanimAl() / HizliDepo::kapasiteAl(), 2) . "%",
            
            "durum" => Helper::byteHavaliYaz(Helper::depoKapasiteAl() - Helper::depoBoslukAl()) . " / " . Helper::byteHavaliYaz(Helper::depoKapasiteAl()),
            "doluluk" => number_format(100 * (1 - Helper::depoBoslukAl() / Helper::depoKapasiteAl()), 2) . "%",

            "duyuru" => FOOTER_DUYURU,
            "copyright" => FOOTER_COPYRIGHT
        ]);
    }

    public static function dosyaIDOlustur(){
        $randomBytes = random_bytes(8);
        $base62 = strtoupper(Utils::base62Encode($randomBytes));
        return substr($base62, 0, 4) . "-" . substr($base62, 4, 4);
    }

    public static function silSifreOlustur(){
        $randomBytes = random_bytes(16);
        $base62 = strtoupper(Utils::base62Encode($randomBytes));
        $sifre = "";
        for($i = 0; $i < 4; $i++){
            $sifre .= ($i == 0) ? "" : "-";
            $sifre .= substr($base62, $i * 4, 4);
        }

        return $sifre;
    }
}
