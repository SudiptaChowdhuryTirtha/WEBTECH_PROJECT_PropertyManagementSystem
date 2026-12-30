      <h1>Create account</h1>
      <p class="subtitle">Register as a renter or an owner</p>

      <form method="post" action="index.php?page=register">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" maxlength="100" required />
        <?php if (isset($errors["name"])): ?><p class="error"><?= $errors["name"] ?></p><?php endif; ?>

        <label for="email">Email (optional)</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" maxlength="150" />
        <?php if (isset($errors["email"])): ?><p class="error"><?= $errors["email"] ?></p><?php endif; ?>

        <label for="phone">Phone (optional)</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" maxlength="20" />
        <?php if (isset($errors["phone"])): ?><p class="error"><?= $errors["phone"] ?></p><?php endif; ?>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="4" required />
        <?php if (isset($errors["password"])): ?><p class="error"><?= $errors["password"] ?></p><?php endif; ?>

        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm" required />
        <?php if (isset($errors["confirm"])): ?><p class="error"><?= $errors["confirm"] ?></p><?php endif; ?>

        <label for="role">Register as</label>
        <select id="role" name="role" required>
          <option value="" disabled <?php if ($role === "") echo "selected"; ?>>Select role</option>
          <option value="renter" <?php if ($role === "renter") echo "selected"; ?>>Renter</option>
          <option value="owner" <?php if ($role === "owner") echo "selected"; ?>>Owner</option>
        </select>
        <?php if (isset($errors["role"])): ?><p class="error"><?= $errors["role"] ?></p><?php endif; ?>

        <button type="submit">Register</button>
      </form>

      <p class="bottom-text">Already have an account? <a href="index.php">Login</a></p>
