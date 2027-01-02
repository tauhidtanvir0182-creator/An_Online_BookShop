
let loginBtn = document.getElementById("loginBtn");

let adminInput = document.getElementById("admin");
let passwordInput = document.getElementById("password");

let jsMessage = document.getElementById("jsMessage");
let phpMessage = document.getElementById("phpMessage");

let loginForm = loginBtn.closest("form");

function showMessage(text, color) {
    jsMessage.textContent = text;
    jsMessage.style.color = color;
}

// JavaScript validation

loginForm.addEventListener("submit", function (event) {

    let admin = adminInput.value.trim();
    let password = passwordInput.value;

    jsMessage.textContent = "";

    if (admin === "") {
        event.preventDefault();
        showMessage("Please enter Admin ID!", "red");
        adminInput.focus();
        return;
    }

    if (password.trim() === "") {
        event.preventDefault();
        showMessage("Please enter Password!", "red");
        passwordInput.focus();
        return;
    }

});

// PHP lock countdown display

if (phpMessage) {

    let remaining = 60;

    let lockMatch = phpMessage.textContent.match(
        /Login locked! Try again in (\d+) seconds/
    );

    if (lockMatch) {

        remaining = Number(lockMatch[1]);

        loginBtn.disabled = true;

        let timer = setInterval(function () {

            remaining--;

            if (remaining > 0) {

                phpMessage.textContent =
                    "Login locked! Try again in " +
                    remaining + " seconds.";

            } else {

                clearInterval(timer);

                phpMessage.textContent =
                    "Lock expired. You can try again.";

                phpMessage.style.color = "green";

                loginBtn.disabled = false;
            }

        }, 1000);

    }
}




