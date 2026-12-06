<?php
declare(strict_types=1);
session_name('media_publisher_install');
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Strict']);
if (is_file(__DIR__ . '/installed.lock')) { header('Location: index.php'); exit; }
function esc(string $v):string{return htmlspecialchars($v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
$error='';$done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
if(!hash_equals($_SESSION['token']??'',$_POST['_token']??''))$error='درخواست معتبر نیست؛ صفحه را تازه‌سازی کنید.';
else try{
$host=trim($_POST['db_host']??'localhost');$port=trim($_POST['db_port']??'3306');$name=trim($_POST['db_name']??'');$user=trim($_POST['db_user']??'');$pass=$_POST['db_pass']??'';$admin=trim($_POST['admin_name']??'');$email=trim($_POST['admin_email']??'');$password=$_POST['admin_password']??'';
if(!$name||!$user||!$admin||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<12)throw new RuntimeException('اطلاعات را کامل کنید. رمز عبور مدیر باید حداقل ۱۲ کاراکتر باشد.');
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
$schema=[
"CREATE TABLE IF NOT EXISTS mp_users(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,created_at TIMESTAMP NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
"CREATE TABLE IF NOT EXISTS mp_accounts(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,platform VARCHAR(40) NOT NULL,name VARCHAR(160) NOT NULL,credential TEXT NOT NULL,destination VARCHAR(190) NOT NULL,created_at TIMESTAMP NULL,INDEX(platform)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
"CREATE TABLE IF NOT EXISTS mp_publications(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,title VARCHAR(180) NOT NULL,body LONGTEXT NOT NULL,status VARCHAR(30) NOT NULL DEFAULT 'draft',created_at TIMESTAMP NULL,INDEX(status)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
"CREATE TABLE IF NOT EXISTS mp_delivery_logs(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,publication_id BIGINT UNSIGNED NOT NULL,account_id BIGINT UNSIGNED NOT NULL,result VARCHAR(30) NOT NULL,remote_id VARCHAR(120) NULL,created_at TIMESTAMP NULL,INDEX(publication_id),INDEX(account_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"];
foreach($schema as $sql)$pdo->exec($sql);
$q=$pdo->prepare('INSERT INTO mp_users(name,email,password,created_at) VALUES(?,?,?,NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name),password=VALUES(password)');$q->execute([$admin,$email,password_hash($password,PASSWORD_DEFAULT)]);
$cfg="<?php\nreturn ".var_export(['db_host'=>$host,'db_port'=>$port,'db_name'=>$name,'db_user'=>$user,'db_pass'=>$pass,'app_key'=>bin2hex(random_bytes(32))],true).";\n";
if(file_put_contents(__DIR__.'/config.php',$cfg,LOCK_EX)===false)throw new RuntimeException('امکان ساخت config.php وجود ندارد؛ مجوز نوشتن پوشه را بررسی کنید.');@chmod(__DIR__.'/config.php',0600);file_put_contents(__DIR__.'/installed.lock',date(DATE_ATOM),LOCK_EX);$done=true;
}catch(Throwable $e){$error=$e->getMessage();}
}
$_SESSION['token']??=bin2hex(random_bytes(32));
?><!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>نصب Media Publisher</title><link rel="stylesheet" href="assets/app.css"></head><body class="login-page"><main class="install-card"><div class="brand-mark">MP</div><p class="eyebrow">MEDIA PUBLISHER · INSTALLER</p><h1>راه‌اندازی اولیه</h1><p class="muted">اطلاعات پایگاه داده و حساب مدیر را وارد کنید.</p><?php if($error):?><div class="alert error"><?=esc($error)?></div><?php endif;?><?php if($done):?><div class="alert success">نصب اولیه انجام شد. برای امنیت، فایل install.php را حذف کنید.</div><a class="btn primary full" href="index.php">ورود به پنل</a><?php else:?><form method="post"><input type="hidden" name="_token" value="<?=esc($_SESSION['token'])?>"><h3>پایگاه داده</h3><div class="field-grid"><div><label>میزبان</label><input name="db_host" value="localhost" required></div><div><label>پورت</label><input name="db_port" value="3306" required></div></div><label>نام دیتابیس</label><input name="db_name" required><label>نام کاربری دیتابیس</label><input name="db_user" required><label>رمز دیتابیس</label><input type="password" name="db_pass"><hr><h3>حساب مدیر</h3><label>نام مدیر</label><input name="admin_name" required><label>ایمیل مدیر</label><input type="email" name="admin_email" required><label>رمز عبور (حداقل ۱۲ کاراکتر)</label><input type="password" name="admin_password" minlength="12" required><button class="btn primary full">نصب Media Publisher</button></form><?php endif;?><div class="login-foot">PHP 8.2+ · MySQL / MariaDB · PDO · cURL · OpenSSL</div></main></body></html>
