document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    if (form) {

        form.addEventListener("submit", function (event) {

            const name = document.querySelector('input[name="name"]').value.trim();
            const email = document.querySelector('input[name="email"]').value.trim();
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const course = document.querySelector('input[name="course"]').value.trim();

            if (name === "" || email === "" || phone === "" || course === "") {
                alert("Please fill all fields.");
                event.preventDefault();
                return;
            }

            if (phone.length < 10) {
                alert("Please enter a valid phone number.");
                event.preventDefault();
                return;
            }

            alert("Form submitted successfully!");

        });

    }

});