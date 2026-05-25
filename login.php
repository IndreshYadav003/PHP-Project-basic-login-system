<div class="container mt-5" style="max-width: 500px;">
  <h2>Login</h2>

  <?php if (!empty($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <form action="./server/request.php" method="POST">
    <input type="hidden" name="action" value="login">

    <div class="form-group mb-3">
      <label for="email">Email</label>
      <input type="email" name="email" class="form-control" id="email" placeholder="Enter email" required>
    </div>

    <div class="form-group mb-3">
      <label for="password">Password</label>
      <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
    </div>

    <button type="submit" class="btn btn-primary">Login</button>
    <a href="?signup=true" class="btn btn-link">Don't have an account? Sign Up</a>
  </form>
</div>