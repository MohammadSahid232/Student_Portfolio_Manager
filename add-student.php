<?php
include "includes/header.php";

/* ---------- REQUIRED FUNCTIONS ---------- */
function formatName($name) { return ucwords(strtolower(trim($name))); }
function validateEmail($email) { return filter_var($email, FILTER_VALIDATE_EMAIL); }
function cleanSkills($string) { $skills = explode(",", $string); return array_map("trim", $skills); }
function saveStudent($name, $email, $skillsArray) {
    $file = "students.txt";
    $skills = implode("|", $skillsArray);
    $data = "$name,$email,$skills\n";
    file_put_contents($file, $data, FILE_APPEND);
}

/* ---------- FORM HANDLING ---------- */
$error = "";
$success = "";
try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = formatName($_POST["name"]);
        $email = $_POST["email"];
        $skillsString = $_POST["skills"];
        if (empty($name) || empty($email) || empty($skillsString)) throw new Exception("All fields are required.");
        if (!validateEmail($email)) throw new Exception("Invalid email format.");
        $skillsArray = cleanSkills($skillsString);
        saveStudent($name, $email, $skillsArray);
        $success = "Student added successfully!";
    }
} catch (Exception $e) { $error = $e->getMessage(); }
?>

<div class="container">
    <h3>Add Student Info</h3>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="post">
        Name: <input type="text" name="name"><br>
        Email: <input type="text" name="email"><br>
        Skills (comma separated):<br>
        <input type="text" name="skills"><br><br>
        <button type="submit">Save Student</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
