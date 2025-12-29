<?php
require '../db/db.php';
include '../includes/header.php';

$stmt = $pdo->query("SELECT * FROM students");
?>

<section class="mid-section">
<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php while ($row = $stmt->fetch()): ?>
<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['course']) ?></td>
    <td>
        <a href="edit_student.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete_student.php?id=<?= $row['id'] ?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</section>

<?php include '../includes/footer.php'; ?>