<?php
include "includes/header.php";

/* ---------- FILE UPLOAD FUNCTION ---------- */
function uploadPortfolioFile($file) {
    $allowedTypes = ["application/pdf", "image/jpeg", "image/png"];
    $maxSize = 2 * 1024 * 1024; // 2MB
    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
    if ($file["error"] !== 0) { throw new Exception("File upload error."); }
    if (!in_array($file["type"], $allowedTypes)) { throw new Exception("Only PDF, JPG, PNG files allowed."); }
    if ($file["size"] > $maxSize) { throw new Exception("File size exceeds 2MB."); }

    $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $ext;
    if (!move_uploaded_file($file["tmp_name"], $uploadDir . $newName)) {
        throw new Exception("Failed to move uploaded file.");
    }

    return $newName;
}

$error = "";
$success = "";
try {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["portfolio"])) {
        $filename = uploadPortfolioFile($_FILES["portfolio"]);
        $success = "File '$filename' uploaded successfully!";
    }
} catch (Exception $e) { $error = $e->getMessage(); }
?>

<div class="container">
    <h3>Upload Portfolio</h3>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        Select File:
        <input type="file" name="portfolio" required><br><br>
        <button type="submit">Upload</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
