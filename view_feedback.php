<?php
$conn = mysqli_connect("localhost", "root", "", "crispdm_db");
if (!$conn) { die("DB connection failed: " . mysqli_connect_error()); }

$result = mysqli_query($conn, "SELECT id, name, email, message, created_at FROM feedback ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Feedback List</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <nav>
    <a href="index.html" class="back-link">← Back to Main Page</a>
    <a href="contact.html" class="back-link" style="margin-left:12px;">Go to Contact</a>
  </nav>

  <section class="contact-page">
    <h2>Feedback Messages (from Database)</h2>

    <table class="crisp-table">
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th>
      </tr>

      <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?php echo htmlspecialchars($row["id"]); ?></td>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row["message"])); ?></td>
            <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No data found.</td></tr>
      <?php endif; ?>
    </table>
  </section>
</body>
</html>
<?php mysqli_close($conn); ?>
