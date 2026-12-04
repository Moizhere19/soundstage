<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

try {
    foreach (['type', 'q', 'genre', 'language', 'year', 'has_file', 'limit', 'id'] as $key) {
        if (isset($_GET[$key]) && !is_scalar($_GET[$key])) {
            json_response(['ok' => false, 'error' => 'Invalid query parameter.'], 400);
        }
    }
    $type = strtolower(trim((string) ($_GET['type'] ?? '')));
    $query = trim((string) ($_GET['q'] ?? ''));
    $genre = trim((string) ($_GET['genre'] ?? ''));
    $language = trim((string) ($_GET['language'] ?? ''));
    $year = (int) ($_GET['year'] ?? 0);
    $id = max(0, (int) ($_GET['id'] ?? 0));
    $hasFile = (int) ($_GET['has_file'] ?? 0);
    $limit = max(1, min(200, (int) ($_GET['limit'] ?? 20)));

    $where = ["m.deleted_at IS NULL", "m.status = 'published'"];
    $params = [];

    if ($id > 0) {
        $where[] = 'm.id = :id';
        $params[':id'] = $id;
    }

    if (in_array($type, ['music', 'video'], true)) {
        $where[] = 'm.media_type = :type';
        $params[':type'] = $type;
    }
    if ($query !== '') {
        $where[] = '(m.title LIKE :q1 OR a.name LIKE :q2 OR al.title LIKE :q3)';
        $params[':q1'] = '%' . $query . '%';
        $params[':q2'] = '%' . $query . '%';
        $params[':q3'] = '%' . $query . '%';
    }
    if ($genre !== '') {
        $where[] = 'g.name = :genre';
        $params[':genre'] = $genre;
    }
    if ($language !== '') {
        $where[] = 'l.name = :language';
        $params[':language'] = $language;
    }
    if ($year > 0) {
        $where[] = 'm.release_year = :year';
        $params[':year'] = $year;
    }
    if ($hasFile === 1) {
        $where[] = "m.file_path IS NOT NULL AND m.file_path <> ''";
    }

    $sql = "
        SELECT m.id, m.media_type, m.title, m.release_year, m.duration_sec, m.plays,
               m.file_path, m.thumbnail, m.is_featured, m.added_on,
               a.name AS artist_name, al.title AS album_title,
               g.name AS genre_name, l.name AS language_name,
               COALESCE(r.avg_rating, 0) AS avg_rating,
               COALESCE(r.rating_count, 0) AS rating_count
        FROM media m
        JOIN artists a ON a.id = m.artist_id
        LEFT JOIN albums al ON al.id = m.album_id
        LEFT JOIN genres g ON g.id = m.genre_id
        JOIN languages l ON l.id = m.language_id
        LEFT JOIN (
            SELECT media_id, ROUND(AVG(stars), 1) AS avg_rating, COUNT(*) AS rating_count
            FROM ratings
            GROUP BY media_id
        ) r ON r.media_id = m.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY m.added_on DESC, m.id DESC
        LIMIT :limit
    ";

    $statement = db()->prepare($sql);
    foreach ($params as $key => $value) {
        $statement->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    $rows = $statement->fetchAll();

    $data = array_map(static function (array $row): array {
        return [
            'id'               => (int) $row['id'],
            'type'             => $row['media_type'],
            'title'            => $row['title'],
            'artist'           => $row['artist_name'],
            'album'            => $row['album_title'],
            'genre'            => $row['genre_name'],
            'language'         => $row['language_name'],
            'year'             => (int) $row['release_year'],
            'duration'         => format_duration((int) $row['duration_sec']),
            'duration_seconds' => (int) $row['duration_sec'],
            'plays'            => (int) $row['plays'],
            'rating'           => (float) $row['avg_rating'],
            'rating_count'     => (int) $row['rating_count'],
            'thumbnail'        => $row['thumbnail'],
            'file'             => $row['file_path'],
            'stream_url'       => $row['file_path'] ? 'api/stream.php?id='.(int)$row['id'] : null,
            'featured'         => (bool) $row['is_featured'],
            'url'              => $row['media_type'] === 'video' ? 'video.html' : 'song.html',
        ];
    }, $rows);

    json_response([
        'ok'    => true,
        'count' => count($data),
        'data'  => $data,
    ]);
} catch (Throwable $exception) {
    json_response([
        'ok'    => false,
        'error' => APP_ENV === 'local' ? $exception->getMessage() : 'Could not load media',
    ], 500);
}
