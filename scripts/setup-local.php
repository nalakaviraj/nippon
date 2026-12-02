<?php
// Creates configuration only for a fresh local checkout; never overwrites an installation.
$root=dirname(__DIR__);
if (is_file($root.'/Files/core/.env')) { fwrite(STDERR,"Configuration already exists; refusing to overwrite.\n"); exit(1); }
if (!is_dir($root.'/.local')) mkdir($root.'/.local',0700,true);
$password=bin2hex(random_bytes(24));
file_put_contents($root.'/.local/mysql.env',"MYSQL_ROOT_PASSWORD=".bin2hex(random_bytes(24))."\nMYSQL_DATABASE=sparecom\nMYSQL_USER=sparecom\nMYSQL_PASSWORD=$password\n");
file_put_contents($root.'/Files/core/.env',"APP_NAME=SpareCom\nAPP_ENV=local\nAPP_DEBUG=false\nAPP_KEY=base64:".base64_encode(random_bytes(32))."\nAPP_URL=http://127.0.0.1:8091\nAPP_TIMEZONE=Asia/Colombo\nDB_CONNECTION=mysql\nDB_HOST=127.0.0.1\nDB_PORT=3311\nDB_DATABASE=sparecom\nDB_USERNAME=sparecom\nDB_PASSWORD=$password\nCACHE_STORE=file\nSESSION_DRIVER=file\nQUEUE_CONNECTION=sync\nMAIL_MAILER=log\nLOG_CHANNEL=single\n");
chmod($root.'/.local/mysql.env',0600);chmod($root.'/Files/core/.env',0600);
foreach(['logs','app','framework/cache/data','framework/sessions','framework/views'] as $dir) if(!is_dir($root.'/Files/core/storage/'.$dir)) mkdir($root.'/Files/core/storage/'.$dir,0775,true);
echo "Local configuration created. Follow README.md to start and import MySQL.\n";
