<?php
$root=dirname(__DIR__);
chdir($root.'/Files/core');
require 'vendor/autoload.php';
$app=require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!app()->environment('local')) { fwrite(STDERR,"Local environments only.\n");exit(1); }
if (App\Models\Admin::count()) { fwrite(STDERR,"An administrator already exists; refusing to replace it.\n");exit(1); }
$password=bin2hex(random_bytes(12));
$admin=new App\Models\Admin;
$admin->name='Local Administrator';$admin->username='localadmin';$admin->email='admin@localhost.test';$admin->password=password_hash($password,PASSWORD_DEFAULT);$admin->save();
file_put_contents($root.'/.local/admin-login.txt',"URL: http://127.0.0.1:8091/admin\nUsername: localadmin\nPassword: $password\n");
chmod($root.'/.local/admin-login.txt',0600);
echo "Admin created. Credentials: .local/admin-login.txt\n";
