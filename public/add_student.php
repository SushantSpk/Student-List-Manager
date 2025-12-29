<?php
require '../db/db.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course']
    ]);
    header('Location: students.php');
}
?>

<section class="mid-section">
<form method="POST">
    <label for="name">Name:</label>
    <input name="name" placeholder="Enter Your Name">
    <label for="email">E-mail:</label>
    <input name="email" placeholder="Enter Your Email">
    <label for="course">Course:</label>
    <input name="course" placeholder="Enter Your Course">
    <button>Add</button>
</form>
</section>

<?php include '../includes/footer.php'; ?>
