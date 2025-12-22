<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['portfolio'])) {
	try {
		$file = $_FILES['portfolio'];
		$allowed = ['pdf', 'jpg', 'jpeg', 'png'];
		$maxSize = 2 * 1024 * 1024;

		if ($file['error'] !== UPLOAD_ERR_OK) {
			throw new Exception('File upload error.');
		}

		$originalName = $file['name'];
		$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

		if (!in_array($ext, $allowed)) {
			throw new Exception('Invalid file format.');
		}

		if ($file['size'] > $maxSize) {
			throw new Exception('File too large.');
		}

		$uploadDir = __DIR__ . '/../uploads/';

		if (!is_dir($uploadDir)) {
			mkdir($uploadDir, 0777, true);
		}

		$base = preg_replace('/[^a-zA-Z0-9_-]/', '_',
			pathinfo($originalName, PATHINFO_FILENAME));

		$newName = strtolower($base) . '_' . time() . '.' . $ext;

		if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
			throw new Exception('Upload failed.');
		}

		$success = 'File uploaded successfully.';
	} catch (Exception $e) {
		$error = $e->getMessage();
	}
}
?>

<?php include '../includes/header.php'; ?>

<section class="mid-section">
	<form method="POST" enctype="multipart/form-data">
		<input type="file" name="portfolio">
		<button type="submit">Upload</button>

		<?php if ($error): ?>
			<p class="error"><?php echo htmlspecialchars($error); ?></p>
		<?php endif; ?>

		<?php if ($success): ?>
			<p class="success"><?php echo htmlspecialchars($success); ?></p>
		<?php endif; ?>
	</form>
</section>

<?php include '../includes/footer.php'; ?>