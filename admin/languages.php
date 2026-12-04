<?php
/** languages.php: is admin page ka PHP aur HTML yahan edit karein. */
declare(strict_types=1);
require_once __DIR__.'/_common.php';

// 1. PHP: load this page's record and list.
$tab='languages';
$id=request_id('id',$_GET);
$row=$id?get_row('languages',$id,'id'):null;
$rows=db()->query('SELECT * FROM languages ORDER BY id DESC LIMIT 500')->fetchAll();
admin_head('Languages');
?>

<!-- 2. HTML: category navigation. -->
<nav class="cluster">
    <a class="btn btn-ghost" href="artists.php">Artists</a>
    <a class="btn btn-ghost" href="albums.php">Albums</a>
    <a class="btn btn-ghost" href="genres.php">Genres</a>
    <a class="btn btn-ghost" href="languages.php" aria-current="page">Languages</a>
    <a class="btn btn-ghost" href="years.php">Years</a>
</nav>

<!-- 3. HTML + PHP: add/edit language form. -->
<form class="panel release-panel" action="actions.php" method="post" enctype="multipart/form-data">
    <?=csrf_field()?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="entity" value="languages">
    <input type="hidden" name="id" value="<?=$id?>">
    <h2><?=$id?'Edit':'Add'?> language</h2>
    <div class="form-grid">
        <?php input_field('name','Language name',$row['name']??'','text',true); ?>
    </div>
    <button class="btn btn-primary">Save language</button>
    <?php if($id): ?>
        <a class="btn btn-ghost" href="languages.php">Add another</a>
    <?php endif; ?>
</form>

<!-- 4. HTML + PHP: existing languages and edit/delete controls. -->
<section class="panel">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($rows as $item): $itemId=(int)$item['id']; ?>
                <tr>
                    <td><?=e((string)$item['name'])?></td>
                    <td class="release-actions">
                        <a class="btn btn-ghost btn-sm" href="languages.php?id=<?=$itemId?>">Edit</a>
                        <?php action_form('delete','languages',$itemId,'Delete','Delete this unused category? Referenced categories cannot be deleted.'); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_foot(); ?>
