<?php

    $sayi1 = 50.2;
    $sayi2 = 20;

    echo "Toplama: ".($sayi1 + $sayi2)."<br>";
    echo "Çıkarma: ".($sayi1 - $sayi2)."<br>";
    echo "Çarpma: ".($sayi1 * $sayi2)."<br>";
    echo "Bölme: ".($sayi1 / $sayi2)."<br>";
    echo "Mod Alma: ".($sayi1 % $sayi2)."<br>";
    echo "Üs Alma: ".($sayi1 ** $sayi2)."<br>";

    echo var_dump(is_int($sayi1))."<br>"; // Integer mı?
    echo var_dump(is_int($sayi2))."<br>"; // Integer mı?
    echo var_dump(is_float($sayi1))."<br>"; // Integer mı?
    echo var_dump(is_numeric("10"))."<br>"; // Integer mı?

    echo ceil(4.3)."<br>"; // Yukarı Yuvarlama
    echo floor(4.7)."<br>"; // Aşağı Yuvarlama
    echo round(4.5)."<br>"; // En Yakına Yuvarlama
    echo rand(1, 100)."<br>"; // Rastgele Sayı
    echo sqrt(16)."<br>"; // Karekök
    echo abs(-10)."<br>"; // Mutlak Değer

?>