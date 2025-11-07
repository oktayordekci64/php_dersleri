<?php

    $urun_adi = "Iphone 14";
    $fiyat = 30000;
    $kdv_orani = 0.18;

    // $kdvFiyat = $fiyat + ($fiyat * $kdv_orani);

    $fiyat = $fiyat + ($fiyat * $kdv_orani);
    
    // $sonuc = $urun_adi." isimli ürünün fiyatı ".$fiyat." TL'dir.";

    $sonuc = "{$urun_adi} isimli urunun fiyati {$fiyat} TL'dir.";

    echo $sonuc;

    echo "<br>";

    echo $sonuc[0]."<br>"; // I
    echo $sonuc[1]."<br>"; // p
    echo $sonuc[2]."<br>"; // h
    
    // String Fonksiyonları
    echo strlen($sonuc)."<br>"; // Karakter Sayısı
    echo str_word_count($sonuc)."<br>"; // Kelime Sayısı
    echo strtoupper($sonuc)."<br>"; // Büyük Harf
    echo strtolower($sonuc)."<br>"; // Küçük Harf
    echo strrev($sonuc)."<br>"; // String Ters Çevirme
    echo strpos($sonuc, "fiyatı")."<br>"; // Belirtilen Karakterin Konumu
    echo str_replace("TL", "USD", $sonuc)."<br>"; // Karakter Değiştirme


?>