<?php
require_once 'auth.php';
require_role('teacher');
require_once 'db.php';

$assignment_id = (int)($_GET['assignment_id'] ?? 0);
if ($assignment_id <= 0) {
    header('Location: teacher_courses.php');
    exit;
}

$stmt = $pdo->prepare("
  SELECT a.id, a.title, a.course_id, c.title AS course_title
  FROM assignments a
  JOIN courses c ON c.id = a.course_id
  WHERE a.id = ? AND c.teacher_id = ?
");
$stmt->execute([$assignment_id, $_SESSION['user_id']]);
$assignment = $stmt->fetch();
if (!$assignment) {
    http_response_code(404);
    echo "Assignment not found";
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submission_id = (int)($_POST['submission_id'] ?? 0);
    $grade = trim($_POST['grade'] ?? '');
    $feedback = trim($_POST['feedback'] ?? '');

    if ($submission_id <= 0 || $grade === '') {
        $message = 'Συμπλήρωσε βαθμό.';
    } else {
        $stmt = $pdo->prepare("
          SELECT s.id
          FROM submissions s
          JOIN assignments a ON a.id = s.assignment_id
          JOIN courses c ON c.id = a.course_id
          WHERE s.id = ? AND a.id = ? AND c.teacher_id = ?
        ");
        $stmt->execute([$submission_id, $assignment_id, $_SESSION['user_id']]);
        $ok = $stmt->fetch();

        if (!$ok) {
            $message = 'Μη έγκυρη υποβολή.';
        } else {
            $stmt = $pdo->prepare("
              SELECT id FROM grades WHERE submission_id = ?
            ");
            $stmt->execute([$submission_id]);
            $existing = $stmt->fetch();

            if ($existing) {
                $stmt = $pdo->prepare("
                  UPDATE grades SET grade = ?, feedback = ?, teacher_id = ?, graded_at = CURRENT_TIMESTAMP
                  WHERE submission_id = ?
                ");
                $stmt->execute([$grade, $feedback, $_SESSION['user_id'], $submission_id]);
            } else {
                $stmt = $pdo->prepare("
                  INSERT INTO grades (submission_id, teacher_id, grade, feedback)
                  VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$submission_id, $_SESSION['user_id'], $grade, $feedback]);
            }

            $message = 'Ο βαθμός αποθηκεύτηκε!';
        }
    }
}

$stmt = $pdo->prepare("
  SELECT s.id AS submission_id, s.student_id, s.content, s.submitted_at,
         u.username,
         g.grade, g.feedback
  FROM submissions s
  JOIN users u ON u.id = s.student_id
  LEFT JOIN grades g ON g.submission_id = s.id
  WHERE s.assignment_id = ?
  ORDER BY s.submitted_at DESC
");
$stmt->execute([$assignment_id]);
$subs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Υποβολές / Βαθμολόγηση</title>
  <link rel="stylesheet" href="dash.css">
</head>
<body>

<header>
  <div class="logo">MY UNIVERSITY</div>
  <div class="user">
    <?php echo htmlspecialchars($_SESSION['username']); ?> (teacher)
    <a href="teacher_courses.php">Μαθήματα</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Αποσύνδεση</a>
  </div>
</header>

<main>
  <section class="welcome">
    <h1>Υποβολές / Βαθμολόγηση 📝</h1>
    <p>
      Μάθημα: <?php echo htmlspecialchars($assignment['course_title']); ?> —
      Εργασία: <?php echo htmlspecialchars($assignment['title']); ?>
    </p>
  </section>

  <?php if ($message !== ''): ?>
    <div class="welcome" style="margin-top:16px;">
      <p><?php echo htmlspecialchars($message); ?></p>
    </div>
  <?php endif; ?>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Υποβολές</h3>
      <?php if (!$subs): ?>
        <p>Δεν υπάρχει καμία υποβολή ακόμα.</p>
      <?php else: ?>
        <div style="display:grid; gap:12px; margin-top:12px;">
          <?php foreach ($subs as $s): ?>
            <div style="padding:12px; border:1px solid #e5e7eb; border-radius:12px;">
              <strong><?php echo htmlspecialchars($s['username']); ?></strong>
              <div style="font-size:14px; color:#475569; margin-top:6px;">
                Υποβλήθηκε: <?php echo htmlspecialchars($s['submitted_at']); ?>
              </div>
              <div style="margin-top:10px; white-space:pre-wrap;">
                <?php echo htmlspecialchars($s['content']); ?>
              </div>

              <div style="margin-top:12px; padding-top:12px; border-top:1px solid #e5e7eb;">
                <form method="post" style="display:grid; gap:8px;">
                  <input type="hidden" name="submission_id" value="<?php echo (int)$s['submission_id']; ?>">
                  <input type="number" step="0.01" name="grade" placeholder="Βαθμός (π.χ. 8.5)" value="<?php echo htmlspecialchars($s['grade'] ?? ''); ?>" required>
                  <textarea name="feedback" rows="3" placeholder="Σχόλια (προαιρετικό)"><?php echo htmlspecialchars($s['feedback'] ?? ''); ?></textarea>
                  <button type="submit" class="btn-primary">Αποθήκευση βαθμού</button>
                </form>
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
