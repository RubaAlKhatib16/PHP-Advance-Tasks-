<?php
require_once 'config.php';

$db = Database::getInstance();
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    echo "Invalid employee ID.";
    exit;
}

$sql = "SELECT * FROM employees WHERE id = ?";
$stmt = $db->query($sql, [$id]);
$employee = $stmt->fetch();

if (!$employee) {
    echo "Employee not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Employee</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .row {
            margin-bottom: 18px;
        }

        .label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
        }

        .value {
            padding: 10px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            color: #333;
        }

        .actions {
            text-align: center;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin: 0 6px;
            font-weight: 500;
        }

        .btn-back {
            background: #4f80ff;
            color: #fff;
        }

        .btn-edit {
            background: #f59e0b;
            color: #fff;
        }

        .btn-back:hover {
            background: #3a6be0;
        }

        .btn-edit:hover {
            background: #d97706;
        }
    </style>
</head>

<body>

<div class="container">

    <h2> Employee Details</h2>

    <div class="row">
        <span class="label">ID</span>
        <div class="value"><?= htmlspecialchars($employee['id']); ?></div>
    </div>

    <div class="row">
        <span class="label">Name</span>
        <div class="value"><?= htmlspecialchars($employee['name']); ?></div>
    </div>

    <div class="row">
        <span class="label">Address</span>
        <div class="value"><?= htmlspecialchars($employee['address']); ?></div>
    </div>

    <div class="row">
        <span class="label">Salary</span>
        <div class="value">$<?= htmlspecialchars($employee['salary']); ?></div>
    </div>

    <div class="actions">
        <a href="index.php" class="btn btn-back">← Back</a>
        <a href="update.php?id=<?= $employee['id']; ?>" class="btn btn-edit"> Edit</a>
    </div>

</div>

</body>
</html>
