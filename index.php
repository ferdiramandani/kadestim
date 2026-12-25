<?php
declare(strict_types=1);
session_start();
$configFile=__DIR__.'/config.local.php';
if (!file_exists($configFile)) { header('Location: setup.php'); exit; }
$config=require $configFile;
require __DIR__.'/app/core.php';
$page=$_GET['page'] ?? 'home';
$action=$_GET['action'] ?? '';
if ($page==='logout') { logout(); redirect(''); }
if ($page==='login' && $_SERVER['REQUEST_METHOD']==='POST') login_action();
if ($page==='save' && $_SERVER['REQUEST_METHOD']==='POST') save_content();
if ($page==='delete' && $_SERVER['REQUEST_METHOD']==='POST') delete_content();
if ($page==='usersave' && $_SERVER['REQUEST_METHOD']==='POST') save_user();
render_header();
if (str_starts_with($page,'admin') || in_array($page,['edit','new','users'])) { if (!admin()) { render_login(); } else { render_admin($page); } }
elseif ($page==='login') render_login();
elseif ($page==='detail') render_detail();
elseif (in_array($page,['education','events','gallery','learning'])) render_listing($page);
elseif ($page==='about') render_about();
else render_home();
render_footer();
