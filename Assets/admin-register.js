

let registrationForm = document.getElementById("registrationForm");

let messageBtn = document.getElementById("messageBtn");
let messageBox = document.getElementById("messageBox");
let closeMessage = document.getElementById("closeMessage");

let message = document.getElementById("message");

let adminID = document.getElementById("adminID");
let adminIdMessage = document.getElementById("adminIdMessage");

let adminPhone = document.getElementById("phone");
let phoneMessage = document.getElementById("phoneMessage");

function showMessage(text, color) {
    message.textContent = text;
    message.style.color = color;
}

// AJAX GET request that expects JSON
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();

    xhr.open("GET", url, true);

    xhr.onload = function () {
        if (xhr.status !== 200) {
            onError();
            return;
        }

        let data;

        try {
            data = JSON.parse(xhr.responseText);
        }
        catch (error) {
            onError();
            return;
        }

        onSuccess(data);
    };

    xhr.onerror = onError;
    xhr.send();
}

// Check Admin ID Availability using AJAX
adminID.addEventListener("blur", function () {

    let adminIdValue = adminID.value.trim();

    adminIdMessage.textContent = "";

    if (adminIdValue.length < 3) {
        return;
    }

    let url = "../Controller/admin-id-check.php?admin_id="
        + encodeURIComponent(adminIdValue);

    requestJSON(url, function (data) {

        if (data.exists) {
            adminIdMessage.textContent = "This Admin ID is already taken.";
            adminIdMessage.style.color = "red";
        }
        else {
            adminIdMessage.textContent = "This Admin ID is available.";
            adminIdMessage.style.color = "green";
        }

    }, function () {

        adminIdMessage.textContent = "Unable to check Admin ID.";
        adminIdMessage.style.color = "red";

    });
});

// Clear Admin ID message when typing
adminID.addEventListener("input", function () {
    adminIdMessage.textContent = "";
});

// Check Phone Number Availability using AJAX
adminPhone.addEventListener("blur", function () {

    let phoneValue = adminPhone.value.trim();

    phoneMessage.textContent = "";

    if (!/^[0-9]{11}$/.test(phoneValue)) {
        return;
    }

    let url = "../Controller/admin-phone-check.php?phone="
        + encodeURIComponent(phoneValue);

    requestJSON(url, function (data) {

        if (data.exists) {
            phoneMessage.textContent = "This phone number is already registered.";
            phoneMessage.style.color = "red";
        }
        else {
            phoneMessage.textContent = "This phone number is available.";
            phoneMessage.style.color = "green";
        }

    }, function () {

        phoneMessage.textContent = "Unable to check phone number.";
        phoneMessage.style.color = "red";

    });
});

// Clear Phone Number message when typing
adminPhone.addEventListener("input", function () {
    phoneMessage.textContent = "";
});

// Show Additional Message Box
messageBtn.addEventListener("click", function () {
    messageBox.classList.remove("hidden");
});

// Close Additional Message Box
closeMessage.addEventListener("click", function () {
    messageBox.classList.add("hidden");
});

// JavaScript Form Validation
registrationForm.addEventListener("submit", function (event) {

    let name = document.getElementById("adminName").value.trim();
    let gender = document.getElementById("gender").value;
    let adminEmail = document.getElementById("email").value.trim();
    let adminPhoneValue = adminPhone.value.trim();
    let adminIDValue = adminID.value.trim();
    let role = document.getElementById("role").value;
    let password = document.getElementById("regPassword").value;
    let confirmPass = document.getElementById("confirmPassword").value;
    let terms = document.getElementById("terms").checked;

    message.textContent = "";

    if (name.length < 2) {
        event.preventDefault();
        showMessage("Name must contain at least 2 characters.", "red");
        return;
    }

    if (!/^[A-Za-z ]+$/.test(name)) {
        event.preventDefault();
        showMessage("Name can contain only letters and spaces.", "red");
        return;
    }

    if (gender === "") {
        event.preventDefault();
        showMessage("Please select your gender.", "red");
        return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(adminEmail)) {
        event.preventDefault();
        showMessage("Please enter a valid email address.", "red");
        return;
    }

    if (!/^[0-9]{11}$/.test(adminPhoneValue)) {
        event.preventDefault();
        showMessage("Phone number must contain exactly 11 digits.", "red");
        return;
    }

    if (adminIDValue.length < 3) {
        event.preventDefault();
        showMessage("Admin ID must contain at least 3 characters.", "red");
        return;
    }

    if (role === "") {
        event.preventDefault();
        showMessage("Please select an admin role.", "red");
        return;
    }

    if (password.length < 8) {
        event.preventDefault();
        showMessage("Password must be at least 8 characters long.", "red");
        return;
    }

    let hasUppercase = /[A-Z]/.test(password);
    let hasLowercase = /[a-z]/.test(password);
    let hasNumber = /[0-9]/.test(password);
    let hasSpecial = /[^A-Za-z0-9\s]/.test(password);

    if (!hasUppercase || !hasLowercase || !hasNumber || !hasSpecial) {
        event.preventDefault();
        showMessage(
            "Password must contain uppercase, lowercase, number and special character.",
            "red"
        );
        return;
    }

    if (password !== confirmPass) {
        event.preventDefault();
        showMessage("Passwords do not match.", "red");
        return;
    }

    if (!terms) {
        event.preventDefault();
        showMessage("You must accept the Terms and Conditions.", "red");
        return;
    }

});






