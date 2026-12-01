<?php
date_default_timezone_set('Asia/Makassar');
$host='localhost'; $dbname='db_klinik_rawat_jalan'; $username='root'; $password='';
try {
 $koneksi=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password,[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES=>false
 ]);
} catch(PDOException $e) {
 http_response_code(500);
 exit('Koneksi database gagal. Periksa config.php dan pastikan database sudah diimpor.');
}
if(session_status()===PHP_SESSION_NONE) session_start();
