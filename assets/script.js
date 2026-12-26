function changeMode() {
    if (document.body.className === "dark-mode") {
        document.body.className = "";
        document.getElementById("darkModeBtn").innerHTML = "Dark Mode";
    } else {
        document.body.className = "dark-mode";
        document.getElementById("darkModeBtn").innerHTML = "Light Mode";
    }
}

if (document.getElementById("addform")) {
document.getElementById("addform").addEventListener("submit", function(event) {
        let isValid = true;

    document.getElementById("titleError").textContent = "";
    document.getElementById("authorError").textContent = "";
    document.getElementById("categoryError").textContent = "";
    document.getElementById("priceError").textContent = "";
    document.getElementById("stockError").textContent = "";

    let title = document.getElementById("title").value.trim();
    let author = document.getElementById("author").value.trim();
    let category = document.getElementById("category").value;
    let price = document.getElementById("price").value.trim();
    let stock = document.getElementById("stock").value.trim();

    if (title === "") {
        document.getElementById("titleError").textContent = "Book title is required.";
        isValid = false;
    } else if (title.length < 2) {
        document.getElementById("titleError").textContent = "Book title must contain at least 2 characters.";
        isValid = false;
    }

    if (author === "") {
        document.getElementById("authorError").textContent = "Author name is required.";
        isValid = false;
    } else if (author.length < 2) {
        document.getElementById("authorError").textContent = "Author name must contain at least 2 characters.";
        isValid = false;
    }

    if (category === "") {
        document.getElementById("categoryError").textContent = "Please select a category.";
        isValid = false;
    }

    if (price === "") {
        document.getElementById("priceError").textContent = "Price is required.";
        isValid = false;
    } else if (isNaN(Number(price)) || Number(price) <= 0) {
        document.getElementById("priceError").textContent = "Price must be greater than 0.";
        isValid = false;
    }

    if (stock === "") {
        document.getElementById("stockError").textContent = "Stock quantity is required.";
        isValid = false;
    } else if (isNaN(Number(stock)) || Number(stock) < 0 || Number(stock) % 1 !== 0) {
        document.getElementById("stockError").textContent = "Stock must be a whole number and cannot be negative.";
        isValid = false;
    }

    if (isValid === false) {
        event.preventDefault();
    }
});


document.getElementById("editform").addEventListener("submit", function(event) {
        let isValid = true;

    document.getElementById("bookError").textContent = "";
    document.getElementById("quantityError").textContent = "";
    document.getElementById("editpriceError").textContent = "";

    let book = document.getElementById("book").value;
    let quantity = document.getElementById("quantity").value.trim();
    let price = document.getElementById("editprice").value.trim();

    if (book === "") {
        document.getElementById("bookError").textContent = "Please select a book.";
        isValid = false;
    }

    if (quantity === "") {
        document.getElementById("quantityError").textContent = "Remaining quantity is required.";
        isValid = false;
    } else if (isNaN(Number(quantity)) || Number(quantity) < 0 || Number(quantity) % 1 !== 0) {
        document.getElementById("quantityError").textContent = "Quantity must be a whole number and cannot be negative.";
        isValid = false;
    }

    if (price !== "" && (isNaN(Number(price)) || Number(price) <= 0)) {
        document.getElementById("editpriceError").textContent = "Price must be greater than 0.";
        isValid = false;
    }

    if (isValid === false) {
        event.preventDefault();
    }
});
}

function showMessage(text, type) {
    let message = document.getElementById("searchMessage");
    message.textContent = text;
    message.className = "message " + type;
}

function showBooks(books) {
    let table = document.getElementById("booktable").getElementsByTagName("tbody")[0];
    table.innerHTML = "";
    for (let book of books) {
        let row = document.createElement("tr");
        let coverCell = document.createElement("td");
        if (book.cover !== "") {
            let image = document.createElement("img");
            image.className = "book-cover";
            image.src = book.cover;
            image.alt = book.title + " book cover";
            coverCell.appendChild(image);
        }
        row.appendChild(coverCell);
        let values = [book.title, book.author, book.category, book.price + " BDT"];
        for (let value of values) {
            let cell = document.createElement("td");
            cell.textContent = value;
            row.appendChild(cell);
        }
        let statusCell = document.createElement("td");
        let status = document.createElement("span");
        if (Number(book.stock) > 0) {
            status.className = "status available";
            status.textContent = "Available";
        } else {
            status.className = "status out-of-stock";
            status.textContent = "Out of Stock";
        }
        statusCell.appendChild(status);
        row.appendChild(statusCell);
        table.appendChild(row);
    }
}

function loadBooks(search, category, message) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/search.php?search=" + encodeURIComponent(search) + "&category=" + encodeURIComponent(category));
    xhr.onload = function () {
        if (xhr.status !== 200) { showMessage("Search failed.", "error-message"); return; }
        let books = JSON.parse(xhr.responseText);
        showBooks(books);
        if (books.length === 0) {
            showMessage("No matching book found. Try another search.", "error-message");
        } else {
            showMessage(message, "success-message");
        }
    };
    xhr.onerror = function () { showMessage("Search failed.", "error-message"); };
    xhr.send();
}

let searchForm = document.getElementById("searchform");
if (searchForm) {
    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();
        let search = document.getElementById("searchBook").value.trim();
        let category = document.getElementById("searchCategory").value;
        if (search === "" && category === "") {
            showMessage("Enter a title or author, or select a category.", "error-message");
            return;
        }
        loadBooks(search, category, "Matching book(s) found.");
    });
    document.getElementById("showAllButton").addEventListener("click", function () {
        searchForm.reset();
        loadBooks("", "", "All books are displayed.");
    });
}
