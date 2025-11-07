<?php

    $username = "admin";
    $password = "12345";

    if ($username == "admin" && $password == "12345") {
        echo "Giriş başarılı. Hoş geldiniz, $username!";
    } elseif ($username == "admin") {
        echo "Parola yanlış.";
    } elseif ($password == "12345") {
        echo "Kullanıcı adı yanlış.";
    } else {
        echo "Kullanıcı adı ve parola yanlış.";
    }


?>