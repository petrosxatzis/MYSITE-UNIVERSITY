<?php
require_once 'auth.php';
require_role('student');
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = (int)($_POST['course_id'] ?? 0);
    if ($course_id > 0) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO enrollments (course_id, student_id) VALUES (?, ?)");
        $stmt->execute([$course_id, $_SESSION['user_id']]);
        $message = 'Έγινε εγγραφή στο μάθημα!';
    }
}

$stmt = $pdo->query("
  SELECT c.id, c.title, c.description, u.username AS teacher_name
  FROM courses c
  JOIN users u ON u.id = c.teacher_id
  ORDER BY c.created_at DESC
");
$courses = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT course_id FROM enrollments WHERE student_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$enrolled = array_column($stmt->fetchAll(), 'course_id');
$enrolledMap = array_flip($enrolled);
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Φοιτητής | Μαθήματα</title>
  <link rel="stylesheet" href="dash.css">
</head>
<body>

<header>
  <div class="logo">MY UNIVERSITY</div>
  <div class="user">
    <?php echo htmlspecialchars($_SESSION['username']); ?> (student)
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Αποσύνδεση</a>
  </div>
</header>

<main>
  <section class="welcome">
    <h1>Διαθέσιμα Μαθήματα 🎒</h1>
    <p>Επίλεξε μάθημα για εγγραφή και μετά δες τις εργασίες.</p>
  </section>

  <?php if ($message !== ''): ?>
    <div class="welcome" style="margin-top:16px;">
      <p><?php echo htmlspecialchars($message); ?></p>
    </div>
  <?php endif; ?>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Λίστα Μαθημάτων</h3>

      <?php if (!$courses): ?>
        <p>Δεν υπάρχουν μαθήματα ακόμα.</p>
      <?php else: ?>
        <div style="display:grid; gap:10px; margin-top:12px;">
          <?php foreach ($courses as $c): ?>
            <div style="padding:12px; border:1px solid #e5e7eb; border-radius:12px;">
              <strong><?php echo htmlspecialchars($c['title']); ?></strong>
              <div style="color:#475569; font-size:14px; margin-top:6px;">
                Καθηγητής: <?php echo htmlspecialchars($c['teacher_name']); ?>
              </div>
              <div style="margin-top:8px; color:#475569; font-size:14px;">
                <?php echo nl2br(htmlspecialchars($c['description'] ?? '')); ?>
              </div>

              <div style="margin-top:10px; display:flex; gap:10px; align-items:center;">
                <?php if (isset($enrolledMap[$c['id']])): ?>
                  <span style="font-size:14px;">✅ Εγγεγραμμένος</span>
                  <a href="student_assignments.php?course_id=<?php echo (int)$c['id']; ?>">Εργασίες</a>
                <?php else: ?>
                  <form method="post" style="margin:0;">
                    <input type="hidden" name="course_id" value="<?php echo (int)$c['id']; ?>">
                    <button type="submit" class="btn-primary">Εγγραφή</button>
                  </form>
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
