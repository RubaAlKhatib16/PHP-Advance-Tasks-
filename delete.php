<?php
require_once 'config.php';
$db = Database::getInstance();
$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    echo "Invalid employee ID.";
    exit;
}
$sql = "DELETE FROM employees WHERE id = ?";
$db->query($sql, [$id]);
header("Location: index.php");
exit;
?>
