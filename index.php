<?php
require_once 'config.php';
$db = Database::getInstance();

$stmt = $db->query("SELECT * FROM employees");
$employees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees List</title>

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
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }

        .btn-add {
            background-color: #4f80ff;
            color: #fff;
        }

        .btn-add:hover {
            background-color: #3a6be0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #f1f3f6;
            color: #444;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background-color: #f9fafb;
        }

        .actions a {
            margin: 0 4px;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 13px;
            text-decoration: none;
            color: #fff;
        }

        .btn-view {
            background-color: #22c55e;
        }

        .btn-edit {
            background-color: #f59e0b;
        }

        .btn-delete {
            background-color: #ef4444;
        }

        .btn-view:hover { background-color: #16a34a; }
        .btn-edit:hover { background-color: #d97706; }
        .btn-delete:hover { background-color: #dc2626; }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            table, thead, tbody, th, td, tr {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <h2> Employees List</h2>
        <a href="create.php" class="btn btn-add"> Add Employee</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Salary</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php if (!empty($employees)): ?>
            <?php foreach ($employees as $emp): ?>
                <tr>
                    <td><?= htmlspecialchars($emp['id']); ?></td>
                    <td><?= htmlspecialchars($emp['name']); ?></td>
                    <td><?= htmlspecialchars($emp['address']); ?></td>
                    <td>$<?= htmlspecialchars($emp['salary']); ?></td>
                    <td class="actions">
                        <a class="btn-view" href="read.php?id=<?= $emp['id']; ?>">View</a>
                        <a class="btn-edit" href="update.php?id=<?= $emp['id']; ?>">Edit</a>
                        <a class="btn-delete"
                           href="delete.php?id=<?= $emp['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this employee?');">
                           Delete
                        </a>
                        
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="empty">No employees found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
