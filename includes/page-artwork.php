<?php
// Shared image selection only. Each page owns its HTML.
function artwork(?string $path):string{return safe_asset($path)??'assets/img/demo-record.svg';}
function collection_artwork(array $row,string $kind):string {
    $path=$row['image']??$row['cover']??null;
    if($path&&str_starts_with($path,'assets/uploads/')&&($custom=safe_asset($path)))return $custom;
    return 'assets/img/demo-record.svg';
}
function media_artwork(array $row): string {
    if($custom=safe_asset($row['thumbnail']??null))return $custom;
    return 'assets/img/demo-record.svg';
}
