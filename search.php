<?php
require 'includes/bootstrap.php';
require 'includes/catalog.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$q = substr(trim((string) ($_GET['q'] ?? '')), 0, 100);
$sql = CATALOG;
$params = [];
if ($q !== '') {
    $sql .= ' AND (l.item_name LIKE ? OR l.description LIKE ? OR c.name LIKE ?)';
    $params = array_fill(0, 3, '%' . $q . '%');
}
$sql .= ' ORDER BY l.created_at DESC, l.listing_id DESC LIMIT 8';
$results = [];
foreach (rows($sql, $params) as $item) {
    $results[] = [
        'id' => (int) $item['listing_id'],
        'name' => $item['item_name'],
        'category' => $item['category'],
        'price' => price($item),
        'photo' => photo($item)
    ];
}
echo json_encode($results, JSON_INVALID_UTF8_SUBSTITUTE);
