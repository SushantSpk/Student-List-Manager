<?php
require_once '../includes/header.php';

$file = '../data/students.txt';
?>

<section class="mid-section">
    <h2>Student List</h2>

    <?php
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES);

        foreach ($lines as $line) {
            list($name, $email, $skills) = explode('|', $line);
            $skillsArray = explode(',', $skills);

            echo "<p><strong>Name:</strong> $name</p>";
            echo "<p><strong>Email:</strong> $email</p>";
            echo "<p><strong>Skills:</strong></p><ul>";

            foreach ($skillsArray as $skill) {
                echo "<li>$skill</li>";
            }

            echo "</ul><hr>";
        }
    } else {
        echo "<p>No students found.</p>";
    }
    ?>
</section>

<?php
require_once '../includes/footer.php';
?>
