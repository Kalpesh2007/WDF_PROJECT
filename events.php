<?php
require_once __DIR__ . '/../php/config.php';
$res = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Events</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <header><h1>Events</h1><nav><a href="index.html">Home</a></nav></header>
  <main class="container">
    <?php if (count($events) === 0): ?>
      <p>No events.</p>
    <?php else: ?>
      <ul>
        <?php foreach ($events as $e): ?>
          <li><strong><?php echo htmlspecialchars($e['title']); ?></strong> — <?php echo htmlspecialchars($e['event_date']); ?>
           (<?php echo htmlspecialchars($e['venue']); ?>)</li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>
</body>
</html>
