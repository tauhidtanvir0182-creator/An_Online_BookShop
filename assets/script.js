function changeMode() {
    if (document.body.className === "dark-mode") {
        document.body.className = "";
        document.getElementById("darkModeBtn").innerHTML = "Dark Mode";
    } else {
        document.body.className = "dark-mode";
        document.getElementById("darkModeBtn").innerHTML = "Light Mode";
    }
}

function checkBook() {
    let isValid = true;
    document.getElementById("titleError").textContent = "";
    document.getElementById("authorError").textContent = "";
    document.getElementById("categoryError").textContent = "";
    document.getElementById("priceError").textContent = "";
    document.getElementById("stock_quantityError").textContent = "";
    let title = document.getElementById("title").value.trim();
    let author = document.getElementById("author").value.trim();
    let category = document.getElementById("category").value.trim();
    let price = document.getElementById("price").value.trim();
    let stock = document.getElementById("stock_quantity").value.trim();
    if (title.length < 2) {
        document.getElementById("titleError").textContent = "Title needs at least 2 characters.";
        isValid = false;
    }
    if (author.length < 2) {
        document.getElementById("authorError").textContent = "Author needs at least 2 characters.";
        isValid = false;
    }
    if (category === "") {
        document.getElementById("categoryError").textContent = "Please select a category.";
        isValid = false;
    }
    if (price === "" || price < 1) {
        document.getElementById("priceError").textContent = "Price must be above 0.";
        isValid = false;
    }
    if (stock === "" || stock < 0) {
        document.getElementById("stock_quantityError").textContent = "Enter a stock of 0 or more.";
        isValid = false;
    }
    return isValid;
}

function showMessage(text, color) {
    let message = document.getElementById("searchMessage");
    message.textContent = text;
    message.style.color = color;
}

function addCell(row, text) {
    let cell = document.createElement("td");
    cell.textContent = text;
    row.appendChild(cell);
    return cell;
}

function showBooks(books) {
    let table = document.getElementById("bookRows");
    table.innerHTML = "";
    for (let book of books) {
        let row = document.createElement("tr");
        let coverCell = addCell(row, "");
        if (book.cover_image !== "") {
            let image = document.createElement("img");
            image.setAttribute("src", book.cover_image);
            image.setAttribute("alt", book.title + " book cover");
            image.className = "book-cover";
            coverCell.appendChild(image);
        } else {
            let box = document.createElement("div");
            box.textContent = "Book Cover";
            box.className = "book-cover no-cover";
            coverCell.appendChild(box);
        }
        let link = document.createElement("a");
        link.href = "../View/bookdetails.php?id=" + book.book_id;
        link.textContent = book.title;
        addCell(row, "").appendChild(link);
        addCell(row, book.author);
        addCell(row, book.category);
        addCell(row, book.price + " BDT");
        let status = document.createElement("span");
        if (book.stock_quantity > 0) {
            status.textContent = "Available";
            status.className = "status available";
        } else {
            status.textContent = "Out of Stock";
            status.className = "status out-of-stock";
        }
        addCell(row, "").appendChild(status);
        table.appendChild(row);
    }
}

// AJAX: runs on every key press and category change
function liveSearch() {
    let search = document.getElementById("searchBook").value.trim();
    let category = document.getElementById("searchCategory").value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "../Controller/search.php?search=" + encodeURIComponent(search) +
        "&category=" + encodeURIComponent(category), true);
    xhr.onload = function () {
        if (xhr.status !== 200) { showMessage("Search failed.", "red"); return; }
        let books = JSON.parse(xhr.responseText);
        showBooks(books);
        if (books.length === 0) {
            showMessage("No matching book found.", "red");
        } else {
            showMessage(books.length + " book(s) found.", "green");
        }
    };
    xhr.onerror = function () { showMessage("Search failed.", "red"); };
    xhr.send();
    return false;
}

let searchBox = document.getElementById("searchBook");
if (searchBox) {
    searchBox.addEventListener("input", liveSearch);
}

function showAll() {
    document.getElementById("searchBook").value = "";
    document.getElementById("searchCategory").value = "";
    liveSearch();
}
