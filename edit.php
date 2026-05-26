<?php

include 'db.php';

$id = $_GET['id'];

$query = "SELECT * FROM students WHERE id=$id";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $updateQuery = "UPDATE students
                    SET name='$name',
                        email='$email',
                        course='$course'
                    WHERE id=$id";

    mysqli_query($conn, $updateQuery);

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Edit Student</h1>

<form method="POST">

<input type="text"
       name="name"
       value="<?php echo $row['name']; ?>"
       required>

<input type="email"
       name="email"
       value="<?php echo $row['email']; ?>"
       required>

<input type="text"
       name="course"
       value="<?php echo $row['course']; ?>"
       required>

<button type="submit" name="update">
    Update Student
</button>

</form>

</div>

</body>
</html>