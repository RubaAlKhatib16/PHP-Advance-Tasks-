<?php
require_once 'config.php';

$db = Database::getInstance();

$message = "";

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    die("Invalid employee ID.");
}

$sql = "SELECT * FROM employees WHERE id = ?";
$stmt = $db->query($sql, [$id]);
$employee = $stmt->fetch();

if (!$employee) {
    die("Employee not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = htmlspecialchars(trim($_POST['name']));
    $address = htmlspecialchars(trim($_POST['address']));
    $salary  = trim($_POST['salary']);

    if (empty($name) || empty($address) || empty($salary)) {
        $message = "All fields are required.";
    } elseif (!is_numeric($salary)) {
        $message = "Salary must be numeric.";
    } else {
        $sql = "UPDATE employees SET name = ?, address = ?, salary = ? WHERE id = ?";
        $db->query($sql, [$name, $address, $salary, $id]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Employee</title>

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

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #444;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 2px rgba(245,158,11,0.2);
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            background: #fee2e2;
            color: #991b1b;
            text-align: center;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: none;
            font-size: 15px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-update {
            background-color: #f59e0b;
            color: #fff;
        }

        .btn-update:hover {
            background-color: #d97706;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #4f80ff;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">

    <h2> Update Employee</h2>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($employee['name']); ?>" required>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($employee['address']); ?>" required>

        <label>Salary</label>
        <input type="number" name="salary" step="0.01"
               value="<?= htmlspecialchars($employee['salary']); ?>" required>

        <button type="submit" class="btn btn-update">Update Employee</button>
    </form>

    <a href="index.php" class="back-link">← Back to Employees List</a>

</div>

</body>
</html>
