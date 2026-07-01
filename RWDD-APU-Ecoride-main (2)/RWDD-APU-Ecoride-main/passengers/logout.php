<?php

    session_start();

    session_unset();

    session_destroy();

    if(isset($_COOKIE['passengers_name'])) {
        setcookie("passengers_name", "", time() - 3600, "/");
    }

    header("Location: ../login/login.html");
    exit();
?>