  </main>

  <footer class="footer">
    <p>2026 Rental Management System · Admin Panel</p>
  </footer>

  <?php $jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE; ?>
  <script>
    let propertyList = <?= json_encode($properties, $jsonFlags) ?>;
    let appointments = <?= json_encode($appointments, $jsonFlags) ?>;
    let users = <?= json_encode($users, $jsonFlags) ?>;
  </script>
  <script src="admin.js"></script>
</body>
</html>
