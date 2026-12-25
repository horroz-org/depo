<?php
namespace Core;

use Core\OutputManager;

const BASE62_ALPHABET = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

class Utils {
    public static function base62Encode(string $data) {
        if ($data === '') return '';

        $bytes = array_values(unpack('C*', $data));
        $zeros = 0;
        $len = count($bytes);
        while ($zeros < $len && $bytes[$zeros] === 0) $zeros++;

        $num = array_slice($bytes, $zeros);
        $out = '';
        while (!empty($num)) {
            $rem = 0;
            $quotient = [];
            foreach ($num as $byte) {
                $acc = $rem * 256 + $byte;
                $digit = intdiv($acc, 62);
                $rem = $acc % 62;
                if ($digit !== 0 || !empty($quotient)) $quotient[] = $digit;
            }
            $out .= BASE62_ALPHABET[$rem];
            $num = $quotient;
        }
        return str_repeat('0', $zeros) . strrev($out);
    }

    public static function base62Decode(string $str) {
        if ($str === '') return '';

        $digits = [];
        $len = strlen($str);
        for ($i = 0; $i < $len; $i++) {
            $pos = strpos(BASE62_ALPHABET, $str[$i]);
            if ($pos === false) {
                throw new \InvalidArgumentException("Invalid base62 character '{$str[$i]}' at position $i");
            }
            $digits[] = $pos;
        }

        $zeros = 0;
        while ($zeros < $len && $digits[$zeros] === 0) $zeros++;

        $num = array_slice($digits, $zeros);
        $out = '';
        while (!empty($num)) {
            $rem = 0;
            $quotient = [];
            foreach ($num as $digit) {
                $acc = $rem * 62 + $digit;
                $q = intdiv($acc, 256);
                $rem = $acc % 256;
                if ($q !== 0 || !empty($quotient)) $quotient[] = $q;
            }
            $out .= chr($rem);
            $num = $quotient;
        }
        return str_repeat("\0", $zeros) . strrev($out);
    }

    public static function generateUUIDv7() {
        static $last_timestamp = 0;
        $unixts_ms = intval(microtime(true) * 1000);
        if ($last_timestamp >= $unixts_ms) {
            $unixts_ms = $last_timestamp + 1;
        }
        $last_timestamp = $unixts_ms;
        $data = random_bytes(10);
        $data[0] = chr((ord($data[0]) & 0x0f) | 0x70); // set version
        $data[2] = chr((ord($data[2]) & 0x3f) | 0x80); // set variant
        return vsprintf(
            '%s%s-%s-%s-%s-%s%s%s',
            str_split(
                str_pad(dechex($unixts_ms), 12, '0', \STR_PAD_LEFT) .
                    bin2hex($data),
                4
            )
        );
    }

    public static function generateUUIDv4() {
        $data = random_bytes(16);

        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 4
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // rfc 4122
    
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    // https://stackoverflow.com/questions/136505/searching-for-uuids-in-text-with-regex
    public static function validateUUIDv4($str){
        $regex = '/^[0-9A-F]{8}-[0-9A-F]{4}-[4][0-9A-F]{3}-[89AB][0-9A-F]{3}-[0-9A-F]{12}$/i';
        return preg_match($regex, $str);
    }

    // bu utils.php nin tamamını diğer projemden koparmıştım, bunu da koparayım modern çağa atlayalım efendiler
    public static function getPostData($checkKeys = [], $defaults = []) {
        $postBody = file_get_contents("php://input");
        if (!json_validate($postBody)) {
            OutputManager::error("Bu nasıl json oğlum?", 400);
            die();
        }

        $json = json_decode($postBody, true);
        $finalData = [];
        if (!empty($checkKeys)) {
            foreach ($checkKeys as $key) {
                if (!array_key_exists($key, $json)) {
                    OutputManager::error("'$key' lazım efendiler?", 400);
                    die();
                }
                $finalData[$key] = $json[$key];
            }
        }

        // varsayilanlari da ekle
        foreach ($defaults as $key => $value) {
            if (array_key_exists($key, $json)) {
                $finalData[$key] = $json[$key];
            } else {
                $finalData[$key] = $value;
            }
        }

        return $finalData;
    }

    // getPostData'yı azıcık çekiştirdim
    public static function getQueryData($checkKeys = [], $defaults = []) {
        $finalData = [];
        if (!empty($checkKeys)) {
            foreach ($checkKeys as $key) {
                if (!array_key_exists($key, $_GET)) {
                    OutputManager::error("'$key' lazım efendiler?", 400);
                    die();
                }
                $finalData[$key] = $_GET[$key];
            }
        }

        // varsayilanlari da ekle
        foreach ($defaults as $key => $value) {
            if (array_key_exists($key, $_GET)) {
                $finalData[$key] = $_GET[$key];
            } else {
                $finalData[$key] = $value;
            }
        }

        return $finalData;
    }

    /**
     * abi not için yazıyorum, önemli
     *  
     * @param array $data $_POST + $_FILES girin buna.
     */
    public static function getFormData($data, $checkKeys = [], $defaults = []) {
        $contentType = strtolower($_SERVER['CONTENT_TYPE'] ?? '');

        if (!str_starts_with($contentType, 'multipart/form-data') && !str_starts_with($contentType, 'application/x-www-form-urlencoded')){
            OutputManager::error("Bu nası form data oğlum ya? Mal mısın ya?", 400);
            die();
        }

        $finalData = [];
        foreach ($checkKeys as $key) {
            if (!array_key_exists($key, $data)) {
                OutputManager::error("'$key' lazım efendiler?", 400);
                die();
            }
            $finalData[$key] = $data[$key];
        }

        // varsayilanlari da ekle
        foreach ($defaults as $key => $value) {
            $finalData[$key] = array_key_exists($key, $data) ? $data[$key] : $value;
        }

        return $finalData;
    }

    public static function isDebugModeOn(){
        if(php_sapi_name() === "cli"){
            return true;
        }
        else{
            return DEBUG_MODE;
        }
    }

    public static function isIsoDate($str){
        $regex = "/^\d{4}-([0][1-9]|1[0-2])-([0][1-9]|[1-2]\d|3[01])$/";
        return preg_match($regex, $str);
    }
}