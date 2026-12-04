<?php
/** albums.php: is admin page ka PHP aur HTML yahan edit karein. */
declare(strict_types=1);
require_once __DIR__.'/_common.php';

// 1. PHP: load this page's record and list.
$tab='albums';
$id=request_id('id',$_GET);
$row=$id?get_row('albums',$id,'id'):null;
$rows=db()->query('SELECT * FROM albums ORDER BY id DESC LIMIT 500')->fetchAll();
admin_head('Albums');
?>

<!-- 2. HTML: category navigation. -->
<nav class="cluster">
    <a class="btn btn-ghost" href="artists.php">Artists</a>
    <a class="btn btn-ghost" href="albums.php" aria-current="page">Albums</a>
    <a class="btn btn-ghost" href="genres.php">Genres</a>
    <a class="btn btn-ghost" href="languages.php">Languages</a>
    <a class="btn btn-ghost" href="years.php">Years</a>
</nav>

<!-- 3. HTML + PHP: add/edit album form. -->
<form class="panel release-panel" action="actions.php" method="post" enctype="multipart/form-data">
    <?=csrf_field()?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="entity" value="albums">
    <input type="hidden" name="id" value="<?=$id?>">
    <h2><?=$id?'Edit':'Add'?> album</h2>
    <div class="form-grid">
        <?php input_field('name','Album name',$row['title']??'','text',true); ?>
        <?php
        select_field('artist_id','Artist',db()->query('SELECT id,name FROM artists ORDER BY name')->fetchAll(),$row['artist_id']??0);
        input_field('release_year','Release year',$row['release_year']??date('Y'),'number',true);
        ?>
        <div class="field">
            <label for="image">Artwork (2 MB)</label>
            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        </div>
    </div>
    <button class="btn btn-primary">Save album</button>
    <?php if($id): ?>
        <a class="btn btn-ghost" href="albums.php">Add another</a>
    <?php endif; ?>
</form>

<!-- 4. HTML + PHP: existing albums and edit/delete controls. -->
<section class="panel">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($rows as $item): $itemId=(int)$item['id']; ?>
                <tr>
                    <td><?=e((string)$item['title'])?></td>
                    <td class="release-actions">
                        <a class="btn btn-ghost btn-sm" href="albums.php?id=<?=$itemId?>">Edit</a>
                        <?php action_form('delete','albums',$itemId,'Delete','Delete this unused category? Referenced categories cannot be deleted.'); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_foot(); ?>
