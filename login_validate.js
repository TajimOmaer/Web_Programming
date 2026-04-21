function validate_Form() {
    let username = document.getElementById("User_name").value.trim();
    let password = document.getElementById("password").value.trim();

    if (username === "") {
        alert("Please Fill Up the Form!!");
        return false;
    }

    if (password === "") {
        alert("Password cannot be empty");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters long");
        return false;
    }

    alert("Login Successful!");
    return true;
}