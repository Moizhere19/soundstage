<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

try {
    $pdo = db();

    $artists = $pdo->query(
        "SELECT a.id, a.name, a.genre, a.image, a.verified,
                COUNT(m.id) AS media_count
         FROM artists a
         LEFT JOIN media m ON m.artist_id = a.id AND m.deleted_at IS NULL AND m.status = 'published'
         GROUP BY a.id, a.name, a.genre, a.image, a.verified
         ORDER BY a.name"
    )->fetchAll();

    $albums = $pdo->query(
        "SELECT al.id, al.title, al.release_year, al.cover,
                ar.name AS artist_name,
                COUNT(m.id) AS track_count
         FROM albums al
         JOIN artists ar ON ar.id = al.artist_id
         LEFT JOIN media m ON m.album_id = al.id AND m.deleted_at IS NULL AND m.status = 'published'
         GROUP BY al.id, al.title, al.release_year, al.cover, ar.name
         ORDER BY al.release_year DESC, al.title"
    )->fetchAll();

    $genres = $pdo->query(
        "SELECT g.id, g.name, COUNT(m.id) AS media_count
         FROM genres g
         LEFT JOIN media m ON m.genre_id = g.id AND m.deleted_at IS NULL AND m.status = 'published'
         GROUP BY g.id, g.name ORDER BY g.name"
    )->fetchAll();

    $languages = $pdo->query(
        "SELECT l.id, l.name, COUNT(m.id) AS media_count
         FROM languages l
         LEFT JOIN media m ON m.language_id = l.id AND m.deleted_at IS NULL AND m.status = 'published'
         GROUP BY l.id, l.name ORDER BY l.id"
    )->fetchAll();

    $years = $pdo->query(
        "SELECT release_year AS year, COUNT(*) AS media_count
         FROM media WHERE deleted_at IS NULL AND status = 'published'
         GROUP BY release_year ORDER BY release_year DESC"
    )->fetchAll();

    json_response([
        'ok'        => true,
        'artists'   => $artists,
        'albums'    => $albums,
        'genres'    => $genres,
        'languages' => $languages,
        'years'     => $years,
    ]);
} catch (Throwable $exception) {
    json_response([
        'ok'    => false,
        'error' => APP_ENV === 'local' ? $exception->getMessage() : 'Could not load catalog',
    ], 500);
}
