<?php
$host = "localhost";
$user = "root";
$pass = "root1"; 
$db   = "cruds_app";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. CREATE: Add User
if (isset($_POST['add_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    
    $stmt = $conn->prepare("INSERT IGNORE INTO users (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();
    header("Location: index.php");
    exit();
}

if (isset($_GET['remove']) && !empty($_GET['remove'])) {
    $nameToDelete = $_GET['remove']; // This is now a string, not a number
    
    $stmt = $conn->prepare("DELETE FROM users WHERE name = ?");
    $stmt->bind_param("s", $nameToDelete); // "s" means string
    
    if ($stmt->execute()) {
        header("Location: index.php?msg=deleted");
    } else {
        header("Location: index.php?msg=error");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            padding: 40px; 
        }
        .container { 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 600px; 
        }
        h2 { 
            border-bottom: 2px solid #007bff; 
            padding-bottom: 10px; 
            color: #333; 
            margin-top: 0; 
        }
        .form-box { 
            background: #f8f9fa; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 30px; 
            border: 1px solid #ddd; 
        }
        input { 
            padding: 12px; 
            margin: 5px; 
            width: calc(45% - 24px); 
            border: 1px solid #ccc; 
            border-radius: 6px; 
        }
        button { 
            padding: 12px 24px; 
            background: #007bff; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold; 
            width: 100%; 
            margin-top: 10px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        th, td { 
            padding: 15px; 
            text-align: left; 
            border-bottom: 1px solid #eee; 
        }
        th { 
            background: #007bff; color: white; 
            text-transform: uppercase; 
            font-size: 13px; 
        }
        .btn-remove { 
            background: #dc3545; 
            color: white; 
            padding: 8px 16px; 
            text-decoration: none; 
            border-radius: 6px; 
            font-size: 13px; 
            font-weight: bold; 
        }
        .success { 
            color: #28a745; 
            background: #d4edda; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
        }
    </style>
</head>
<body>

<div class="container">
    <h2>User Add List</h2>
    
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="success">✅ User removed!</div>
    <?php endif; ?>

    <div class="form-box">
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit" name="add_user">Add to Database</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Manage</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM users"); 
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>";
                // Sending the NAME in the URL instead of an ID
                echo "<a href='?remove=" . urlencode($row['name']) . "' class='btn-remove' onclick=\"return confirm('Remove " . addslashes($row['name']) . "?')\">Remove</a>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>