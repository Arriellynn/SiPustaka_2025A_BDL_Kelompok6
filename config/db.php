<?php
$host='localhost'; $db='db_perpustakaan'; $user='root'; $pass='';
try { $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(PDOException $e){ $pdo=null; $db_error='Database belum terhubung. Import database/database.sql melalui phpMyAdmin, lalu refresh.'; }
