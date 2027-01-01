
<div id="owner-add-property" class="owner-section">

    <div class="owner-section-heading">
        <h2>Add New Property</h2>
        <p>Enter your property information below.</p>
    </div>

    <form id="owner-property-form" action="index.php" method="POST">

        <input type="hidden" name="action" value="save">
        <input type="hidden" id="owner-property-id" name="property_id" value="0">

        <div class="owner-form-group">
            <label for="owner-property-title">Property Title</label>
            <input type="text" id="owner-property-title" name="title"
                placeholder="Enter property title" required>
        </div>

        <div class="owner-form-group">
            <label for="owner-property-location">Location</label>
            <input type="text" id="owner-property-location" name="location"
                placeholder="Enter property location" required>
        </div>

        <div class="owner-form-group">
            <label for="owner-property-type">Property Type</label>
            <select id="owner-property-type" name="type" required>
                <option value="">Select Type</option>
                <option value="apartment">Apartment</option>
                <option value="house">House</option>
                <option value="villa">Villa</option>
                <option value="studio">Studio</option>
            </select>
        </div>

        <div class="owner-form-group">
            <label for="owner-property-price">Monthly Rent (Tk)</label>
            <input type="number" id="owner-property-price" name="price"
                min="1" placeholder="Enter monthly rent" required>
        </div>

        <div class="owner-form-group">
            <label for="owner-property-beds">Bedrooms</label>
            <input type="number" id="owner-property-beds" name="beds"
                min="0" required>
        </div>

        <div class="owner-form-group">
            <label for="owner-property-baths">Bathrooms</label>
            <input type="number" id="owner-property-baths" name="baths"
                min="0" required>
        </div>

        <div class="owner-form-group">
            <label for="owner-property-area">Area (sqft)</label>
            <input type="number" id="owner-property-area" name="area"
                min="1" placeholder="Enter area" required>
        </div>

        <div class="owner-form-group">
            <label for="owner-property-image">Image Path</label>
            <input type="text" id="owner-property-image" name="image"
                placeholder="Enter image path">
        </div>

        <div class="owner-form-group">
            <label for="owner-property-description">Description</label>
            <textarea id="owner-property-description" name="description"
                placeholder="Describe your property"></textarea>
        </div>

        <div class="owner-form-actions">

            <button type="submit" id="owner-submit-btn"
                class="owner-primary-btn">
                Add Property
            </button>

            <button type="reset" class="owner-secondary-btn">
                Clear Form
            </button>

        </div>

    </form>

</div>
