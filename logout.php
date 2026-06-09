<?php
//memulai sesi
session_start();
session_destroy();
//mengarahkan ke halaman login
header("location: login.php");