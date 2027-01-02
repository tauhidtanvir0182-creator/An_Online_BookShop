
let tbody = document.getElementById("customerTableBody");
let searchInput = document.getElementById("searchInput");
let searchMessage = document.getElementById("searchMessage");

let requestNumber = 0;
let searchTimer;

function initializeStatus() {
    let statusFields = tbody.querySelectorAll(".status");

    for (let i = 0; i < statusFields.length; i++) {
        statusFields[i].dataset.previousStatus = statusFields[i].value;
    }
}

function updateSummary(previousStatus, newStatus) {
    let active = parseInt(document.getElementById("actv").value);
    let inactive = parseInt(document.getElementById("inactv").value);

    if (previousStatus === newStatus) return;

    if (previousStatus === "Active") active--;
    else if (previousStatus === "Inactive") inactive--;

    if (newStatus === "Active") active++;
    else if (newStatus === "Inactive") inactive++;

    document.getElementById("actv").value = active;
    document.getElementById("inactv").value = inactive;
}

function updateCustomerStatus(customerId, status, select, previousStatus) {
    let xhr = new XMLHttpRequest();

    xhr.open("POST", "../Controller/customers-status.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        let data;

        try {
            data = JSON.parse(xhr.responseText);
        } catch (error) {
            select.value = previousStatus;
            updateSummary(status, previousStatus);
            searchMessage.textContent = "Unable to update customer status.";
            searchMessage.style.color = "red";
            return;
        }

        if (xhr.status === 200 && data.success) {
            select.dataset.previousStatus = status;
            searchMessage.textContent = "Customer status updated successfully.";
            searchMessage.style.color = "green";
        } else {
            select.value = previousStatus;
            updateSummary(status, previousStatus);
            searchMessage.textContent = data.error || "Unable to update customer status.";
            searchMessage.style.color = "red";
        }
    };

    xhr.onerror = function () {
        select.value = previousStatus;
        updateSummary(status, previousStatus);
        searchMessage.textContent = "Server connection failed.";
        searchMessage.style.color = "red";
    };

    let csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    xhr.send(
        "customer_id=" + encodeURIComponent(customerId) +
        "&status=" + encodeURIComponent(status) +
        "&csrf=" + encodeURIComponent(csrfToken)
    );
}

tbody.addEventListener("change", function (event) {
    if (!event.target.classList.contains("status")) return;

    let select = event.target;
    let newStatus = select.value;
    let previousStatus = select.dataset.previousStatus;

    if (!previousStatus) {
        previousStatus = newStatus === "Active" ? "Inactive" : "Active";
    }

    if (previousStatus === newStatus) return;

    let row = select.closest("tr");
    let customerId = row.cells[0].textContent.trim();

    updateSummary(previousStatus, newStatus);
    updateCustomerStatus(customerId, newStatus, select, previousStatus);
});

function displayCustomers(customers) {
    tbody.innerHTML = "";

    for (let i = 0; i < customers.length; i++) {
        let customer = customers[i];
        let row = document.createElement("tr");

        let idCell = document.createElement("td");
        idCell.textContent = customer.customer_id;

        let nameCell = document.createElement("td");
        nameCell.textContent = customer.customer_name;

        let emailCell = document.createElement("td");
        emailCell.textContent = customer.email;

        let phoneCell = document.createElement("td");
        phoneCell.textContent = customer.phone;

        let statusCell = document.createElement("td");
        let status = document.createElement("select");
        status.className = "status";

        let activeOption = document.createElement("option");
        activeOption.value = "Active";
        activeOption.textContent = "Active";

        let inactiveOption = document.createElement("option");
        inactiveOption.value = "Inactive";
        inactiveOption.textContent = "Inactive";

        status.appendChild(activeOption);
        status.appendChild(inactiveOption);
        status.value = customer.status;
        status.dataset.previousStatus = customer.status;

        statusCell.appendChild(status);

        let actionCell = document.createElement("td");

        let editBtn = document.createElement("button");
        editBtn.type = "button";
        editBtn.className = "editBtn";
        editBtn.textContent = "Edit";

        let deleteBtn = document.createElement("button");
        deleteBtn.type = "button";
        deleteBtn.className = "deleteBtn";
        deleteBtn.textContent = "Delete";

        actionCell.appendChild(editBtn);
        actionCell.appendChild(deleteBtn);

        row.appendChild(idCell);
        row.appendChild(nameCell);
        row.appendChild(emailCell);
        row.appendChild(phoneCell);
        row.appendChild(statusCell);
        row.appendChild(actionCell);

        tbody.appendChild(row);
    }

    if (customers.length === 0) {
        searchMessage.textContent = "No customers found!";
        searchMessage.style.color = "red";
    } else {
        searchMessage.textContent = customers.length + " customer(s) found.";
        searchMessage.style.color = "green";
    }
}

// AJAX Live Search
function searchCustomers() {
    let search = searchInput.value.trim();

    if (search === "") {
        window.location.reload();
        return;
    }

    let currentRequest = ++requestNumber;

    let url = "../Controller/customers-search.php?search=" + encodeURIComponent(search);

    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);

    xhr.onload = function () {
        if (currentRequest !== requestNumber) return;

        if (xhr.status !== 200) {
            searchMessage.textContent = "Unable to search customers.";
            searchMessage.style.color = "red";
            return;
        }

        try {
            let data = JSON.parse(xhr.responseText);
            displayCustomers(data);
        } catch (error) {
            searchMessage.textContent = "Invalid server response.";
            searchMessage.style.color = "red";
        }
    };

    xhr.onerror = function () {
        searchMessage.textContent = "Server connection failed.";
        searchMessage.style.color = "red";
    };

    xhr.send();
}

searchInput.addEventListener("input", function () {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(function () {
        searchCustomers();
    }, 250);
});

document.getElementById("searchBtn").addEventListener("click", function () {
    clearTimeout(searchTimer);
    searchCustomers();
});

document.getElementById("resetBtn").addEventListener("click", function () {
    window.location.reload();
});

// Edit Customer
tbody.addEventListener("click", function (event) {
    let button = event.target;

    if (button.classList.contains("editBtn")) {
        let row = button.closest("tr");

        let customerId = row.cells[0].textContent.trim();
        let customerName = row.cells[1].textContent.trim();
        let email = row.cells[2].textContent.trim();
        let phone = row.cells[3].textContent.trim();

        row.cells[1].innerHTML = '<input type="text" class="editName">';
        row.cells[2].innerHTML = '<input type="email" class="editEmail">';
        row.cells[3].innerHTML = '<input type="text" class="editPhone">';

        row.querySelector(".editName").value = customerName;
        row.querySelector(".editEmail").value = email;
        row.querySelector(".editPhone").value = phone;

        row.cells[5].innerHTML =
            '<button type="button" class="saveBtn">Save</button> ' +
            '<button type="button" class="cancelBtn">Cancel</button>';

        return;
    }

    if (button.classList.contains("cancelBtn")) {
        window.location.reload();
        return;
    }

    if (button.classList.contains("saveBtn")) {
        let row = button.closest("tr");

        let customerId = row.cells[0].textContent.trim();
        let name = row.querySelector(".editName").value.trim();
        let email = row.querySelector(".editEmail").value.trim();
        let phone = row.querySelector(".editPhone").value.trim();

        if (name === "" || email === "" || phone === "") {
            alert("Please fill in all customer information.");
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        if (!/^[0-9]{11}$/.test(phone)) {
            alert("Phone number must contain 11 digits.");
            return;
        }

        let csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        let form = document.createElement("form");
        form.method = "POST";
        form.action = "../Controller/customers-update.php";

        let fields = {
            customer_id: customerId,
            customer_name: name,
            email: email,
            phone: phone,
            csrf: csrfToken
        };

        for (let key in fields) {
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = key;
            input.value = fields[key];
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }

});

// Delete Customer
tbody.addEventListener("click", function (event) {
    if (!event.target.classList.contains("deleteBtn")) return;

    let row = event.target.closest("tr");
    let customerId = row.cells[0].textContent.trim();

    if (!confirm("Are you sure you want to delete this customer?")) {
        return;
    }

    let form = document.createElement("form");
    form.method = "POST";
    form.action = "../Controller/customers-delete.php";

    let idInput = document.createElement("input");
    idInput.type = "hidden";
    idInput.name = "customer_id";
    idInput.value = customerId;

    let csrfInput = document.createElement("input");
    csrfInput.type = "hidden";
    csrfInput.name = "csrf";
    csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;

    form.appendChild(idInput);
    form.appendChild(csrfInput);

    document.body.appendChild(form);
    form.submit();
});

initializeStatus();


