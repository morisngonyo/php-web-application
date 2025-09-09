<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>PHP CRUD App</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>User Management</h1>

  <!-- Add User Form -->
  <form method="post" action="create.php">
    <input type="text" name="name" placeholder="Enter name" required>
    <input type="email" name="email" placeholder="Enter email" required>
    <button type="submit">Add User</button>
  </form>

  <h2>Users List</h2>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users");
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>".$row['id']."</td>
          <td>".$row['name']."</td>
          <td>".$row['email']."</td>
          <td>
            <a href='update.php?id=".$row['id']."'>Edit</a> |
            <a href='delete.php?id=".$row['id']."' onclick='return confirm(\"Delete this user?\")'>Delete</a>
          </td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='4'>No users found</td></tr>";
    }
    ?>
  </table>
</body>
</html>
