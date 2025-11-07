<?php

    $ad = "Oktay";
    $soyad = "Ördekçi";
    
    echo $ad." ".$soyad;

    echo "<br>";

    $sayi1 = 100;
    $sayi2 = 200;

    echo $sayi1 + $sayi2;
    echo "<br>";
    
    // echo $sayi1.$sayi2;

    /*

    Değişken kuralları
    1. Değişkenler $ işareti ile başlar.
    2. Değişken isimleri harf veya _ ile başlamalıdır.
    3. Değişken isimleri sayısal karakter ile başlayamaz.
    4. Değişken isimlerinde boşluk karakteri kullanılamaz.
    5. Değişken isimlerinde Türkçe karakter kullanmamak daha doğrudur.
    6. Değişken isimlerinde büyük küçük harf duyarlılığı vardır.
    7. Değişken isimlerinde özel karakterler kullanılmaz ( _ hariç ).
    8. Değişken isimlerinde boşluk yerine _ (alt çizgi) kullanılır.
    9. Değişken isimleri anlamlı olmalıdır.
    10. Değişken isimlerinde PHP'nin özel kelimeleri (reserved words) kullanılmaz.
    11. Değişken isimleri kısa ve öz olmalıdır. 

    */

    

    //PHP'de Veri Türleri
    // 1. String (Metinsel Veri Türü)
    $ulke = "Türkiye";

    // 2. Integer (Tam Sayı Veri Türü)
    $yas = 30;

    // 3. Float / Double (Ondalıklı Sayı Veri Türü)
    $boy = 1.75;

    // 4. Boolean (Mantıksal Veri Türü)
    $evli_mi = true; // false

    // 5. Array (Dizi Veri Türü)
    $renkler = array("Kırmızı", "Mavi", "Yeşil");

    // 6. Object (Nesne Veri Türü)
    class Araba {
        public $marka;
        public $model;

        function __construct($marka, $model) {
            $this->marka = $marka;
            $this->model = $model;
        }

        function getInfo() {
            return $this->marka." ".$this->model;
        }
    }
    // 7. NULL (Boş Değer Veri Türü)
    $bos_degisken = NULL;

    




?>