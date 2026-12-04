<?php
/** years.php: is admin page ka PHP aur HTML yahan edit karein. */
declare(strict_types=1);
require_once __DIR__.'/_common.php';

// 1. PHP: load this page's record and list.
$tab='years';
$id=request_id('id',$_GET);
$row=$id?get_row('years',$id,'year_value'):null;
$rows=db()->query('SELECT * FROM years ORDER BY year_value DESC LIMIT 500')->fetchAll();
admin_head('Years');
?>

<!-- 2. HTML: category navigation. -->
<nav class="cluster">
    <a class="btn btn-ghost" href="artists.php">Artists</a>
    <a class="btn btn-ghost" href="albums.php">Albums</a>
    <a class="btn btn-ghost" href="genres.php">Genres</a>
    <a class="btn btn-ghost" href="languages.php">Languages</a>
    <a class="btn btn-ghost" href="years.php" aria-current="page">Years</a>
</nav>

<!-- 3. HTML + PHP: add/edit year form. -->
<form class="panel release-panel" action="actions.php" method="post" enctype="multipart/form-data">
    <?=csrf_field()?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="entity" value="years">
    <input type="hidden" name="id" value="<?=$id?>">
    <h2><?=$id?'Edit':'Add'?> year</h2>
    <div class="form-grid">
        <?php input_field('name','Year name',$row['year_value']??'','number',true); ?>
    </div>
    <button class="btn btn-primary">Save year</button>
    <?php if($id): ?>
        <a class="btn btn-ghost" href="years.php">Add another</a>
    <?php endif; ?>
</form>

<!-- 4. HTML + PHP: existing years and edit/delete controls. -->
<section class="panel">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($rows as $item): $itemId=(int)$item['year_value']; ?>
                <tr>
                    <td><?=e((string)$item['year_value'])?></td>
                    <td class="release-actions">
                        <a class="btn btn-ghost btn-sm" href="years.php?id=<?=$itemId?>">Edit</a>
                        <?php action_form('delete','years',$itemId,'Delete','Delete this unused category? Referenced categories cannot be deleted.'); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_foot(); ?>
