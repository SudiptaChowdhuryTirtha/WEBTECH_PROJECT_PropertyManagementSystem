    <main>
      <section class="banner">
        <h1>Find a home to rent in Dhaka</h1>
        <p>Search by area, compare rents and book a visit online.</p>

        <form class="search-bar" method="get" action="index.php#listings">
          <label>Area or name
            <input type="text" name="q" list="areas" placeholder="e.g. Dhanmondi" value="<?= htmlspecialchars($q) ?>" />
          </label>
          <datalist id="areas">
            <?php foreach ($locations as $l): ?>
              <option value="<?= htmlspecialchars($l) ?>"></option>
            <?php endforeach; ?>
          </datalist>

          <label>Property type
            <select name="type">
              <option value="">Any type</option>
              <?php foreach ($types as $t): ?>
                <option value="<?= htmlspecialchars($t) ?>" <?php if ($t === $type) echo "selected"; ?>><?= htmlspecialchars(ucfirst($t)) ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>Monthly rent
            <select name="max_rent">
              <option value="0">Any rent</option>
              <?php foreach ([40000, 60000, 90000] as $rent): ?>
                <option value="<?= $rent ?>" <?php if ($rent === $maxRent) echo "selected"; ?>>Up to <?= number_format($rent) ?> Tk</option>
              <?php endforeach; ?>
            </select>
          </label>

          <button type="submit" class="search-btn">Search</button>
        </form>
      </section>

      <section class="section" id="listings">
        <div class="section-head">
          <h2><?= $searched ? count($list) . " home(s) match your search" : "Homes for rent" ?></h2>
          <?php if ($searched): ?>
            <a href="index.php#listings">Show all homes</a>
          <?php endif; ?>
        </div>

        <?php if (count($list) === 0): ?>
          <p class="empty">No home matches. Try another area or a higher rent.</p>
        <?php endif; ?>

        <div class="property-grid">
          <?php foreach ($list as $p): ?>
            <?php
              $image = $p["image"] === "" ? "image/1.jpg" : $p["image"];
            ?>
            <article class="card">
              <?php if ($p["is_new"]): ?><span class="badge">New</span><?php endif; ?>
              <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($p["title"]) ?>" loading="lazy" />
              <div class="card-body">
                <p class="price"><?= number_format($p["price"]) ?> Tk <span>/ month</span></p>
                <h3><?= htmlspecialchars($p["title"]) ?></h3>
                <p class="muted"><?= htmlspecialchars($p["location"]) ?></p>
                <p class="meta">🛏 <?= $p["beds"] ?> Bed &nbsp; 🛁 <?= $p["baths"] ?> Bath &nbsp; 📐 <?= $p["area"] ?> sqft</p>
                <a href="../LOGIN/index.php" class="btn">Log in to book a visit</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section" id="how">
        <h2>How it works</h2>
        <ol class="steps">
          <li><h3>Create an account</h3><p>Register as a renter or an owner.</p></li>
          <li><h3>Pick a home</h3><p>Save the ones you like and choose a visit time.</p></li>
          <li><h3>Get it approved</h3><p>Check your appointments to see the status.</p></li>
        </ol>
      </section>

      <section class="owner-strip">
        <h2>Have a property to rent out?</h2>
        <a href="../LOGIN/index.php?page=register" class="btn">Register as an owner</a>
      </section>
    </main>
