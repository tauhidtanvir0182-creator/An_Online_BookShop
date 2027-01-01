let profileForm = document.getElementById("profileForm");

profileForm.addEventListener("submit", function(event) {
    let name = document.getElementById("full_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let address = document.getElementById("address").value.trim();
    let isValid = true;

    document.getElementById("full_nameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    document.getElementById("phoneError").textContent = "";
    document.getElementById("addressError").textContent = "";

    if (name.length < 2) {
        document.getElementById("full_nameError").textContent = "Name must contain at least 2 characters.";
        isValid = false;
    }
    if (!email.includes("@") || !email.includes(".")) {
        document.getElementById("emailError").textContent = "Enter a valid email address.";
        isValid = false;
    }
    if (phone.length < 10 || phone.length > 15) {
        document.getElementById("phoneError").textContent = "Phone number must contain 10 to 15 digits.";
        isValid = false;
    }
    for (let i = 0; i < phone.length; i++) {
        if (phone[i] < "0" || phone[i] > "9") {
            document.getElementById("phoneError").textContent = "Phone number must contain numbers only.";
            isValid = false;
            break;
        }
    }
    if (address.length < 5) {
        document.getElementById("addressError").textContent = "Please enter a complete address.";
        isValid = false;
    }
    if (isValid === false) {
        event.preventDefault();
    }
});
