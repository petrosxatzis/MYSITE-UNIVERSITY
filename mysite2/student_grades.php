<?php
require_once 'auth.php';
require_role('student');
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Βαθμολογία | Student</title>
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
    <h1>Βαθμολογία 📊</h1>
    <p>Η προβολή βαθμολογιών θα συνδεθεί με τις υποβολές εργασιών.</p>
  </section>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Δεν υπάρχουν καταχωρημένοι βαθμοί</h3>
      <p>Όταν ο καθηγητής βαθμολογήσει τις υποβολές σου, θα εμφανίζονται εδώ.</p>
    </div>
  </section>
</main>

</body>
</html>
