
<div id="owner-dashboard" class="owner-section owner-section-active">

    <div class="owner-section-heading">
        <h2>Dashboard Overview</h2>
        <p>Welcome to your property management dashboard.</p>
    </div>

    <div class="owner-stats-grid">

        <div class="owner-stat-card">
            <div class="owner-stat-icon">🏠</div>
            <div>
                <p>Total Properties</p>
                <h2 id="owner-total-properties">
                    <?= count($properties) ?>
                </h2>
            </div>
        </div>

        <div class="owner-stat-card">
            <div class="owner-stat-icon">📅</div>
            <div>
                <p>Total Appointments</p>
                <h2 id="owner-total-appointments">
                    <?= $totalAppointments ?>
                </h2>
            </div>
        </div>

        <div class="owner-stat-card">
            <div class="owner-stat-icon">⏳</div>
            <div>
                <p>Pending Appointments</p>
                <h2 id="owner-pending-appointments">
                    <?= $pendingAppointments ?>
                </h2>
            </div>
        </div>

        <div class="owner-stat-card">
            <div class="owner-stat-icon">✅</div>
            <div>
                <p>Approved Appointments</p>
                <h2 id="owner-approved-appointments">
                    <?= $approvedAppointments ?>
                </h2>
            </div>
        </div>

    </div>

    <div class="owner-content-card">

        <div class="owner-card-heading">
            <h2>My Recent Properties</h2>

            <button class="owner-primary-btn"
                onclick="ownerShowSection('owner-add-property')">
                + Add Property
            </button>
        </div>

        <div id="owner-recent-properties" class="owner-recent-list">
            <p class="owner-empty-message">
                No properties added yet.
            </p>
        </div>

    </div>

</div>
