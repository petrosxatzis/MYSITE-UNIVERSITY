<?php
require_once 'auth.php';
require_role('student');
require_once 'db.php';

$assignment_id = (int)($_GET['assignment_id'] ?? 0);
if ($assignment_id <= 0) {
    header('Location: student_courses.php');
    exit;
}

$stmt = $pdo->prepare("
  SELECT a.id, a.title, a.course_id
  FROM assignments a
  WHERE a.id = ?
");
$stmt->execute([$assignment_id]);
$assignment = $stmt->fetch();
if (!$assignment) {
    http_response_code(404);
    echo "Assignment not found";
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM enrollments WHERE course_id = ? AND student_id = ?");
$stmt->execute([$assignment['course_id'], $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    header('Location: student_courses.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM submissions WHERE assignment_id = ? AND student_id = ?");
$stmt->execute([$assignment_id, $_SESSION['user_id']]);
if ($stmt->fetch()) {
    header('Location: student_assignments.php?course_id=' . (int)$assignment['course_id']);
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');
    if ($content === '') {
        $message = 'Γράψε το κείμενο της υποβολής.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO submissions (assignment_id, student_id, content) VALUES (?, ?, ?)");
        $stmt->execute([$assignment_id, $_SESSION['user_id'], $content]);
        header('Location: student_assignments.php?course_id=' . (int)$assignment['course_id']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Υποβολή Εργασίας</title>
  <link rel="stylesheet" href="dash.css">
</head>
<body>

<header>
  <div class="logo">MY UNIVERSITY</div>
  <div class="user">
    <?php echo htmlspecialchars($_SESSION['username']); ?> (student)
    <a href="student_courses.php">Μαθήματα</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Αποσύνδεση</a>
  </div>
</header>

<main>
  <section class="welcome">
    <h1>Υποβολή: <?php echo htmlspecialchars($assignment['title']); ?> ✅</h1>
    <p>Γράψε την απάντησή σου και πάτα υποβολή.</p>
  </section>

  <?php if ($message !== ''): ?>
    <div class="welcome" style="margin-top:16px;">
      <p><?php echo htmlspecialchars($message); ?></p>
    </div>
  <?php endif; ?>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Φόρμα Υποβολής</h3>
      <form method="post" style="margin-top:12px; display:grid; gap:10px;">
        <textarea name="content" rows="8" placeholder="Γράψε εδώ την υποβολή σου..." required></textarea>
        <button type="submit" class="btn-primary">Υποβολή</button>
      </form>
    </div>
  </section>
</main>

</body>
</html>
