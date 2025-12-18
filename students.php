<?php
include "includes/header.php";
$file = "students.txt";
?>

<div class="container">
    <h3>Student List</h3>

    <?php
    if (!file_exists($file)) {
        echo "<p>No students found.</p>";
    } else {
        $lines = file($file, FILE_IGNORE_NEW_LINES);
        foreach ($lines as $line) {
            list($name, $email, $skills) = explode(",", $line);
            $skillsArray = explode("|", $skills);
            echo '<div class="student-card">';
            echo "<strong>Name:</strong> $name <br>";
            echo "<strong>Email:</strong> $email <br>";
            echo "<strong>Skills:</strong> " . implode(", ", $skillsArray);
            echo '</div>';
        }
    }
    ?>
</div>

<?php include "includes/footer.php"; ?>
