// My Profile: fetch the saved data with AJAX as XML and show it.
let status = document.getElementById("profileStatus");
let fields = ["name", "email", "phone", "address", "joined"];

function loadProfile() {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "controller.php?action=profile_xml", true);

    xhr.onload = function() {
        let xml = xhr.responseXML;
        if (xhr.status !== 200 || !xml) {
            status.textContent = "Could not load profile. Please log in again.";
            return;
        }

        // textContent: user input is shown as text, never run as HTML
        fields.forEach(function(field) {
            document.getElementById("p-" + field).textContent =
                xml.getElementsByTagName(field)[0].textContent;
        });
    };
    xhr.onerror = function() {
        status.textContent = "Network error.";
    };
    xhr.send();
}

// The status line exists only when a user is logged in
if (status) {
    loadProfile();
}
