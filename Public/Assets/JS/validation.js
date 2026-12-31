// Named validation functions follow the Project V1 / faculty examples.
function formValue(form, name) {
    var field = form.elements.namedItem(name);
    return field ? field.value.trim() : "";
}

function validText(form, name, max) {
    var value = formValue(form, name);
    return value !== "" && value.indexOf("\0") === -1 && value.length <= max;
}

function validId(value) {
    return /^[1-9][0-9]*$/.test(String(value));
}

function validPassword(password) {
    return password.length >= 8 && new TextEncoder().encode(password).length <= 72 &&
        /[A-Z]/.test(password) && /[a-z]/.test(password) &&
        /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password);
}

function validDate(value) {
    if (!/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/.test(value)) {
        return false;
    }
    var date = new Date(value + "T00:00:00Z");
    return !isNaN(date.getTime()) && date.toISOString().substring(0, 10) === value;
}

function validBudget(value) {
    return /^(?:[0-9]{1,10}(?:\.[0-9]{1,2})?|\.[0-9]{1,2})$/.test(value);
}

function validRating(value) {
    return /^[1-5]$/.test(value);
}

function validationMessage(form, message) {
    var box = form.querySelector(".form-error");
    if (!box) {
        box = document.createElement("p");
        box.className = "form-error";
        box.setAttribute("aria-live", "polite");
        form.appendChild(box);
    }
    box.textContent = message;
    return message === "";
}

function validateLogin() {
    var email = document.getElementById("email");
    var password = document.getElementById("password").value;
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim()) || password === "") {
        return validationMessage(email.form, "Enter a valid email and password.");
    }
    return validationMessage(email.form, "");
}

function validateRegister() {
    var name = document.getElementById("fullname").value.trim();
    var email = document.getElementById("email");
    var department = document.getElementById("department").value.trim();
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirmPassword").value;
    var form = email.form;

    if (name === "" || department === "") {
        return validationMessage(form, "Enter your full name and department.");
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        return validationMessage(form, "Enter a valid email address.");
    }
    if (!validPassword(password)) {
        return validationMessage(form, "Use 8-72 characters with uppercase, lowercase, a number and a symbol.");
    }
    if (password !== confirm) {
        return validationMessage(form, "Passwords do not match.");
    }
    return validationMessage(form, "");
}

function validatePassword(form) {
    var password = form.elements["password"].value;
    var confirm = form.elements["confirm_password"];
    if (!validPassword(password)) {
        return validationMessage(form, "Use 8-72 characters with uppercase, lowercase, a number and a symbol.");
    }
    if (confirm && password !== confirm.value) {
        return validationMessage(form, "Passwords do not match.");
    }
    return validationMessage(form, "");
}

function validateChangePassword(form) {
    if (form.elements["current_password"].value === "") {
        return validationMessage(form, "Enter your current password.");
    }
    return validatePassword(form);
}

function validateApply(form) {
    if (!validId(formValue(form, "id")) || !validText(form, "reason", 1000) ||
        !validText(form, "interests", 250)) {
        return validationMessage(form, "Enter a valid reason and interests.");
    }
    return validationMessage(form, "");
}

function validateDuty(form) {
    if (!validText(form, "task", 250) || !validDate(formValue(form, "due_date"))) {
        return validationMessage(form, "Enter a duty and a valid due date.");
    }
    return validationMessage(form, "");
}

function validateActivity(form) {
    if (!validText(form, "title", 150) || !validDate(formValue(form, "activity_date")) ||
        !validText(form, "venue", 150) || !validText(form, "description", 2000) ||
        !validBudget(formValue(form, "budget"))) {
        return validationMessage(form, "Enter a valid title, date, venue, description and budget.");
    }
    return validationMessage(form, "");
}

function validateReview(form) {
    var type = formValue(form, "review_type");
    var decision = formValue(form, "decision");
    var comment = formValue(form, "comment");
    if (["plan", "budget"].indexOf(type) === -1 ||
        ["approved", "rejected"].indexOf(decision) === -1 ||
        (decision === "rejected" && comment === "") || comment.length > 1000) {
        return validationMessage(form, "Choose a valid review and include a comment when rejecting.");
    }
    return validationMessage(form, "");
}

function validateCompletion(form) {
    return validationMessage(form, validText(form, "summary", 2000) ? "" : "Enter the completion summary.");
}

function validateFeedback(form) {
    if (!validRating(formValue(form, "rating")) || !validText(form, "comments", 1000)) {
        return validationMessage(form, "Choose 1-5 stars and enter comments.");
    }
    return validationMessage(form, "");
}

function validateEvaluation(form) {
    if (!validRating(formValue(form, "rating")) || !validText(form, "recommendations", 2000)) {
        return validationMessage(form, "Choose 1-5 stars and enter recommendations.");
    }
    return validationMessage(form, "");
}

function validateClubProfile(form) {
    if (!validText(form, "description", 2000) || !validText(form, "recruitment_notice", 1000)) {
        return validationMessage(form, "Enter the description and recruitment notice.");
    }
    return validationMessage(form, "");
}

function validateClub(form) {
    var image = formValue(form, "image");
    if (!validId(formValue(form, "category_id")) || !validText(form, "name", 150) ||
        !validText(form, "description", 2000) || !validText(form, "recruitment_notice", 1000) ||
        (image !== "" && !/^club-(?:0[1-9]|1[0-9]|20)\.jpg$/.test(image))) {
        return validationMessage(form, "Enter valid club details and select a supplied illustration or no illustration.");
    }
    return validationMessage(form, "");
}

function validateCategory(form) {
    return validationMessage(form, validText(form, "name", 80) ? "" : "Enter a valid category name.");
}

function validatePolicy(form) {
    if (!validText(form, "title", 150) || !validText(form, "content", 3000)) {
        return validationMessage(form, "Enter a valid policy title and content.");
    }
    return validationMessage(form, "");
}

function validateRoleAssignment(form) {
    var role = formValue(form, "role");
    if (["student", "executive", "advisor", "admin"].indexOf(role) === -1 ||
        ((role === "executive" || role === "advisor") && !validId(formValue(form, "club_id")))) {
        return validationMessage(form, "Select a valid role and an active club if required.");
    }
    return validationMessage(form, "");
}

function validateProfile(form) {
    if (!validText(form, "name", 100) || !validText(form, "department", 100)) {
        return validationMessage(form, "Enter your name and department.");
    }
    return validationMessage(form, "");
}

// Confirm requested state changes before submitting the form.
var confirmForms = document.querySelectorAll(".confirm-action");
for (var j = 0; j < confirmForms.length; j++) {
    confirmForms[j].addEventListener("submit", function(event) {
        if (!window.confirm("Confirm this action?")) { event.preventDefault(); }
    });
}
