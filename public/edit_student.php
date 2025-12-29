<?php
require '../db/db.php';
include '../includes/header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = $pdo->prepare(
        "UPDATE students SET name=?, email=?, course=? WHERE id=?"
    );
    $update->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course'],
        $id
    ]);
    header('Location: students.php');
}
?>

<section class="mid-section">
<form method="POST">
    <input name="name" value="<?= $student['name'] ?>">
    <input name="email" value="<?= $student['email'] ?>">
    <input name="course" value="<?= $student['course'] ?>">
    <button>Update</button>
</form>
</section>

<?php include '../includes/footer.php'; ?>
