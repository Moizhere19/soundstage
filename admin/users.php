<?php
/** users.php — this admin page's PHP queries and HTML. */
declare(strict_types=1);

require_once __DIR__.'/_common.php';

$page='users';

    $id=request_id('id',$_GET);
$row=$id?get_row('users',$id):null;
admin_head('Users');
?><form class="panel release-panel" action="actions.php" method="post"><?=csrf_field()?><input type="hidden" name="action" value="save">
<input type="hidden" name="entity" value="users">
<input type="hidden" name="id" value="<?=$id?>">
<h2><?=$id?'Edit user':'Add user'?></h2>
<div class="form-grid"><?php foreach(['full_name'=>'Full name','email'=>'Email','phone'=>'Phone','address'=>'Address'] as $k=>$label)input_field($k,$label,$row[$k]??'',$k==='email'?'email':'text',in_array($k,['full_name','email'],true));
input_field('password',$id?'New password (leave blank to keep)':'Password (12+ characters)','','password',!$id);
select_field('role','Role',array_map(fn($v)=>['id'=>$v,'name'=>ucfirst($v)],['user','editor','admin']),$row['role']??'user');
select_field('status','Status',array_map(fn($v)=>['id'=>$v,'name'=>ucfirst($v)],['active','pending','suspended']),$row['status']??'active');
?></div>
<button class="btn btn-primary">Save user</button>
</form>
<section class="panel">
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody><?php foreach(db()->query('SELECT id,full_name,email,role,status FROM users ORDER BY id DESC LIMIT 500') as $r):?><tr>
<td><?=e($r['full_name'])?></td>
<td><?=e($r['email'])?></td>
<td><?=e($r['role'])?></td>
<td><?=e($r['status'])?></td>
<td class="release-actions">
<a class="btn btn-ghost btn-sm" href="?id=<?=(int)$r['id']?>">Edit</a><?php if((int)$r['id']!==(int)$admin_user['id'])action_form('suspend','users',(int)$r['id'],'Suspend','Suspend this account? It can be reactivated later.');
?></td>
</tr><?php endforeach?></tbody>
</table>
</div>
</section><?php

admin_foot();

