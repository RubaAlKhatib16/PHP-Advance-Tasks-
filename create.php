<?php
require_once 'config.php';

$db = Database::getInstance();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = htmlspecialchars(trim($_POST['name']));
    $address = htmlspecialchars(trim($_POST['address']));
    $salary  = trim($_POST['salary']);

    if (empty($name) || empty($address) || empty($salary)) {
        $message = "All fields are required.";
    } elseif (!is_numeric($salary)) {
        $message = "Salary must be a number.";
    } else {
        $sql = "INSERT INTO employees (name, address, salary) VALUES (?, ?, ?)";
        $db->query($sql, [$name, $address, $salary]);
        $message = "Employee added successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee</title>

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

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
        }

        .error {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .success {
            background-color: #dcfce7;
            color: #166534;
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
            border-radius: 6px;
            border: 1px solid #d1d5db;
            margin-bottom: 18px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #4f80ff;
            box-shadow: 0 0 0 2px rgba(79,128,255,0.2);
        }

        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
        }

        .btn-submit {
            background-color: #4f80ff;
            color: #fff;
        }

        .btn-submit:hover {
            background-color: #3a6be0;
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

    <h2> Add New Employee</h2>

    <?php if ($message): ?>
        <div class="message <?= str_contains($message, 'successfully') ? 'success' : 'error'; ?>">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Address</label>
        <input type="text" name="address" required>

        <label>Salary</label>
        <input type="number" name="salary" step="0.01" required>

        <button type="submit" class="btn btn-submit">Create Employee</button>
    </form>

    <a href="index.php" class="back-link">← Back to Employees List</a>

</div>

</body>
</html>
