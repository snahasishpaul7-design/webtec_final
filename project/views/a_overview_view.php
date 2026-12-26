<div class="page-view" id="page-overview">
  <div class="page-heading">
    <div>
      <h1>Admin dashboard</h1>
      <p class="muted">Welcome, <?= e($firstName) ?>.</p>
    </div>
  </div>
  <div class="metric-grid">
    <article class="metric-card">
      <span>Active salespeople</span>
      <strong><?= (int) $counts['salespeople'] ?></strong>
    </article>
    <article class="metric-card">
      <span>Active pharmacists</span>
      <strong><?= (int) $counts['pharmacists'] ?></strong>
    </article>
    <article class="metric-card">
      <span>Registered customers</span>
      <strong><?= (int) $counts['customers'] ?></strong>
    </article>
  </div>
  <section class="panel quick-panel">
    <div class="section-heading"><h2>Admin pages</h2></div>
    <div class="quick-grid">
      <a class="quick-action" href="a_app.php?page=staff">Staff enrollment</a>
      <a class="quick-action" href="a_app.php?page=customers">Customer directory</a>
      <a class="quick-action" href="a_app.php?page=delivery">Delivery orders</a>
      <a class="quick-action" href="a_app.php?page=security">Change password</a>
    </div>
  </section>
</div>
