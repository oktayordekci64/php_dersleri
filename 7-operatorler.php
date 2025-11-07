<?php


    
    
    
    

    $a = 10;
    $b = 5;

    // 1- Aritmetik Operatörler

    // echo $a + $b . "<br>"; // Toplama
    // echo $a - $b . "<br>"; // Çıkarma
    // echo $a * $b . "<br>"; // Çarpma
    // echo $a / $b . "<br>"; // Bölme
    // echo $a % $b . "<br>"; // Mod Alma
    // echo $a ** $b . "<br>"; // Üs Alma
    // echo $a++ . "<br>"; // Artırma. -> Önce değeri yazdırır, sonra artırır
    // echo ++$a . "<br>"; // Artırma. -> Önce artırır, sonra değeri yazdırır
    

    // 2- Atama Operatörleri

    // $a = $a + $b; // Normal atama
    // $a += $b; // Toplama ve atama
    // $a -= $b; // Çıkarma ve atama
    // $a *= $b; // Çarpma ve atama
    // $a /= $b; // Bölme ve atama
    // $a %= $b; // Mod alma ve atama
    // echo $a."<br>";
    
    // 3- Karşılaştırma Operatörleri

    // $sonuc = ($a == $b); // Eşit mi?
    // echo var_dump($sonuc); // false
    // $sonuc = ($a != $b); // Eşit değil mi?
    // echo $sonuc; // true
    // $sonuc = ($a === $b); // Hem değerleri hem de türleri eşit mi?
    // echo var_dump($sonuc); // false
    // $sonuc = ($a !== $b); // Hem değerleri hem de türleri eşit değil mi?
    // echo var_dump($sonuc); // true
    // $sonuc = ($a < $b); // Küçük mü?
    // echo var_dump($sonuc); // false
    // $sonuc = ($a > $b); // Büyük mü?
    // echo var_dump($sonuc); // true
    // $sonuc = ($a <= $b); // Küçük eşit mi?
    // echo var_dump($sonuc); // false
    // $sonuc = ($a >= $b); // Büyük eşit mi?
    // echo var_dump($sonuc); // true
    
    // 4- Mantıksal Operatörler

    $yas = 25;
    $mezuniyet = "üniversite";

    $sonuc = ($yas >=18);
    echo var_dump($sonuc); // true

    $sonuc = ($mezuniyet == "üniversite");
    echo var_dump($sonuc); // true  

    $sonuc = ($yas >= 18) && ($mezuniyet == "üniversite"); // ve (and)
    echo var_dump($sonuc); // true  
    $sonuc = ($yas >= 18) || ($mezuniyet == "lise"); // veya (or)
    echo var_dump($sonuc); // true  
    $sonuc = !($yas >= 18); // değil (not)
    echo var_dump($sonuc); // false 


?>