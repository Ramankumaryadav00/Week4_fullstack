<?php
require_once __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id || $id < 1) {
    exit('Invalid course ID.');
}

$stmt = $pdo->prepare(
    "SELECT CourseName FROM Courses WHERE CourseID = ?"
);
$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    exit('Course not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        "DELETE FROM Courses WHERE CourseID = ?"
    );
    $stmt->execute([$id]);

    header('Location: index.php#subjects');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Delete Course | BicHub Nepal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="section-padding">
    <div class="container">
        <div class="edit-panel">

            <h2>Delete Course</h2>

            <p>Are you sure you want to delete this course?</p>

            <h3>
                <?= htmlspecialchars(
                    $course['CourseName'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </h3>

            <form method="post" class="edit-form">

                <input type="hidden"
                       name="id"
                       value="<?= (int) $id ?>">

                <button type="submit" class="btn"
                        style="background: #c0392b; color: white;">
                    Yes, Delete Course
                </button>

                <a href="index.php#subjects">
                    Cancel
                </a>

            </form>

        </div>
    </div>
</section>

</body>
</html>