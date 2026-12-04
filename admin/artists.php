<?php
/** artists.php: is admin page ka PHP aur HTML yahan edit karein. */
declare(strict_types=1);
require_once __DIR__.'/_common.php';

// 1. PHP: load this page's record and list.
$tab='artists';
$id=request_id('id',$_GET);
$row=$id?get_row('artists',$id,'id'):null;
$rows=db()->query('SELECT * FROM artists ORDER BY id DESC LIMIT 500')->fetchAll();
admin_head('Artists');
?>

<!-- 2. HTML: category navigation. -->
<nav class="cluster">
    <a class="btn btn-ghost" href="artists.php" aria-current="page">Artists</a>
    <a class="btn btn-ghost" href="albums.php">Albums</a>
    <a class="btn btn-ghost" href="genres.php">Genres</a>
    <a class="btn btn-ghost" href="languages.php">Languages</a>
    <a class="btn btn-ghost" href="years.php">Years</a>
</nav>

<!-- 3. HTML + PHP: add/edit artist form. -->
<form class="panel release-panel" action="actions.php" method="post" enctype="multipart/form-data">
    <?=csrf_field()?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="entity" value="artists">
    <input type="hidden" name="id" value="<?=$id?>">
    <h2><?=$id?'Edit':'Add'?> artist</h2>
    <div class="form-grid">
        <?php input_field('name','Artist name',$row['name']??'','text',true); ?>
        <?php input_field('genre','Artist category',$row['genre']??''); ?>
        <div class="field">
            <label for="bio">Biography</label>
            <textarea class="textarea" id="bio" name="bio"><?=e($row['bio']??'')?></textarea>
        </div>
        <label><input type="checkbox" name="verified" <?=!empty($row['verified'])?'checked':''?>> Verified</label>
        <div class="field">
            <label for="image">Artwork (2 MB)</label>
            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        </div>
    </div>
    <button class="btn btn-primary">Save artist</button>
    <?php if($id): ?>
        <a class="btn btn-ghost" href="artists.php">Add another</a>
    <?php endif; ?>
</form>

<!-- 4. HTML + PHP: existing artists and edit/delete controls. -->
<section class="panel">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($rows as $item): $itemId=(int)$item['id']; ?>
                <tr>
                    <td><?=e((string)$item['name'])?></td>
                    <td class="release-actions">
                        <a class="btn btn-ghost btn-sm" href="artists.php?id=<?=$itemId?>">Edit</a>
                        <?php action_form('delete','artists',$itemId,'Delete','Delete this unused category? Referenced categories cannot be deleted.'); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_foot(); ?>
