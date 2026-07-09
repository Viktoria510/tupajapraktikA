<?php
include "db.php";

if (isset($_POST['update'])) {
    $student_id = $_POST['student_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    
    $sql = "UPDATE students SET fullname=?, email=?, phone=? WHERE student_id=?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ssss", $fullname, $email, $phone, $student_id);

    if ($stmt->execute()) {
        echo "<h2>Student updated successfully</h2>";
    } else {
        echo "<h2>Error: " . $db->error . "</h2>";
    }
    
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Update Student</title>
</head>
<body>
    <h2>Update Student</h2>
    <form action="" method="post">
       <label>Student ID</label><br>
       <input type="text" name="student_id" required><br><br>

        <label>Fullname</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Email</label><br>
       <input type="email" name="email" required><br><br>

        <label>Phone Number</label><br>
       <input type="text" name="phone" required><br><br>

       <input type="submit" name="update" value="Update Student">
    </form>

    <br>
    <a href="dashboard.php">Back to dashboard</a>
</body>
</html>
