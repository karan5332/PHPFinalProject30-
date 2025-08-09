<?php
require '../includes/db.php';
require '../includes/header.php';

// Fetch all content
$stmt = $pdo->query("SELECT * FROM content ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<h2>About</h2>

<p>Welcome to our CRUD Application!  
This platform is a simple yet functional content management system built using PHP, MySQL, HTML, and CSS.  
Here, you can easily create, view, update, and delete posts.  
Registered users have the ability to manage and contribute content, making it an interactive and collaborative space.</p>

<hr>

<?php if (isset($_SESSION['user'])): ?>
  <p><a href="add_content.php">➕ Add New Post</a></p>
<?php endif; ?>

<?php if (count($posts) > 0): ?>
  <?php foreach ($posts as $post): ?>
    <div style="border:1px solid #d9c6c6ff; padding:10px; margin-bottom:10px;">
      <h3><?= htmlspecialchars($post['title']) ?></h3>
      <p><?= nl2br(htmlspecialchars($post['body'])) ?></p>
      <small>Posted on: <?= $post['created_at'] ?></small><br>

      <?php if (isset($_SESSION['user'])): ?>
        <a href="edit_content.php?id=<?= $post['id'] ?>">✏️ Edit</a> |
        <a href="../process/delete_content.php?id=<?= $post['id'] ?>" onclick="return confirm('Are you sure you want to delete this post?')">🗑 Delete</a>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p><em>No posts have been published yet. Be the first to add one!</em></p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
