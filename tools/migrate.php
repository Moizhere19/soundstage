<?php
declare(strict_types=1);
if (PHP_SAPI!=='cli') {http_response_code(404);exit;}
require_once __DIR__.'/../includes/db.php';
foreach(glob(__DIR__.'/../database/migrations/*.sql') as $migration){
 $sql=file_get_contents($migration);
 foreach(explode(';',$sql) as $statement) if(trim($statement)!=='')db()->exec($statement);
}
$columns=db()->query("SHOW COLUMNS FROM media LIKE 'allow_reviews'")->fetch();
if(!$columns) db()->exec('ALTER TABLE media ADD COLUMN allow_reviews TINYINT(1) NOT NULL DEFAULT 1');
echo "Additive release migration complete.\n";
