<?php
session_start();
if (file_exists(__DIR__.'/config.local.php')) { echo 'Konfigurasi sudah dibuat. Hapus setup.php dari server setelah instalasi.'; exit; }
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $cfg="<?php\nreturn ".var_export(['db_host'=>$_POST['db_host'],'db_name'=>$_POST['db_name'],'db_user'=>$_POST['db_user'],'db_pass'=>$_POST['db_pass'],'base_url'=>rtrim($_POST['base_url'],'/')],true).";\n";
 try { $pdo=new PDO('mysql:host='.$_POST['db_host'].';dbname='.$_POST['db_name'].';charset=utf8mb4',$_POST['db_user'],$_POST['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  file_put_contents(__DIR__.'/config.local.php',$cfg); header('Location: setup.php?done=1'); exit;
 } catch(Throwable $e) { $msg='Koneksi gagal. Pastikan database sudah dibuat dan data koneksi benar.'; }
}
?><!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup KADESTIM</title><link rel="stylesheet" href="assets/style.css"><body class="setup"><main class="panel"><img class="logo" src="assets/kadestim-logo.png"><h1>Instalasi KADESTIM</h1><?php if(isset($_GET['done'])): ?><p>Konfigurasi tersimpan. Sekarang impor <b>database/schema.sql</b> melalui phpMyAdmin, lalu buat akun utama melalui <a href="create-admin.php">halaman pembuatan admin</a>. Hapus setup.php setelah selesai.</p><?php else: ?><p>Masukkan koneksi database MySQL.</p><?php if($msg) echo '<p class="alert">'.$msg.'</p>'; ?><form method="post" class="form"><label>Host<input name="db_host" value="localhost" required></label><label>Nama database<input name="db_name" value="kadestim" required></label><label>Username database<input name="db_user" value="root" required></label><label>Password database<input name="db_pass" type="password"></label><label>Alamat website (opsional)<input name="base_url" placeholder="https://contoh.com"></label><button class="btn">Simpan konfigurasi</button></form><?php endif ?></main></body></html>