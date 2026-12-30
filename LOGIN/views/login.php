      <h1>Welcome back</h1>
      <p class="subtitle">Log in to continue</p>

      <?php if ($message !== ""): ?>
        <p class="success"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>
      <?php if ($error !== ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post" action="index.php">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Enter your name" required />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required />

        <button type="submit">Login</button>
      </form>

      <p class="bottom-text">No account? <a href="index.php?page=register">Register</a></p>
