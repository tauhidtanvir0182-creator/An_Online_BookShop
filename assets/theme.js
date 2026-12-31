
let themeBtn = document.getElementById("themeBtn");

themeBtn.addEventListener("click", function() {

    if (document.body.className === "dark-mode") {

        document.body.className = "";

        themeBtn.textContent = "Dark Mode";
        document.cookie = "theme=light; max-age=2592000; path=/";

    }
    else {

        document.body.className = "dark-mode";

        themeBtn.textContent = "Light Mode";
        // Cookie: PHP reads it so every page opens in the chosen theme
        document.cookie = "theme=dark; max-age=2592000; path=/";

    }

});

themeBtn.addEventListener("mouseover", function() {

    if (document.body.className === "dark-mode") {
        themeBtn.textContent = "Switch to Light Mode";
    }
    else {
        themeBtn.textContent = "Switch to Dark Mode";
    }

});

themeBtn.addEventListener("mouseout", function() {

    if (document.body.className === "dark-mode") {
        themeBtn.textContent = "Light Mode";
    }
    else {
        themeBtn.textContent = "Dark Mode";
    }

});
