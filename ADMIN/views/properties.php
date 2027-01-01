    <section id="properties">
      <h2>All Properties</h2>
      <p class="intro">Search, edit or delete the homes shown on the website.</p>
      <div class="filters">
        <input type="text" id="search" placeholder="Search by name or location" onkeyup="showProperties()">
        <button onclick="newProperty()">+ Add Property</button>
      </div>
      <p id="resultCount" class="hint"></p>
      <table class="data-table">
        <thead><tr><th>Image</th><th>Title</th><th>Location</th><th>Type</th><th>Rent</th><th>Actions</th></tr></thead>
        <tbody id="propBody"></tbody>
      </table>
    </section>
