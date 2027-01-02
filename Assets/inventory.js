
// AJAX GET request (Teacher's method)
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

// Update book status
function updateStatus() {
    let rows = document.querySelectorAll("tbody tr");

    for (let row of rows) {
        let available = Number(row.cells[4].textContent);

        if (available === 0) {
            row.cells[5].textContent = "Out of Stock";
        }
        else if (available <= 5) {
            row.cells[5].textContent = "Low Stock";
        }
        else {
            row.cells[5].textContent = "In Stock";
        }
    }
}

// Update summary
function updateSummary() {
    let rows = document.querySelectorAll("tbody tr");

    let inStock = 0;
    let lowStock = 0;
    let outOfStock = 0;

    for (let row of rows) {
        let available = Number(row.cells[4].textContent);

        if (available === 0) {
            outOfStock++;
        }
        else if (available <= 5) {
            lowStock++;
        }
        else {
            inStock++;
        }
    }

    document.getElementById("total").value = rows.length;
    document.getElementById("instock").value = inStock;
    document.getElementById("low").value = lowStock;
    document.getElementById("out").value = outOfStock;
}

// Load books from AJAX response
function displayBooks(books) {
    let tbody = document.querySelector("tbody");

    tbody.textContent = "";

    for (let book of books) {
        let row = document.createElement("tr");

        let values = [
            book.book_id,
            book.book_name,
            book.category,
            book.total_stock,
            book.available_stock
        ];

        for (let value of values) {
            let cell = document.createElement("td");
            cell.textContent = value;
            row.appendChild(cell);
        }

        let status = document.createElement("td");
        status.className = "stockStatus";
        row.appendChild(status);

        let action = document.createElement("td");
        let button = document.createElement("button");

        button.type = "button";
        button.className = "editBtn";
        button.textContent = "Edit Stock";

        action.appendChild(button);
        row.appendChild(action);

        tbody.appendChild(row);
    }

    updateStatus();
    updateSummary();
}

// AJAX Search
function searchBooks() {
    let search = document.getElementById("searchInput").value.trim();

    requestJSON(
        "../Controller/inventory-search.php?search=" +
        encodeURIComponent(search),

        function (books) {
            displayBooks(books);

            let message = document.getElementById("searchMessage");

            if (books.length === 0) {
                message.textContent = "No books found!";
                message.style.color = "red";
            }
            else {
                message.textContent = books.length + " books found";
                message.style.color = "green";
            }
        },

        function () {
            document.getElementById("searchMessage").textContent =
                "Search failed!";
        }
    );
}

// AJAX Stock Update
function updateStock(bookId, newStock, row) {
    let xhr = new XMLHttpRequest();

    xhr.open("POST", "../Controller/inventory-update.php", true);

    xhr.onload = function () {
        if (xhr.status !== 200) {
            alert("Stock update failed!");
            return;
        }

        let data;

        try {
            data = JSON.parse(xhr.responseText);
        }
        catch (error) {
            alert("Invalid server response!");
            return;
        }

        if (data.success) {
            row.cells[4].textContent = newStock;

            updateStatus();
            updateSummary();

            alert("Stock updated successfully!");
        }
        else {
            alert(data.error || "Stock update failed!");
        }
    };

    xhr.onerror = function () {
        alert("Could not connect to server!");
    };

    let formData = new FormData();

    let csrf = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    formData.append("csrf", csrf);
    formData.append("book_id", bookId);
    formData.append("available_stock", newStock);

    xhr.send(formData);
}

// Edit Stock button
document.querySelector("tbody").addEventListener("click", function (event) {
    if (!event.target.classList.contains("editBtn")) {
        return;
    }

    let row = event.target.closest("tr");

    let bookId = row.cells[0].textContent;
    let totalStock = Number(row.cells[3].textContent);
    let available = row.cells[4].textContent;

    let newStock = prompt("Enter available stock:", available);

    if (newStock === null || newStock.trim() === "") {
        return;
    }

    if (!/^\d+$/.test(newStock.trim())) {
        alert("Please enter a valid whole number!");
        return;
    }

    newStock = Number(newStock);

    if (newStock > totalStock) {
        alert("Available stock cannot exceed total stock!");
        return;
    }

    updateStock(bookId, newStock, row);
});

// Search button
document.getElementById("searchBtn").addEventListener("click", searchBooks);

// Live search
let searchTimer;

document.getElementById("searchInput").addEventListener("input", function () {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(searchBooks, 250);
});

// Reset button
document.getElementById("resetBtn").addEventListener("click", function () {
    document.getElementById("searchInput").value = "";
    document.getElementById("searchMessage").textContent = "";

    searchBooks();
});

// Initial summary
updateStatus();
updateSummary();
