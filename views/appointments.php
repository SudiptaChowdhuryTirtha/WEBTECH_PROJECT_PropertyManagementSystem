    <section id="appointments">
      <h2>Appointments</h2>
      <p class="intro">Approve or reject the visit requests sent by renters.</p>
      <div class="filter-buttons">
        <button id="filter-All" onclick="filterStatus('All')">All</button>
        <button id="filter-Pending" onclick="filterStatus('Pending')">Pending</button>
        <button id="filter-Approved" onclick="filterStatus('Approved')">Approved</button>
        <button id="filter-Rejected" onclick="filterStatus('Rejected')">Rejected</button>
      </div>
      <table class="data-table">
        <thead><tr><th>Renter</th><th>Property</th><th>Date</th><th>Time</th><th>Note</th><th>Status</th><th>Action</th></tr></thead>
        <tbody id="apptBody"></tbody>
      </table>
      <p id="noAppt" class="hint"></p>
    </section>
