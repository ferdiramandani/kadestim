<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(403);exit("CLI only\n");}
$c=require dirname(__DIR__).'/config.php';$d=$c['db'];$pdo=new PDO('mysql:host='.$d['host'].';port='.($d['port']??'3306').';dbname='.$d['name'].';charset=utf8mb4',$d['user'],$d['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
if((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()>0)exit("User sudah ada. Minta super admin membuat akun tambahan.\n");
$n=trim(readline('Nama: '));$e=trim(readline('Email: '));$p=(string)readline('Password minimal 12 karakter: ');
if(!$n||!filter_var($e,FILTER_VALIDATE_EMAIL)||strlen($p)<12)exit("Data tidak valid.\n");
$q=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'super_admin')");$q->execute([$n,$e,password_hash($p,PASSWORD_DEFAULT)]);echo "Super admin dibuat.\n";
