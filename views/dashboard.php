    <section id="dashboard">
      <h2>Dashboard</h2>
      <p class="intro">A quick look at your rental system.</p>
      <div class="stats">
        <div class="stat-box purple" onclick="showSection('properties')">
          <p class="stat-label">Properties</p>
          <span id="propCount">0</span>
          <p class="stat-text">Homes listed</p>
        </div>
        <div class="stat-box blue" onclick="showSection('appointments'); filterStatus('All')">
          <p class="stat-label">Appointments</p>
          <span id="apptCount">0</span>
          <p class="stat-text">All visit requests</p>
        </div>
        <div class="stat-box orange" onclick="showSection('appointments'); filterStatus('Pending')">
          <p class="stat-label">Pending</p>
          <span id="pendingCount">0</span>
          <p class="stat-text">Waiting for you</p>
        </div>
        <div class="stat-box green" onclick="showSection('users')">
          <p class="stat-label">Users</p>
          <span id="userCount">0</span>
          <p class="stat-text">Registered accounts</p>
        </div>
      </div>
      <h3 class="sub-title">Latest requests</h3>
      <table class="data-table">
        <thead><tr><th>Renter</th><th>Property</th><th>Date</th><th>Status</th></tr></thead>
        <tbody id="recentBody"></tbody>
      </table>
    </section>
