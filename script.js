// Green Transport Pool - Form Validation

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("registrationForm");

    if (form) {

        form.addEventListener("submit", function (event) {

            const name = document.getElementById("name").value.trim();
            const usn = document.getElementById("usn").value.trim();
            const email = document.getElementById("email").value.trim();
            const phone = document.getElementById("phone").value.trim();
            const start = document.getElementById("start").value.trim();
            const destination = document.getElementById("destination").value.trim();

            if (name === "" || usn === "" || email === "" ||
                phone === "" || start === "" || destination === "") {

                alert("Please fill in all required fields.");
                event.preventDefault();
                return;
            }

            const phonePattern = /^[0-9]{10}$/;

            if (!phonePattern.test(phone)) {
                alert("Please enter a valid 10-digit phone number.");
                event.preventDefault();
                return;
            }

            if (start.toLowerCase() === destination.toLowerCase()) {
                alert("Starting location and destination cannot be the same.");
                event.preventDefault();
                return;
            }

            alert("Your registration details are valid. Submitting form...");

        });

    }

});