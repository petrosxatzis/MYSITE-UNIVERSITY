<?php
require_once 'auth.php';
require_role('teacher');
require_once 'db.php';

$course_id = (int)($_GET['course_id'] ?? 0);
if ($course_id <= 0) {
    header('Location: teacher_courses.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, title FROM courses WHERE id = ? AND teacher_id = ?");
$stmt->execute([$course_id, $_SESSION['user_id']]);
$course = $stmt->fetch();
if (!$course) {
    http_response_code(404);
    echo "Course not found";
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $due_date = $_POST['due_date'] ?? null;
    if ($due_date === '') $due_date = null;

    if ($title === '') {
        $message = 'Συμπλήρωσε τίτλο εργασίας.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO assignments (course_id, title, details, due_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$course_id, $title, $details, $due_date]);
        $message = 'Η εργασία δημιουργήθηκε!';
    }
}

$stmt = $pdo->prepare("SELECT id, title, details, due_date, created_at FROM assignments WHERE course_id = ? ORDER BY created_at DESC");
$stmt->execute([$course_id]);
$assignments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Καθηγητής | Εργασίες</title>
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
    <h1>Εργασίες για: <?php echo htmlspecialchars($course['title']); ?> 📌</h1>
    <p>Δημιουργία και διαχείριση εργασιών του μαθήματος.</p>
  </section>

  <?php if ($message !== ''): ?>
    <div class="welcome" style="margin-top:16px;">
      <p><?php echo htmlspecialchars($message); ?></p>
    </div>
  <?php endif; ?>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Νέα Εργασία</h3>
      <form method="post" style="margin-top:12px; display:grid; gap:10px;">
        <input type="text" name="title" placeholder="Τίτλος εργασίας" required>
        <textarea name="details" placeholder="Περιγραφή/οδηγίες (προαιρετικό)" rows="4"></textarea>
        <input type="date" name="due_date">
        <button type="submit" class="btn-primary">Δημιουργία</button>
      </form>
    </div>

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
                <a href="teacher_submissions.php?assignment_id=<?php echo (int)$a['id']; ?>">
                  Υποβολές / Βαθμολόγηση
                </a>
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
