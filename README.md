# [depo.horroz.org](depo.horroz.org)
[Horroz.org](horroz.org) depolama şifreleme sistemleri San. A.Ş. ve Köse Arşivcilik LTD. Şti. (2001 - ) gururla sunar.

## Ben bunu nası çalıştıracam kendim?
Şöyle efenim:

Önce depo için ayrı bi partition açın, biyere mountlayın. önemli.
Sonra:
```bash
composer install

# gpg yukleyin:
# pkg install gnupg
# ve benzeri

cp Konfigurasyon.ornek.php Konfigurasyon.php
# şimdi Konfigurasyon.php düzenleyin
# hazır pgp keyleri için pgp/ ye .asc uzantılı koyun

php scripts/kur.php

# apache/nginx vs. uğraşmak istemez iseniz,
# kısacık denemek için çalıştırıyor iseniz böyle yapın,
# diğer türlü siz bilirsiniz
cd public
php -S 0.0.0.0:8080
```

## Neler kaldı
[Bak bakalım yardım edersin kardeş](TODO.md)

## Bağış
Acilen [horroz.org'a yardımda bulunun](https://wiki.horroz.org/wiki/Horrozpedi:Bağış), batıyoruz. Abi tamam, batmıyoz ama benim de cebimde para kalmadı malesef. Azıcık bişey sallayın da bişeyler alayım kendime veya sizin için de olur.
