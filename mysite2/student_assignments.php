<?php
require_once 'auth.php';
require_role('student');
require_once 'db.php';

$course_id = (int)($_GET['course_id'] ?? 0);
if ($course_id <= 0) {
    header('Location: student_courses.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, title FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();
if (!$course) {
    http_response_code(404);
    echo "Course not found";
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM enrollments WHERE course_id = ? AND student_id = ?");
$stmt->execute([$course_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    header('Location: student_courses.php');
    exit;
}

$stmt = $pdo->prepare("
  SELECT a.id, a.title, a.details, a.due_date, a.created_at,
         s.id AS submission_id, s.submitted_at
  FROM assignments a
  LEFT JOIN submissions s
    ON s.assignment_id = a.id AND s.student_id = ?
  WHERE a.course_id = ?
  ORDER BY a.created_at DESC
");
$stmt->execute([$_SESSION['user_id'], $course_id]);
$assignments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Φοιτητής | Εργασίες</title>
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
    <h1>Εργασίες: <?php echo htmlspecialchars($course['title']); ?> 📝</h1>
    <p>Δες τις εργασίες και κάνε υποβολή.</p>
  </section>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Λίστα Εργασιών</h3>

      <?php if (!$assignments): ?>
        <p>Δεν υπάρχει καμία εργασία ακόμα.</p>
      <?php else: ?>
        <div style="display:grid; gap:10px; margin-top:12px;">
          <?php foreach ($assignments as $a): ?>
            <div style="padding:12px; border:1px solid #e5e7eb; border-radius:12px;">
              <strong><?php echo htmlspecialchars($a['title']); ?></strong>
              <div style="margin-top:6px; color:#475569; font-size:14px;">
                <?php echo nl2br(htmlspecialchars($a['details'] ?? '')); ?>
              </div>
              <div style="margin-top:8px; font-size:14px;">
                Προθεσμία: <?php echo htmlspecialchars($a['due_date'] ?? '—'); ?>
              </div>

              <div style="margin-top:10px;">
                <?php if (!empty($a['submission_id'])): ?>
                  ✅ Υποβλήθηκε: <?php echo htmlspecialchars($a['submitted_at']); ?>
                <?php else: ?>
                  <a href="submit.php?assignment_id=<?php echo (int)$a['id']; ?>">Υποβολή</a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </section>
</main>

</body>
</html>
