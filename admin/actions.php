<?php
declare(strict_types=1);
require_once __DIR__.'/_common.php';
require_post();$created=[];$back='index.php';
try {
    $action=request_text('action',30);$entity=request_text('entity',30);$id=request_id('id');db()->beginTransaction();
    if($entity==='media') {
        $old=$id?get_row('media',$id):null;
        $type=request_text('media_type',10)?:($old['media_type']??'music');
        if(!in_array($type,['music','video'],true))throw new InvalidArgumentException('Invalid media type.');
        $back=$type==='music'?'songs.php':'videos.php';
        if($id&&!$old)throw new InvalidArgumentException('Media not found.');
        if(in_array($action,['trash','restore'],true)) {
            $s=db()->prepare('UPDATE media SET deleted_at='.($action==='trash'?'NOW()':'NULL').' WHERE id=?');$s->execute([$id]);
        } elseif($action==='save') {
            $back='form.php?type='.$type.($id?'&id='.$id:'');
            $title=request_text('title',180);$artist=request_id('artist_id');$album=request_id('album_id');$genre=request_id('genre_id');$language=request_id('language_id');$year=request_id('release_year');
            $duration=request_text('duration',10);$description=request_text('description',10000);$status=request_text('status',15);
            if($title===''||!$artist||!$language||$year<1900||$year>2100||!in_array($status,['draft','pending','published'],true))throw new InvalidArgumentException('Check title, artist, language, release year and status.');
            if($duration!==''&&!preg_match('/^\d{1,3}:[0-5]\d$/',$duration))throw new InvalidArgumentException('Duration must use minutes:seconds.');
            foreach(['artists'=>$artist,'languages'=>$language,'albums'=>$album,'genres'=>$genre] as $table=>$ref)if($ref&&!get_row($table,$ref))throw new InvalidArgumentException('Selected category no longer exists.');
            if($album && (int)get_row('albums',$album)['artist_id']!==$artist)throw new InvalidArgumentException('Choose an album belonging to the selected artist.');
            $file=upload_asset('media_file',$type,$created)??($old['file_path']??null);$thumb=upload_asset('thumbnail','image',$created)??($old['thumbnail']??null);
            if($status==='published'&&!$file)throw new InvalidArgumentException('Upload an audio/video file before publishing. You can save a draft without a file.');
            $seconds=0;if($duration!==''){[$m,$sec]=array_map('intval',explode(':',$duration));$seconds=$m*60+$sec;}
            $values=[$type,$title,$artist,$album?:null,$genre?:null,$language,$year,$seconds,$file,$thumb,$description,isset($_POST['is_featured'])?1:0,$status,isset($_POST['allow_reviews'])?1:0];
            
            if($id){$s=db()->prepare('UPDATE media SET media_type=?,title=?,artist_id=?,album_id=?,genre_id=?,language_id=?,release_year=?,duration_sec=?,file_path=?,thumbnail=?,description=?,is_featured=?,status=?,allow_reviews=? WHERE id=?');$values[]=$id;$s->execute($values);}
            else{$s=db()->prepare('INSERT INTO media(media_type,title,artist_id,album_id,genre_id,language_id,release_year,duration_sec,file_path,thumbnail,description,is_featured,status,allow_reviews) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)');$s->execute($values);$id=(int)db()->lastInsertId();}
            $s=db()->prepare('INSERT IGNORE INTO years(year_value) VALUES(?)');$s->execute([$year]);
            audit_event((int)$admin_user['id'],'save','media',$id);$back=$type==='music'?'songs.php':'videos.php';
        } else throw new InvalidArgumentException('Unknown media action.');
    } elseif(in_array($entity,['artists','albums','genres','languages','years'],true)) {
        $back='taxonomy.php?tab='.$entity;$key=$entity==='years'?'year_value':'id';
        if($action==='delete') {
            if(!$id||!get_row($entity,$id,$key))throw new InvalidArgumentException('Category not found.');
            $refs=match($entity){'artists'=>[['media','artist_id'],['albums','artist_id']],'albums'=>[['media','album_id']],'genres'=>[['media','genre_id'],['albums','genre_id']],'languages'=>[['media','language_id'],['albums','language_id']],'years'=>[['media','release_year'],['albums','release_year']]};
            foreach($refs as [$table,$column]){$s=db()->prepare("SELECT COUNT(*) FROM `$table` WHERE `$column`=?");$s->execute([$id]);if($s->fetchColumn())throw new InvalidArgumentException('This category is still in use. Reassign its items before deleting it.');}
            $s=db()->prepare("DELETE FROM `$entity` WHERE `$key`=?");$s->execute([$id]);
        } elseif($action==='save') {
            $name=request_text('name',$entity==='albums'?150:($entity==='artists'?120:60));if($name==='')throw new InvalidArgumentException('Enter a name.');
            if($entity==='years'){
                if(!ctype_digit($name)||(int)$name<1900||(int)$name>2100)throw new InvalidArgumentException('Enter a valid year.');
                if($id&&$id!==(int)$name){foreach(['media','albums'] as $table){$s=db()->prepare("SELECT COUNT(*) FROM `$table` WHERE release_year=?");$s->execute([$id]);if($s->fetchColumn())throw new InvalidArgumentException('This year is in use.');}$s=db()->prepare('UPDATE years SET year_value=? WHERE year_value=?');$s->execute([(int)$name,$id]);}
                else{$s=db()->prepare('INSERT INTO years(year_value) VALUES(?)');$s->execute([(int)$name]);}$id=(int)$name;
            } else {
                $columns=[$entity==='albums'?'title':'name'=>$name];
                if($entity==='artists'){$columns['genre']=request_text('genre',60);$columns['bio']=request_text('bio',10000);$columns['verified']=isset($_POST['verified'])?1:0;$img=upload_asset('image','image',$created);if($img)$columns['image']=$img;}
                if($entity==='albums'){
                    $artist=request_id('artist_id');if(!get_row('artists',$artist))throw new InvalidArgumentException('Select an artist.');
                    $year=request_id('release_year');if($year<1900||$year>2100)throw new InvalidArgumentException('Enter a valid year.');
                    if($id){$check=db()->prepare('SELECT COUNT(*) FROM media WHERE album_id=? AND artist_id<>?');$check->execute([$id,$artist]);if($check->fetchColumn())throw new InvalidArgumentException('Reassign the album tracks before changing its artist.');}
                    $columns+=['artist_id'=>$artist,'release_year'=>$year];$img=upload_asset('image','image',$created);if($img)$columns['cover']=$img;
                }
                $keys=array_keys($columns);$values=array_values($columns);
                if($id){if(!get_row($entity,$id))throw new InvalidArgumentException('Category not found.');$values[]=$id;$s=db()->prepare("UPDATE `$entity` SET ".implode(',',array_map(fn($k)=>"`$k`=?",$keys)).' WHERE id=?');$s->execute($values);}
                else{$s=db()->prepare("INSERT INTO `$entity` (`".implode('`,`',$keys).'`) VALUES('.implode(',',array_fill(0,count($keys),'?')).')');$s->execute($values);$id=(int)db()->lastInsertId();}
            }
        } else throw new InvalidArgumentException('Unknown category action.');
    } elseif($entity==='users') {
        $back='users.php';$old=$id?get_row('users',$id):null;if($id&&!$old)throw new InvalidArgumentException('User not found.');
        $status=$action==='suspend'?'suspended':request_text('status',20);$role=$action==='suspend'?($old['role']??'user'):request_text('role',20);
        if(!in_array($status,['active','pending','suspended'],true)||!in_array($role,['admin','editor','user'],true))throw new InvalidArgumentException('Invalid role or status.');
        $admins=db()->query("SELECT id FROM users WHERE role='admin' AND status='active' FOR UPDATE")->fetchAll();
        if($old&&$old['role']==='admin'&&$old['status']==='active'&&($role!=='admin'||$status!=='active')&&count($admins)<=1)throw new InvalidArgumentException('Keep at least one active administrator.');
        if($id===(int)$admin_user['id']&&($role!=='admin'||$status!=='active'))throw new InvalidArgumentException('You cannot remove your own administrator access.');
        if($action==='suspend'){$s=db()->prepare("UPDATE users SET status='suspended' WHERE id=?");$s->execute([$id]);}
        elseif($action==='save') {
            $name=request_text('full_name',100);$email=strtolower(request_text('email',150));$phone=request_text('phone',25);$address=request_text('address',255);$password=request_password('password');
            if(mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Enter a valid name and email.');$values=[$name,$email,$phone,$address,$role,$status];
            if($id){$sql='UPDATE users SET full_name=?,email=?,phone=?,address=?,role=?,status=?';if($password!==''){if(strlen($password)<12)throw new InvalidArgumentException('New passwords must have at least 12 characters.');$sql.=',password_hash=?';$values[]=password_hash($password,PASSWORD_DEFAULT);}$values[]=$id;$s=db()->prepare($sql.' WHERE id=?');$s->execute($values);}
            else{if(strlen($password)<12)throw new InvalidArgumentException('Passwords must have at least 12 characters.');$values[]=password_hash($password,PASSWORD_DEFAULT);$s=db()->prepare('INSERT INTO users(full_name,email,phone,address,role,status,password_hash) VALUES(?,?,?,?,?,?,?)');$s->execute($values);$id=(int)db()->lastInsertId();}
        } else throw new InvalidArgumentException('Unknown user action.');
        $revoke=db()->prepare('DELETE FROM remember_tokens WHERE user_id=?');$revoke->execute([$id]);
        audit_event((int)$admin_user['id'],$action,'users',$id);
    } elseif($entity==='reviews') {
        $back='reviews.php';$status=request_text('status',20);if(!in_array($status,['approved','pending','hidden'],true))throw new InvalidArgumentException('Invalid review status.');
        $s=db()->prepare('UPDATE reviews SET status=? WHERE id=?');$s->execute([$status,$id]);
    } elseif($entity==='settings'&&$action==='save') {
        $back='settings.php';$name=request_text('site_name',80);$email=request_text('contact_email',150);$desc=request_text('site_description',500);
        if($name===''||($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL)))throw new InvalidArgumentException('Enter a site name and valid contact email.');
        foreach(['site_name'=>$name,'contact_email'=>$email,'site_description'=>$desc,'review_moderation'=>isset($_POST['review_moderation'])?'1':'0','maintenance'=>isset($_POST['maintenance'])?'1':'0'] as $k=>$v)save_setting($k,$v);
    } else throw new InvalidArgumentException('Unknown action.');
    if($entity!=='users'&&!($entity==='media'&&$action==='save'))audit_event((int)$admin_user['id'],$action,$entity,$id);
    db()->commit();
    flash('success','Changes saved to the database.');redirect($back);
} catch(Throwable $e) {
    if(db()->inTransaction())db()->rollBack();rollback_uploads($created);
    if($e instanceof InvalidArgumentException)$message=$e->getMessage();
    elseif($e instanceof PDOException && $e->getCode()==='23000')$message='This value already exists or is referenced by another item.';
    else{error_log('Admin operation failed: '.$e->getMessage());$message='Could not save your changes. Please try again.';}
    flash('error',$message);redirect($back);
}
