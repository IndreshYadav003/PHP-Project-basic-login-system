<div class="container mt-5" style="max-width: 500px;">
  <h2>Sign Up</h2>

  <?php if (!empty($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <form action="./server/request.php" method="POST">
    <input type="hidden" name="action" value="signup">

    <div class="form-group mb-3">
      <label for="username">Username</label>
      <input type="text" name="username" class="form-control" id="username" placeholder="Enter username" required>
    </div>

    <div class="form-group mb-3">
      <label for="email">Email</label>
      <input type="email" name="email" class="form-control" id="email" placeholder="Enter email" required>
    </div>

    <div class="form-group mb-3">
      <label for="password">Password</label>
      <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
    </div>

    <div class="form-group mb-3">
      <label for="address">User Address</label>
      <input type="text" name="address" class="form-control" id="address" placeholder="Enter user address" required>
    </div>

    <button type="submit" class="btn btn-primary">Sign Up</button>
    <a href="?login=true" class="btn btn-link">Already have an account? Login</a>
  </form>
</div>