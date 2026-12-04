<?php
/** reviews.php — this admin page's PHP queries and HTML. */
declare(strict_types=1);

require_once __DIR__.'/_common.php';

$page='reviews';

    admin_head('Review moderation');
?><section class="panel">
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Media / author</th>
<th>Review</th>
<th>Status</th>
<th>Moderation</th>
</tr>
</thead>
<tbody><?php foreach(db()->query('SELECT r.*,m.title media_title,u.full_name FROM reviews r JOIN media m ON m.id=r.media_id JOIN users u ON u.id=r.user_id ORDER BY r.id DESC LIMIT 500') as $r):?><tr>
<td><?=e($r['media_title'])?><br><?=e($r['full_name'])?></td>
<td>
<strong><?=e($r['title'])?></strong>
<p><?=nl2br(e($r['body']))?></p>
</td>
<td><?=e($r['status'])?></td>
<td>
<form class="cluster" method="post" action="actions.php"><?=csrf_field()?><input type="hidden" name="action" value="moderate">
<input type="hidden" name="entity" value="reviews">
<input type="hidden" name="id" value="<?=(int)$r['id']?>">
<select class="select" name="status" aria-label="Review status"><?php foreach(['pending','approved','hidden'] as $v):?><option <?=$r['status']===$v?'selected':''?> value="<?=$v?>"><?=ucfirst($v)?></option><?php endforeach?></select>
<button class="btn btn-ghost btn-sm">Save</button>
</form>
</td>
</tr><?php endforeach?></tbody>
</table>
</div>
</section><?php

admin_foot();

