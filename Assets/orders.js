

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


let rows = document.querySelectorAll("tbody tr");

function updateSummary() {

    let pending = 0;
    let confirmed = 0;
    let shipped = 0;
    let delivered = 0;

    for (let i = 0; i < rows.length; i++) {

        let status = rows[i].querySelector("select").value;

        if (status == "Pending") pending++;
        else if (status == "Confirmed") confirmed++;
        else if (status == "Shipped") shipped++;
        else if (status == "Delivered") delivered++;
    }

    document.getElementById("total").value = rows.length;
    document.getElementById("pend").value = pending;
    document.getElementById("con").value = confirmed;
    document.getElementById("shipped").value = shipped;
    document.getElementById("del").value = delivered;
}


let csrfToken = document.querySelector(
    'meta[name="csrf-token"]'
).getAttribute("content");


for (let i = 0; i < rows.length; i++) {

    let dropdown = rows[i].querySelector("select");
    let statusText = rows[i].querySelector("[id^='orderStatus']");

    dropdown.addEventListener("change", function () {

        let previousStatus = statusText.innerHTML.trim();
        let orderId = dropdown.getAttribute("data-order-id");
        let newStatus = dropdown.value;

        dropdown.disabled = true;

        let xhr = new XMLHttpRequest();

        xhr.open("POST", "../Controller/orders-update.php", true);

        xhr.setRequestHeader(
            "Content-Type",
            "application/x-www-form-urlencoded"
        );

        xhr.onload = function () {

            dropdown.disabled = false;

            let data;

            try {
                data = JSON.parse(xhr.responseText);
            }
            catch (error) {
                alert("Invalid server response.");
                dropdown.value = previousStatus;
                return;
            }

            if (xhr.status === 200 && data.success) {
                statusText.innerHTML = newStatus;
                updateSummary();
            }
            else {
                alert(data.error || "Unable to update order status.");
                dropdown.value = previousStatus;
            }
        };

        xhr.onerror = function () {
            dropdown.disabled = false;
            dropdown.value = previousStatus;
            alert("Network error. Please try again.");
        };

        xhr.send(
            "order_id=" + encodeURIComponent(orderId) +
            "&status=" + encodeURIComponent(newStatus) +
            "&csrf=" + encodeURIComponent(csrfToken)
        );
    });
}


updateSummary();


// AJAX LIVE SEARCH

let searchInput = document.getElementById("searchInput");
let searchMessage = document.getElementById("searchMessage");
let tbody = document.querySelector("tbody");

let searchTimer;
let requestNumber = 0;

function displayOrders(orders) {

    tbody.innerHTML = "";

    if (orders.length === 0) {
        searchMessage.innerHTML = "No orders found!";
        searchMessage.style.color = "red";
        updateSummary();
        return;
    }

    searchMessage.innerHTML = orders.length + " order(s) found.";
    searchMessage.style.color = "green";

    for (let i = 0; i < orders.length; i++) {

        let order = orders[i];

        let tr = document.createElement("tr");

        tr.innerHTML = `
            <td>${order.order_id}</td>
            <td>${escapeHTML(order.customer_name)}</td>
            <td>${order.order_date}</td>
            <td>৳${order.amount}</td>
            <td id="orderStatus${order.order_id}">
                ${order.status}
            </td>
            <td>
                <select
                    id="status${order.order_id}"
                    data-order-id="${order.order_id}"
                >
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Shipped">Shipped</option>
                    <option value="Delivered">Delivered</option>
                </select>
            </td>
        `;

        tr.querySelector("select").value = order.status;

        tbody.appendChild(tr);
    }

    rows = document.querySelectorAll("tbody tr");

    attachStatusEvents();
    updateSummary();
}


function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, function (char) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[char];
    });
}


function attachStatusEvents() {

    for (let i = 0; i < rows.length; i++) {

        let dropdown = rows[i].querySelector("select");
        let statusText = rows[i].querySelector("[id^='orderStatus']");

        dropdown.addEventListener("change", function () {

            let previousStatus = statusText.innerHTML.trim();
            let orderId = dropdown.getAttribute("data-order-id");
            let newStatus = dropdown.value;

            dropdown.disabled = true;

            let xhr = new XMLHttpRequest();

            xhr.open("POST", "../Controller/orders-update.php", true);

            xhr.setRequestHeader(
                "Content-Type",
                "application/x-www-form-urlencoded"
            );

            xhr.onload = function () {

                dropdown.disabled = false;

                let data;

                try {
                    data = JSON.parse(xhr.responseText);
                }
                catch (error) {
                    alert("Invalid server response.");
                    dropdown.value = previousStatus;
                    return;
                }

                if (xhr.status === 200 && data.success) {
                    statusText.innerHTML = newStatus;
                    updateSummary();
                }
                else {
                    alert(data.error || "Unable to update order status.");
                    dropdown.value = previousStatus;
                }
            };

            xhr.onerror = function () {
                dropdown.disabled = false;
                dropdown.value = previousStatus;
                alert("Network error. Please try again.");
            };

            xhr.send(
                "order_id=" + encodeURIComponent(orderId) +
                "&status=" + encodeURIComponent(newStatus) +
                "&csrf=" + encodeURIComponent(csrfToken)
            );
        });
    }
}


searchInput.addEventListener("input", function () {

    clearTimeout(searchTimer);

    let search = searchInput.value.trim();

    if (search === "") {
        location.reload();
        return;
    }

    searchTimer = setTimeout(function () {

        requestNumber++;

        let currentRequest = requestNumber;

        requestJSON(
            "../Controller/orders-search.php?search=" +
            encodeURIComponent(search),

            function (data) {

                if (currentRequest !== requestNumber) return;

                displayOrders(data);
            },

            function () {

                if (currentRequest !== requestNumber) return;

                searchMessage.innerHTML = "Search failed. Please try again.";
                searchMessage.style.color = "red";
            }
        );

    }, 250);

});


let searchBtn = document.getElementById("searchBtn");

searchBtn.addEventListener("click", function () {
    searchInput.dispatchEvent(new Event("input"));
});


let resetBtn = document.getElementById("resetBtn");

resetBtn.addEventListener("click", function () {
    searchInput.value = "";
    location.reload();
});
