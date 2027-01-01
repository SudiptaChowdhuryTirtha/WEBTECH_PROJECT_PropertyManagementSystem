
<div id="owner-my-properties" class="owner-section">

    <div class="owner-section-heading">
        <h2>My Properties</h2>
        <p>View and manage your properties.</p>
    </div>

    <button type="button" class="owner-primary-btn"
        onclick="ownerShowSection('owner-add-property')">
        + Add New Property
    </button>

    <div id="owner-property-list" class="owner-property-list">

        <?php if (count($properties) > 0) { ?>

            <?php foreach ($properties as $property) { ?>

                <div class="owner-property-card"
                    data-id="<?= htmlspecialchars($property['id']) ?>"
                    data-title="<?= htmlspecialchars($property['title']) ?>"
                    data-location="<?= htmlspecialchars($property['location']) ?>"
                    data-type="<?= htmlspecialchars($property['type']) ?>"
                    data-price="<?= htmlspecialchars($property['price']) ?>"
                    data-beds="<?= htmlspecialchars($property['beds']) ?>"
                    data-baths="<?= htmlspecialchars($property['baths']) ?>"
                    data-area="<?= htmlspecialchars($property['area']) ?>"
                    data-image="<?= htmlspecialchars($property['image'] ?? '') ?>"
                    data-description="<?= htmlspecialchars($property['description'] ?? '') ?>">

                    <?php if (!empty($property['image'])) { ?>
                        <img src="<?= htmlspecialchars($property['image']) ?>"
                            alt="Property Image">
                    <?php } ?>

                    <div class="owner-property-details">

                        <h3><?= htmlspecialchars($property['title']) ?></h3>

                        <p>Location: <?= htmlspecialchars($property['location']) ?></p>

                        <p>Type: <?= htmlspecialchars($property['type']) ?></p>

                        <p>Bedrooms: <?= htmlspecialchars($property['beds']) ?></p>

                        <p>Bathrooms: <?= htmlspecialchars($property['baths']) ?></p>

                        <p>Area: <?= htmlspecialchars($property['area']) ?> sqft</p>

                        <p class="owner-property-price">
                            Tk <?= htmlspecialchars($property['price']) ?> / month
                        </p>

                        <p><?= htmlspecialchars($property['description'] ?? '') ?></p>

                        <div class="owner-property-actions">

                            <button type="button" class="owner-edit-btn"
                                onclick="ownerEditProperty(this.closest('.owner-property-card'))">
                                Edit
                            </button>

                            <button type="button" class="owner-delete-btn"
                                onclick="ownerDeleteProperty(this.closest('.owner-property-card'))">
                                Delete
                            </button>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="owner-empty-message">
                You have not added any properties yet.
            </p>

        <?php } ?>

    </div>

</div>
