<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f6f9; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        h2 { text-align: center; color: #2c3e50; }
        form { margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #2c3e50; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #34495e; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: center; }
        .delete-btn { background: red; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h2>Student Management System</h2>

    <!-- Insert Form -->
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="enrollment_no" placeholder="Enrollment No" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="date" name="dob" required>
        <textarea name="hobbies" placeholder="Enter hobbies"></textarea>
        <button type="submit" name="save">Add Student</button>
    </form>

    <?php
    // Insert Data
    if (isset($_POST['save'])) {
        $name = $_POST['name'];
        $enrollment_no = $_POST['enrollment_no'];
        $email = $_POST['email'];
        $dob = $_POST['dob'];
        $hobbies = $_POST['hobbies'];

        $sql = "INSERT INTO students (name, enrollment_no, email, dob, hobbies) 
                VALUES ('$name', '$enrollment_no', '$email', '$dob', '$hobbies')";
        if ($conn->query($sql)) {
            echo "<p style='color:green;'>Student Added Successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
        }
    }

    // Delete Data
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM students WHERE id=$id");
        header("Location: index.php");
        exit();
    }

    // Search
    $search = "";
    if (isset($_POST['search'])) {
        $search = $_POST['search'];
    }

    $sql = "SELECT * FROM students WHERE name LIKE '%$search%' ORDER BY id DESC";
    $result = $conn->query($sql);
    ?>

    <!-- Search Form -->
    <form method="POST" action="">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Display Data -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Enrollment No</th>
            <th>Email</th>
            <th>DOB</th>
            <th>Hobbies</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['enrollment_no']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['dob']; ?></td>
            <td><?php echo $row['hobbies']; ?></td>
            <td>
                <a href="index.php?delete=<?php echo $row['id']; ?>">
                    <button class="delete-btn">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>