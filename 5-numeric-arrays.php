<?php

    // Diziler
         // Numeric Array
         // Associative Array

    // $renkler = "kırmzı, mavi, yeşil";

    // $renkler = array("Kırmızı", "Mavi", "Yeşil");

    $renkler = ["Kırmızı", "Mavi", "Yeşil"];
    
    echo $renkler[0]."<br>"; // Kırmızı
    echo $renkler[1]."<br>"; // Mavi
    echo $renkler[2]."<br>"; // Yeşil

    echo gettype($renkler)."<br>"; // array

    $numara_array = [10,20,30];

    echo $renkler[0]." ".$numara_array[0]."<br>"; // Kırmızı 10
    echo $renkler[1]." ".$numara_array[1]."<br>"; // Mavi 20
    echo $renkler[2]." ".$numara_array[2]."<br>"; // Yeşil 30





?>