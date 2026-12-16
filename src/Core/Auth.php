<?php
namespace Core;

class Auth {
    /**
     * Giriş tokenini fena kontrol etmektedir.
     * 
     * @param string $token giriş tokeni
     * 
     * @return bool tamam mı devam mı
     */
    public static function verifyToken($token){
        $parts = explode(".", $token);
        if(count($parts) != 2){
            return null;
        }

        $dataJson = Utils::base62Decode($parts[0]);
        try{
            $data = json_decode($dataJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            return null;
        }

        if((new \DateTime())->getTimestamp() > $data["exp"]){
            return null;
        }
        
        $clientSignature = bin2hex(Utils::base62Decode($parts[1]));
        $expectedSignature = hash_hmac("sha3-256", $dataJson, AUTH_SECRET);
        return hash_equals($clientSignature, $expectedSignature) ? $data : null;
    }

    /**
     * Giriş tokeni oluşturmaktadır.
     * 
     * @param string $uid uid işte
     * @param int $exp Tokenin ölüm zamanı (integer timestamp)
     * 
     * @return string token
     */
    public static function generateToken($uid, $exp){
        $data = [
            "uid" => $uid,
            "exp" => $exp
        ];
        $dataJson = json_encode($data);
        
        return Utils::base62Encode($dataJson) . "." . Utils::base62Encode(hash_hmac("sha3-256", $dataJson, AUTH_SECRET, true));
    }
}