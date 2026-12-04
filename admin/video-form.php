<?php
/** video-form.php — this admin page's PHP queries and HTML. */
declare(strict_types=1);

require_once __DIR__.'/_common.php';

$page='form';

$_GET['type']='video';

    $id=request_id('id',$_GET);
$row=$id?get_row('media',$id):null;
if($id&&!$row){
    http_response_code(404);
    exit('Media not found.');
    }

    $type=$row['media_type']??request_text('type',10,$_GET);
if(!in_array($type,['music','video'],true))$type='music';
admin_head(($id?'Edit ':'Add ').($type==='music'?'song':'video'));

    ?><form class="panel release-panel" action="actions.php" method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="action" value="save">
<input type="hidden" name="entity" value="media">
<input type="hidden" name="id" value="<?=$id?>">
<input type="hidden" name="media_type" value="<?=$type?>">
<div class="form-grid"><?php input_field('title','Title',$row['title']??'','text',true);
select_field('artist_id','Artist',db()->query('SELECT id,name FROM artists ORDER BY name')->fetchAll(),$row['artist_id']??0);
select_field('album_id','Album',db()->query('SELECT id,title FROM albums ORDER BY title')->fetchAll(),$row['album_id']??0,true,'id','title');
select_field('genre_id','Genre',db()->query('SELECT id,name FROM genres ORDER BY name')->fetchAll(),$row['genre_id']??0,true);
select_field('language_id','Language',db()->query('SELECT id,name FROM languages ORDER BY name')->fetchAll(),$row['language_id']??0);
input_field('release_year','Release year',$row['release_year']??date('Y'),'number',true);
input_field('duration','Duration (mm:ss)',format_duration((int)($row['duration_sec']??0)));
select_field('status','Status',array_map(fn($v)=>['id'=>$v,'name'=>ucfirst($v)],['draft','pending','published']),$row['status']??'draft');
?><div class="field span-2">
<label for="description">Description</label>
<textarea class="textarea" id="description" name="description" maxlength="10000"><?=e($row['description']??'')?></textarea>
</div>
<div class="field">
<label for="media_file"><?=$type==='music'?'Audio: MP3, M4A or WAV (20 MB)':'Video: MP4 or WebM (32 MB)'?></label>
<input id="media_file" name="media_file" type="file" accept="<?=$type==='music'?'.mp3,.m4a,.wav':'.mp4,.webm'?>"><?php if(!empty($row['file_path'])):?><p class="hint">A file is already saved. Upload a new one to replace it.</p><?php endif?></div>
<div class="field">
<label for="thumbnail">Artwork: JPEG, PNG or WebP (2 MB)</label>
<input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp">
</div>
<label>
<input type="checkbox" name="is_featured" <?=!empty($row['is_featured'])?'checked':''?>> Featured</label>
<label>
<input type="checkbox" name="allow_reviews" <?=!$row||!empty($row['allow_reviews'])?'checked':''?>> Allow reviews</label>
</div>
<div class="cluster">
<button class="btn btn-primary" type="submit">Save changes</button>
<a class="btn btn-ghost" href="<?=$type==='music'?'songs':'videos'?>.php">Cancel</a>
</div>
</form><?php

admin_foot();

