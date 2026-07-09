<?php
include "db.php";

$row = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM students WHERE id=?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<h2>Student Not Found!</h2>";
    }

    $stmt->close();
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM students WHERE id=?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<h2>Student Deleted Successfully!</h2>";
        $row = null;
    } else {
        echo "<h2>Error: " . $db->error . "</h2>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Student</title>
</head>
<body>

    <h2>Delete Student</h2>

    <?php if ($row): ?>
        <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($row['fullname']); ?></strong> (Student ID: <?php echo htmlspecialchars($row['student_id']); ?>)?</p>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
            <input type="submit" name="delete" value="Delete Student">
        </form>
    <?php elseif (!isset($_POST['delete'])): ?>
        <p>No student selected. Go to <a href="view_students.php">View Students</a> and click Delete next to a student.</p>
    <?php endif; ?>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
