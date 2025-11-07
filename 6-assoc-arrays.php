<?php

    // Associative Arrays (İlişkisel Diziler)

    // key => value

    // 41 => "Kocaeli"

    $plakalar = array("41","53","34");
    $sehirler = array("Kocaeli", "Rize", "İstanbul");

    $plaka_sehir = array(
        "41" => "Kocaeli",
        "53" => "Rize",
        "34" => "İstanbul"
    );

    echo $plaka_sehir["41"]."<br>"; // Kocaeli
    echo $plaka_sehir["53"]."<br>"; // Rize
    echo $plaka_sehir["34"]."<br>"; // İstanbul

    $telefon_rehberi = array(
        "Oktay" => "05321234567",
        "Ahmet" => "05439876543",
        "Mehmet" => "05545678901"
    );

    echo $telefon_rehberi["Oktay"]."<br>"; // 05321234567
    echo $telefon_rehberi["Ahmet"]."<br>"; // 05439876543
    echo $telefon_rehberi["Mehmet"]."<br>"; // 05545678901

    $urun = [
        "ad" => "Laptop",
        "marka" => "Dell",
        "model" => "XPS 13",
        "fiyat" => 15000
    ];

    echo "Ürün Adı: ".$urun["ad"]."<br>"; // Ürün Adı: Laptop
    echo "Marka: ".$urun["marka"]."<br>"; // Marka: Dell
    echo "Model: ".$urun["model"]."<br>"; // Model: XPS 13
    echo "Fiyat: ".$urun["fiyat"]." TL<br>"; // Fiyat: 15000 TL

    $urunler = [
        [
            "ad" => "Laptop",
            "marka" => "Dell",
            "model" => "XPS 13",
            "fiyat" => 15000
        ],
        [
            "ad" => "Telefon",
            "marka" => "Apple",
            "model" => "iPhone 13",
            "fiyat" => 12000
        ],
        [
            "ad" => "Tablet",
            "marka" => "Samsung",
            "model" => "Galaxy Tab S7",
            "fiyat" => 8000
        ]
    ];

    echo $urunler[0]["ad"]." - ".$urunler[0]["marka"]." ".$urunler[0]["model"]." - ".$urunler[0]["fiyat"]." TL<br>";

    echo $urunler[1]["ad"]." - ".$urunler[1]["marka"]." ".$urunler[1]["model"]." - ".$urunler[1]["fiyat"]." TL<br>";

    echo $urunler[2]["ad"]." - ".$urunler[2]["marka"]." ".$urunler[2]["model"]." - ".$urunler[2]["fiyat"]." TL<br>";




?>