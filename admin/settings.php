<?php
/** settings.php — this admin page's PHP queries and HTML. */
declare(strict_types=1);

require_once __DIR__.'/_common.php';

$page='settings';

    admin_head('Site settings');
?><form class="panel release-panel" action="actions.php" method="post"><?=csrf_field()?><input type="hidden" name="action" value="save">
<input type="hidden" name="entity" value="settings">
<div class="form-grid"><?php input_field('site_name','Site name',setting('site_name','SoundStage'),'text',true);
input_field('contact_email','Contact email',setting('contact_email'),'email');
?><div class="field span-2">
<label for="site_description">Site description</label>
<textarea class="textarea" id="site_description" name="site_description" maxlength="500"><?=e(setting('site_description','Music for every mood.'))?></textarea>
</div>
<label>
<input type="checkbox" name="review_moderation" <?=setting('review_moderation','1')==='1'?'checked':''?>> Approve reviews before publishing</label>
<label>
<input type="checkbox" name="maintenance" <?=setting('maintenance','0')==='1'?'checked':''?>> Maintenance mode</label>
</div>
<button class="btn btn-primary">Save settings</button>
</form>
<section class="panel release-panel">
<h2>Subscriber list</h2>
<p>Email interests are stored here. Sending announcements requires an email provider.</p>
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Email</th>
<th>Date</th>
</tr>
</thead>
<tbody><?php foreach(db()->query("SELECT email,created_at FROM subscriptions WHERE status='subscribed' ORDER BY id DESC LIMIT 500") as $r):?><tr>
<td><?=e($r['email'])?></td>
<td><?=e($r['created_at'])?></td>
</tr><?php endforeach?></tbody>
</table>
</div>
</section><?php
admin_foot();

