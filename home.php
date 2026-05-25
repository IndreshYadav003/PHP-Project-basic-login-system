<div class="container mt-5">
  <ing src="./public/bg.png" alt="Home Image" class="img-fluid mb-4">
  <?php if (!empty($_SESSION['user']['username'])): ?>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?>!</h2>
    <p class="text-muted">Logged in as <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
    <hr>
    <h4>Recent Questions</h4>
    <p class="text-muted">No questions yet. Be the first to ask!</p>
  <?php else: ?>
    <div class="text-center py-5">
      <h1>Welcome to Questions Discus</h1>
      <p class="lead">Ask questions, share knowledge, get answers.</p>
      <a href="?signup=true" class="btn btn-primary me-2">Get Started</a>
      <a href="?login=true" class="btn btn-outline-secondary">Login</a>
    </div>
  <?php endif; ?>
</div>