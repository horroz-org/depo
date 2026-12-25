<?php
////////////
///////////////  AUTH
////////////

// Buraya uzun ve çok gizli bişey yazmanız gerek, asla kimseye söylemiyceksiniz. tamam mı?
define("AUTH_SECRET", "");

////////////
///////////////  DEPOLAMA
////////////

// ana depo yolu
define("DEPO_YOLU", "/mnt/depo");

// eğer hızlı yükleme için depolamayı sınırlamak istiyosanız buraya MiB olarak girmeniz lazım.
define("HIZLI_DEPO_KAPASITE", 4096);

// hızlı yükleme için bilgilendirme cache yolu
define("HIZLI_DEPO_BILGI_CACHE", "/tmp/hizli-info.cache");

// hızlı yükleme depo bilgi için cache timeout, dakika
// aslında gerek yok ama nolur nolmaz işte
define("HIZLI_DEPO_BILGI_CACHE_TIMEOUT", 10);

// hızlı yükleme dosya db (sqlite)
define("HIZLI_DB", "/mnt/depo/hizli.db");

////////////
///////////////  SIFRELEME
////////////

// gpg & openssl binary
define("GPG_PATH", "/usr/local/bin/gpg");
define("OPENSSL_PATH", "/usr/bin/openssl");

// hızlı yükleme hazır public keyler
// default en ustteki
// "..." => "morraiser" şurdan alır, ki, pgp/morraiser.asc
define("HIZLI_PUBKEYLER", []);

// gpg için geçici home
// örn /var/db/php-gpg:
// install -d -o www -g www -m 700 /var/db/php-gpg
define("GPG_HOME", "/var/db/php-gpg");

////////////
///////////////  ARAYÜZ
////////////

// footerdaki kırmızı duyuru
define("FOOTER_DUYURU", "Depolama alanını doldurmayınız lütfen.<br><em>— horroz.org depolama sistemleri şefi</em>");

// footer en alt copyright yazısı
define("FOOTER_COPYRIGHT", "(c) 2026 Köse Arşivcilik");

////////////
///////////////  LOGGER
////////////
define("DEBUG_MODE", 0);