<?php
/** taxonomy.php — this admin page's PHP queries and HTML. */
declare(strict_types=1);

require_once __DIR__.'/_common.php';

$page='taxonomy';

    $tab=request_text('tab',20,$_GET)?:'artists';
if(!in_array($tab,['artists','albums','genres','languages','years'],true))$tab='artists';
$id=request_id('id',$_GET);
$row=$id?get_row($tab,$id,$tab==='years'?'year_value':'id'):null;
admin_head('Categories');
?><nav class="cluster"><?php foreach(['artists','albums','genres','languages','years'] as $t):?><a class="btn btn-ghost" href="<?=$t?>.php"><?=ucfirst($t)?></a><?php endforeach?></nav>
<form class="panel release-panel" action="actions.php" method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="action" value="save">
<input type="hidden" name="entity" value="<?=$tab?>">
<input type="hidden" name="id" value="<?=$id?>">
<h2><?=$id?'Edit':'Add'?> <?=e($tab)?></h2>
<div class="form-grid"><?php input_field('name',$tab==='years'?'Year':'Name',$row['name']??$row['title']??$row['year_value']??'','text',true);
if($tab==='artists'){
    input_field('genre','Artist category',$row['genre']??'');
    ?><div class="field">
<label for="bio">Biography</label>
<textarea class="textarea" id="bio" name="bio"><?=e($row['bio']??'')?></textarea>
</div>
<label>
<input type="checkbox" name="verified" <?=!empty($row['verified'])?'checked':''?>> Verified</label><?php }
if($tab==='albums'){
    select_field('artist_id','Artist',db()->query('SELECT id,name FROM artists ORDER BY name')->fetchAll(),$row['artist_id']??0);
    input_field('release_year','Release year',$row['release_year']??date('Y'),'number',true);
    }
if(in_array($tab,['artists','albums'],true)):?><div class="field">
<label for="image">Artwork (2 MB)</label>
<input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
</div><?php endif?></div>
<button class="btn btn-primary">Save category</button><?php if($id):?><a class="btn btn-ghost" href="?tab=<?=$tab?>">Add another</a><?php endif?></form>
<section class="panel">
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Name</th>
<th>Actions</th>
</tr>
</thead>
<tbody><?php foreach(db()->query("SELECT * FROM `$tab` ORDER BY ".($tab==='years'?'year_value DESC':'id DESC').' LIMIT 500') as $r):$rid=(int)($r['id']??$r['year_value']);
?><tr>
<td><?=e((string)($r['name']??$r['title']??$r['year_value']))?></td>
<td class="release-actions">
<a class="btn btn-ghost btn-sm" href="?tab=<?=$tab?>&amp;id=<?=$rid?>">Edit</a><?php action_form('delete',$tab,$rid,'Delete','Delete this unused category? Referenced categories cannot be deleted.');
?></td>
</tr><?php endforeach?></tbody>
</table>
</div>
</section><?php

admin_foot();

