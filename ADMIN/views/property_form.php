    <section id="add">
      <h2 id="formTitle">Add Property</h2>
      <p class="intro">Fill in the details. New properties are saved in the database.</p>
      <form method="post" action="index.php" onsubmit="return saveProperty()">
        <input type="hidden" name="action" value="save_property">
        <input type="hidden" name="id" id="propertyId" value="0">
        <fieldset>
          <legend>Property Details</legend>
          <table class="form-table">
            <tr><td><label for="title">Title</label></td><td><input type="text" id="title" name="title"></td></tr>
            <tr><td><label for="location">Location</label></td><td><input type="text" id="location" name="location" placeholder="Dhanmondi, Dhaka"></td></tr>
            <tr><td><label for="type">Type</label></td>
              <td><select id="type" name="type">
                <option value="apartment">Apartment</option>
                <option value="house">House</option>
                <option value="studio">Studio</option>
                <option value="villa">Villa</option>
                <option value="room">Room</option>
                <option value="commercial">Commercial</option>
              </select></td></tr>
            <tr><td><label for="price">Rent (Tk / month)</label></td><td><input type="number" id="price" name="price" min="1"></td></tr>
            <tr><td><label for="beds">Beds</label></td><td><input type="number" id="beds" name="beds" min="0"></td></tr>
            <tr><td><label for="baths">Baths</label></td><td><input type="number" id="baths" name="baths" min="0"></td></tr>
            <tr><td><label for="area">Area (sqft)</label></td><td><input type="number" id="area" name="area" min="1"></td></tr>
            <tr><td><label for="image">Image path</label></td><td><input type="text" id="image" name="image" placeholder="image/1.jpg"></td></tr>
            <tr><td><label for="description">Description</label></td><td><textarea id="description" name="description" rows="3"></textarea></td></tr>
            <tr><td><label for="isNew">Mark as New</label></td><td><input type="checkbox" id="isNew" name="is_new" checked></td></tr>
          </table>
          <p id="formMsg" class="message"></p>
          <input type="submit" value="Save Property" class="btn">
          <input type="button" value="Cancel" class="btn clear" onclick="showSection('properties')">
        </fieldset>
      </form>
    </section>
