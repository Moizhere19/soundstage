<?php
/** index.php — this admin page's PHP queries and HTML. */
declare(strict_types=1);

require_once __DIR__.'/_common.php';

$page='index';

    admin_head('Dashboard');
?><div class="grid-4"><?php foreach(['music'=>'Songs','video'=>'Videos'] as $type=>$label){
    $s=db()->prepare('SELECT COUNT(*) FROM media WHERE media_type=? AND deleted_at IS NULL');
    $s->execute([$type]);
    ?><section class="stat-card">
<h2><?=(int)$s->fetchColumn()?></h2>
<p><?=e($label)?></p>
</section><?php }
 foreach(['users'=>'Users','reviews'=>'Reviews'] as $table=>$label){
    ?><section class="stat-card">
<h2><?=(int)db()->query("SELECT COUNT(*) FROM `$table`")->fetchColumn()?></h2>
<p><?=e($label)?></p>
</section><?php }
?></div>
<section class="panel release-panel">
<h2>Recent activity</h2>
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Action</th>
<th>Item</th>
<th>Date</th>
</tr>
</thead>
<tbody><?php foreach(db()->query('SELECT action,entity,entity_id,created_at FROM audit_events ORDER BY id DESC LIMIT 25') as $r):?><tr>
<td><?=e($r['action'])?></td>
<td><?=e($r['entity'])?> #<?=(int)$r['entity_id']?></td>
<td><?=e($r['created_at'])?></td>
</tr><?php endforeach?></tbody>
</table>
</div>
</section><?php

admin_foot();

