<?php
namespace Uygulama;

use Exception;

class Sifreleme {
    public static function pgpSifrele($inputDosya, $ciktiDosya, $pubkeyPath){
        $cmd = [GPG_PATH, "--homedir", GPG_HOME, "--batch", "--yes", "--quiet",
                "--recipient-file", $pubkeyPath,
                "--compress-algo", "none", // compression zaman kaybettir mesin (mesir damat)
                "--output", $ciktiDosya, "--encrypt", "--", $inputDosya];

        $process = proc_open($cmd, [2 => ["pipe", "w"]], $pipes);
        if (!is_resource($process)) {
            throw new \RuntimeException("GPG acilmadi?");
        }

        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        if (proc_close($process) !== 0) {
            if(file_exists($ciktiDosya)){
                unlink($ciktiDosya);
            }

            throw new \RuntimeException("GPG hatasi: $error");
        }

        if(!file_exists($ciktiDosya)){
            throw new Exception("GPG shit ancak return 0. Dosya izin hatası filandır.");
        }
    }

    // yarısı hazır
    public static function aesSifrele($inputDosya, $ciktiDosya, $anahtar){
        if ($anahtar === "" || strpbrk($anahtar, "\r\n\0") !== false) {
            throw new \InvalidArgumentException("Anahtar boş olmaz kardeş, tek satır olcak bide.");
        }

        $cmd = [OPENSSL_PATH, "enc", "-aes-256-cbc", "-salt",
                "-pbkdf2", "-iter", "600000", "-md", "sha256",
                "-in", $inputDosya, "-out", $ciktiDosya, "-pass", "stdin"];

        $process = proc_open($cmd, [0 => ["pipe", "r"], 2 => ["pipe", "w"]], $pipes);
        if (!is_resource($process)) {
            throw new \RuntimeException("OpenSSL acilmadi?");
        }

        // ya abi bu tehlikeli ya ama ben napayım aq
        // dosyaya yazsak diskte izi kalcak
        fwrite($pipes[0], $anahtar . "\n");
        fclose($pipes[0]);

        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        if (proc_close($process) !== 0) {
            throw new \RuntimeException("OpenSSL hatasi: $error");
        }

        if(!file_exists($ciktiDosya)){
            throw new Exception("OpenSSL shit ancak return 0. Dosya izin hatası filandır.");
        }
    }
}