<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
 
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
 
        h1 {
            color: #333;
            margin-top: 0;
        }
 
        form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
 
        form input {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 0.9em;
            flex: 1;
            min-width: 130px;
        }
 
        form button {
            padding: 8px 18px;
            background: #333;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 0.9em;
            cursor: pointer;
        }
 
        form button:hover {
            background: #555;
        }
 
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
 
        th {
            background: #333;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 0.9em;
            text-transform: uppercase;
        }
 
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
        }
 
        tr:hover { background: #f9f9f9; }
        tr:nth-child(even) { background: #fafafa; }
        tr:nth-child(even):hover { background: #f0f0f0; }
 
        .count {
            margin-top: 15px;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    
</td>
    <p>
<a href="add.php" style="
display: inline-block;
padding: 10px 20px;
background: #4CAF50;
color: white;
text-decoration: none;
border-radius: 4px;
">Add Student</a>
</p>
<div class="container">
    <h1>Student List</h1>
 <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Year</th>
            <th>Date Added</th>
            <th>Action</th> 
        </tr>

        <?php include 'config.php';


$result = $conn->query("SELECT * FROM students");
?>
 
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['course']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= $row['year'] ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
    <a href="edit.php?id=<?= $row['id'] ?>" 
       style="color: #2196F3; text-decoration: none; margin-right: 10px;">Edit</a>
    <a href="delete.php?id=<?= $row['id'] ?>" 
   style="color: #f44336; text-decoration: none;"
   onclick="return confirm('Delete <?= htmlspecialchars(addslashes($row['name'])) ?>?')">Delete</a>
</td>
        </tr>
        <?php endwhile; ?>
    </table>
 
    <p class="count">Total: <?= $result->num_rows ?> student(s)</p>
</div>
</body>
</html>
