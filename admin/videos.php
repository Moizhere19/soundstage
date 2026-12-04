<?php
/** videos.php — this admin page's PHP queries and HTML. */
declare(strict_types=1);

require_once __DIR__.'/_common.php';

$page='videos';

    $type='video';
$trash=isset($_GET['trash']);
$q=request_text('q',180,$_GET);
$num=max(1,request_id('page',$_GET));
$offset=($num-1)*50;

    $where='m.media_type=? AND m.deleted_at IS '.($trash?'NOT NULL':'NULL');
$args=[$type];
if($q!==''){
    $where.=' AND (m.title LIKE ? OR a.name LIKE ?)';
    $args[]='%'.$q.'%';
    $args[]='%'.$q.'%';
    }

    $s=db()->prepare("SELECT m.*,a.name artist FROM media m JOIN artists a ON a.id=m.artist_id WHERE $where ORDER BY m.id DESC LIMIT 51 OFFSET $offset");
$s->execute($args);
$rows=$s->fetchAll();
$next=count($rows)>50;
$rows=array_slice($rows,0,50);
admin_head(ucfirst($page));

    ?><div class="cluster">
<a class="btn btn-primary" href="video-form.php">Add <?=$type==='music'?'song':'video'?></a>
<a class="btn btn-ghost" href="<?=$page?>.php<?=$trash?'':'?trash=1'?>"><?=$trash?'Active items':'Trash'?></a>
</div>
<form method="get" class="release-filter"><?php if($trash):?><input type="hidden" name="trash" value="1"><?php endif?><label for="q">Search catalogue</label>
<input class="input" id="q" name="q" value="<?=e($q)?>">
<button class="btn btn-ghost">Search</button>
</form>
<section class="panel">
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Title</th>
<th>Artist</th>
<th>Status</th>
<th>File</th>
<th>Actions</th>
</tr>
</thead>
<tbody><?php foreach($rows as $r):?><tr>
<td><?=e($r['title'])?></td>
<td><?=e($r['artist'])?></td>
<td><?=e($r['status'])?></td>
<td><?=$r['file_path']?'Uploaded':'No file'?></td>
<td class="release-actions"><?php if($trash):action_form('restore','media',(int)$r['id'],'Restore');
else:?><a class="btn btn-ghost btn-sm" href="video-form.php?id=<?=(int)$r['id']?>">Edit</a>
<a class="btn btn-ghost btn-sm" href="../<?=$type==='music'?'song':'video'?>.html?id=<?=(int)$r['id']?>">View</a><?php action_form('trash','media',(int)$r['id'],'Move to trash','Move this item to trash? You can restore it later.');
endif?></td>
</tr><?php endforeach?><?php if(!$rows):?><tr>
<td colspan="5">No items found.</td>
</tr><?php endif?></tbody>
</table>
</div>
</section>
<div class="cluster"><?php if($num>1):?><a class="btn btn-ghost" href="?<?=e(http_build_query(['q'=>$q,'page'=>$num-1]+($trash?['trash'=>1]:[])))?>">Previous</a><?php endif?><?php if($next):?><a class="btn btn-ghost" href="?<?=e(http_build_query(['q'=>$q,'page'=>$num+1]+($trash?['trash'=>1]:[])))?>">Next</a><?php endif?></div><?php

admin_foot();

