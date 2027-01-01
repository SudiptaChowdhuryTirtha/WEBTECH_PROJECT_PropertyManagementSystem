
function ownerShowSection(sectionId) {
    document.getElementById("owner-dashboard").style.display = "none";
    document.getElementById("owner-my-properties").style.display = "none";
    document.getElementById("owner-add-property").style.display = "none";
    document.getElementById("owner-appointments").style.display = "none";

    document.getElementById(sectionId).style.display = "block";
}

function ownerCreatePropertyCard(id, title, location, type, price, beds, baths, area, image, description) {
    var card = document.createElement("div");
    card.className = "owner-property-card";

    card.dataset.id = id;
    card.dataset.title = title;
    card.dataset.location = location;
    card.dataset.type = type;
    card.dataset.price = price;
    card.dataset.beds = beds;
    card.dataset.baths = baths;
    card.dataset.area = area;
    card.dataset.image = image || "";
    card.dataset.description = description || "";

    if (image != "") {
        var propertyImage = document.createElement("img");

        if (image.indexOf("image/") == 0) {
            propertyImage.src = "../HOME/" + image;
        } else {
            propertyImage.src = image;
        }

        propertyImage.alt = title;
        card.appendChild(propertyImage);
    }

    var details = document.createElement("div");
    details.className = "owner-property-details";

    var propertyTitle = document.createElement("h3");
    propertyTitle.textContent = title;

    var propertyLocation = document.createElement("p");
    propertyLocation.textContent = "Location: " + location;

    var propertyType = document.createElement("p");
    propertyType.textContent = "Type: " + type;

    var propertyBeds = document.createElement("p");
    propertyBeds.textContent = "Bedrooms: " + beds;

    var propertyBaths = document.createElement("p");
    propertyBaths.textContent = "Bathrooms: " + baths;

    var propertyArea = document.createElement("p");
    propertyArea.textContent = "Area: " + area + " sqft";

    var propertyPrice = document.createElement("p");
    propertyPrice.className = "owner-property-price";
    propertyPrice.textContent = "Tk " + price + " / month";

    var propertyDescription = document.createElement("p");
    propertyDescription.textContent = description || "";

    var actions = document.createElement("div");
    actions.className = "owner-property-actions";

    var editButton = document.createElement("button");
    editButton.className = "owner-edit-btn";
    editButton.textContent = "Edit";
    editButton.onclick = function () {
        ownerEditProperty(card);
    };

    var deleteButton = document.createElement("button");
    deleteButton.className = "owner-delete-btn";
    deleteButton.textContent = "Delete";
    deleteButton.onclick = function () {
        ownerDeleteProperty(card);
    };

    actions.appendChild(editButton);
    actions.appendChild(deleteButton);

    details.appendChild(propertyTitle);
    details.appendChild(propertyLocation);
    details.appendChild(propertyType);
    details.appendChild(propertyBeds);
    details.appendChild(propertyBaths);
    details.appendChild(propertyArea);
    details.appendChild(propertyPrice);
    details.appendChild(propertyDescription);
    details.appendChild(actions);

    card.appendChild(details);

    return card;
}

document.getElementById("owner-property-form").onsubmit = function () {
    var title = document.getElementById("owner-property-title").value;
    var location = document.getElementById("owner-property-location").value;
    var type = document.getElementById("owner-property-type").value;

    var price = Number(document.getElementById("owner-property-price").value);
    var beds = Number(document.getElementById("owner-property-beds").value);
    var baths = Number(document.getElementById("owner-property-baths").value);
    var area = Number(document.getElementById("owner-property-area").value);

    if (title == "" || location == "" || type == "" ||
        price <= 0 || beds < 0 || baths < 0 || area <= 0) {
        alert("Please enter valid property information.");
        return false;
    }

    return true;
};

function ownerEditProperty(card) {
    document.getElementById("owner-property-id").value = card.dataset.id;
    document.getElementById("owner-property-title").value = card.dataset.title;
    document.getElementById("owner-property-location").value = card.dataset.location;
    document.getElementById("owner-property-type").value = card.dataset.type;
    document.getElementById("owner-property-price").value = card.dataset.price;
    document.getElementById("owner-property-beds").value = card.dataset.beds;
    document.getElementById("owner-property-baths").value = card.dataset.baths;
    document.getElementById("owner-property-area").value = card.dataset.area;
    document.getElementById("owner-property-image").value = card.dataset.image;
    document.getElementById("owner-property-description").value = card.dataset.description;

    document.getElementById("owner-submit-btn").innerHTML = "Update Property";

    ownerShowSection("owner-add-property");
}

function ownerDeleteProperty(card) {
    var answer = confirm("Are you sure you want to delete this property?");

    if (answer == true) {
        var form = document.createElement("form");
        form.method = "POST";
        form.action = "index.php";

        var actionInput = document.createElement("input");
        actionInput.type = "hidden";
        actionInput.name = "action";
        actionInput.value = "delete";

        var idInput = document.createElement("input");
        idInput.type = "hidden";
        idInput.name = "property_id";
        idInput.value = card.dataset.id;

        form.appendChild(actionInput);
        form.appendChild(idInput);

        document.body.appendChild(form);
        form.submit();
    }
}

function ownerRenderRecentProperties() {
    var recentList = document.getElementById("owner-recent-properties");
    var propertyList = document.getElementById("owner-property-list");
    var cards = propertyList.getElementsByClassName("owner-property-card");

    recentList.innerHTML = "";

    if (cards.length == 0) {
        recentList.innerHTML = "<p>No properties added yet.</p>";
        return;
    }

    var shownProperties = 0;

    for (var i = cards.length - 1; i >= 0; i--) {
        if (shownProperties < 3) {
            var property = cards[i];

            var recentItem = document.createElement("div");
            recentItem.className = "owner-recent-item";

            var propertyInfo = document.createElement("div");

            var propertyTitle = document.createElement("h3");
            propertyTitle.textContent = property.dataset.title;

            var propertyLocation = document.createElement("p");
            propertyLocation.textContent = property.dataset.location;

            var propertyPrice = document.createElement("strong");
            propertyPrice.textContent = "Tk " + property.dataset.price;

            propertyInfo.appendChild(propertyTitle);
            propertyInfo.appendChild(propertyLocation);

            recentItem.appendChild(propertyInfo);
            recentItem.appendChild(propertyPrice);

            recentList.appendChild(recentItem);
            shownProperties++;
        }
    }
}

function ownerUpdateDashboard() {
    var propertyList = document.getElementById("owner-property-list");
    var cards = propertyList.getElementsByClassName("owner-property-card");

    document.getElementById("owner-total-properties").textContent = cards.length;

    ownerRenderRecentProperties();
}

document.getElementById("owner-property-form").onreset = function () {
    document.getElementById("owner-property-id").value = 0;
    document.getElementById("owner-submit-btn").innerHTML = "Add Property";
};

function ownerCreateAppointmentCard(appointment) {
    var card = document.createElement("div");
    card.className = "owner-appointment-card";

    var propertyTitle = document.createElement("h3");
    propertyTitle.textContent = appointment.property_title || appointment.property;

    var renterName = document.createElement("p");
    renterName.textContent = "Renter: " + appointment.renter;

    var appointmentDate = document.createElement("p");
    appointmentDate.textContent = "Date: " + appointment.date;

    var appointmentTime = document.createElement("p");
    appointmentTime.textContent = "Time: " + appointment.time;

    var appointmentNote = document.createElement("p");
    appointmentNote.textContent = "Note: " + appointment.note;

    var appointmentStatus = document.createElement("p");
    appointmentStatus.textContent = "Status: " + appointment.status;

    card.appendChild(propertyTitle);
    card.appendChild(renterName);
    card.appendChild(appointmentDate);
    card.appendChild(appointmentTime);
    card.appendChild(appointmentNote);
    card.appendChild(appointmentStatus);

    if (appointment.status == "Pending") {
        var actions = document.createElement("div");
        actions.className = "owner-appointment-actions";

        var approveButton = document.createElement("button");
        approveButton.className = "owner-approve-btn";
        approveButton.textContent = "Approve";

        var appointmentId = appointment.id;

        approveButton.onclick = function () {
            ownerUpdateAppointment(appointmentId, "approve");
        };

        var rejectButton = document.createElement("button");
        rejectButton.className = "owner-reject-btn";
        rejectButton.textContent = "Reject";

        rejectButton.onclick = function () {
            ownerUpdateAppointment(appointmentId, "reject");
        };

        actions.appendChild(approveButton);
        actions.appendChild(rejectButton);

        card.appendChild(actions);
    }

    return card;
}

function ownerUpdateAppointment(appointmentId, action) {
    var answer = confirm("Are you sure you want to " + action + " this appointment?");

    if (answer == true) {
        var form = document.createElement("form");
        form.method = "POST";
        form.action = "index.php";

        var actionInput = document.createElement("input");
        actionInput.type = "hidden";
        actionInput.name = "action";
        actionInput.value = action;

        var appointmentInput = document.createElement("input");
        appointmentInput.type = "hidden";
        appointmentInput.name = "appointment_id";
        appointmentInput.value = appointmentId;

        form.appendChild(actionInput);
        form.appendChild(appointmentInput);

        document.body.appendChild(form);
        form.submit();
    }
}

function ownerRenderAppointments() {
    var appointmentList = document.getElementById("owner-appointment-list");

    appointmentList.innerHTML = "";

    if (ownerAppointments.length == 0) {
        appointmentList.innerHTML = "<p class='owner-empty-message'>No appointments available.</p>";
        return;
    }

    for (var i = 0; i < ownerAppointments.length; i++) {
        var appointment = ownerAppointments[i];
        var card = ownerCreateAppointmentCard(appointment);

        appointmentList.appendChild(card);
    }
}

if (ownerProperties.length > 0) {
    var ownerList = document.getElementById("owner-property-list");
    ownerList.innerHTML = "";

    for (var i = 0; i < ownerProperties.length; i++) {
        var p = ownerProperties[i];

        var card = ownerCreatePropertyCard(
            p.id,
            p.title,
            p.location,
            p.type,
            p.price,
            p.beds,
            p.baths,
            p.area,
            p.image,
            p.description
        );

        ownerList.appendChild(card);
    }
}

ownerUpdateDashboard();
ownerRenderAppointments();

if (ownerMessage != "") {
    ownerShowSection("owner-my-properties");
    alert(ownerMessage);
}
