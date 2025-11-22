<?php
// Provide a PDO instance as $pdo using the Database class at project root
require_once __DIR__ . '/../database.php';

$db = new Database();
$pdo = $db->getConnection();

if ($pdo instanceof PDO) {
	$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}

?>

