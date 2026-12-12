
document.getElementById("loginForm")
.addEventListener("submit", function(event) {

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    if (email === "" || password === "") {
        event.preventDefault();
        alert("Please enter email and password!");
        return;
    }

    if (!email.includes("@")) {
        event.preventDefault();
        alert("Please enter a valid email!");
    }

});