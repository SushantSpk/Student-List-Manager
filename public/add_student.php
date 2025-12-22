<?php
require_once '../includes/header.php';

$error = '';
$success = '';

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . '|' . $email . '|' . implode(',', $skillsArray) . PHP_EOL;
    file_put_contents('../data/students.txt', $line, FILE_APPEND);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name'] ?? '');
        $email = $_POST['email'] ?? '';
        $skillsInput = $_POST['skills'] ?? '';

        if ($name === '' || $email === '' || $skillsInput === '') {
            throw new Exception('All fields are required.');
        }

        if (!validateEmail($email)) {
            throw new Exception('Invalid email format.');
        }

        $skillsArray = cleanSkills($skillsInput);

        saveStudent($name, $email, $skillsArray);

        $success = 'Student saved successfully.';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<section class="mid-section">
    <form method="POST">
        <input type="text" name="name" placeholder="Name">
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="skills" placeholder="Skills (comma separated)">
        <button type="submit">Save</button>

        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
    </form>
</section>

<?php
require_once '../includes/footer.php';
?>
