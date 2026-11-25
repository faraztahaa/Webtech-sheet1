
// (ts1) Give each input field a green border if valid,
// or red if invalid.
function setFieldColor(field, valid) {
    if (valid) {
        field.style.borderColor = "green";
    } else {
        field.style.borderColor = "red";
    }
}

// (ts1) Check the login, registration and customer profile forms.
function validateForm() {

    // (ts1) Find the input fields using their HTML IDs.
    const username = document.getElementById("username");
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPassword");

    // (ts1) Username needs at least 5 characters,
    // one uppercase and one lowercase letter.
    const usernameValid = username.value.length >= 5 &&
        /[A-Z]/.test(username.value) &&
        /[a-z]/.test(username.value);

    // (ts1) Password needs at least 10 characters.
    const passwordValid = password.value.length >= 10;

    // (ts1) Show the validation result for each field.
    setFieldColor(username, usernameValid);
    setFieldColor(password, passwordValid);

    // (ts1) Check the repeated password only
    // on pages that have this field.
    let confirmValid = true;

    if (confirmPassword !== null) {

        // (ts1) The repeated password must be non-empty
        // and match the original password.
        confirmValid = confirmPassword.value !== "" &&
            confirmPassword.value === password.value;

        setFieldColor(confirmPassword, confirmValid);
    }

    // (ts1) Returning false stops form submission
    // if any check fails.
    return usernameValid && passwordValid && confirmValid;
}
