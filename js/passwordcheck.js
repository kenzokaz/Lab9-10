const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirm_password");

confirmPassword.addEventListener("keyup", () => {
    if (password.value !== confirmPassword.value) {
        confirmPassword.style.borderColor = "red";
    } else {
        confirmPassword.style.borderColor = "green";
    }
});