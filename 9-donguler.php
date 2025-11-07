<?php

    // for, while, foteach 

    // echo "1"."<br>";
    // echo "2"."<br>";
    // echo "3"."<br>";
    // echo "4"."<br>";

    // echo "100"."<br>";

    // for ($i = 1; $i <= 100; $i++) {
    //   echo $i . "<br>";
    // }

    // for ($i = 1; $i <= 100; $i++) {
    //     if ($i % 2 == 0)
    //         echo $i . "<br>";
    // }

    // $isimler = ["Ali", "Veli", "Ayşe", "Fatma"];    
    // for ($i = 0; $i < count($isimler); $i++) {
    //     echo $isimler[$i] . "<br>";
    // }

    $urunler = [
        ["İphone 13", 15000, 10],
        ["Samsung S22", 14000, 5],
        ["Xiaomi Mi 11", 12000, 0],
        ["Huawei P50", 13000, 3],
    ];

    foreach ($urunler as $urun) {
        echo "Ürün Adı: " . $urun[0] . "<br>";
        echo "Fiyatı: " . $urun[1] . " TL<br>";
        echo "Stok Adedi: " . $urun[2] . "<br>";
        echo "----------------------<br>";
    }







?>