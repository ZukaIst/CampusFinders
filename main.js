
// Wait until the HTML document is loaded

document.addEventListener("DOMContentLoaded", function () {


    // ========================================
    // 1. Confirm post deletion
    // ========================================

    const deleteForms =
        document.querySelectorAll(".delete-form");


    deleteForms.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const confirmed = confirm(

                "Are you sure you want to delete this post? " +

                "This action cannot be undone."

            );


            // Cancel the form submission if declined

            if (!confirmed) {

                event.preventDefault();

            }

        });

    });



    // ========================================
    // 2. Confirm returned items
    // ========================================

    const returnForms =
        document.querySelectorAll('form[action="resolve.php"]');


    returnForms.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const confirmed = confirm(

                "Has this item been recovered or returned?"

            );

            if (!confirmed) {

                event.preventDefault();

            }

        });

    });



    // ========================================
    // 3. Show and hide typed passwords
    // ========================================

    const passwordButtons =
        document.querySelectorAll(".password-toggle");


    passwordButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            // Retrieve the associated password input

            const targetId = button.dataset.target;

            const passwordInput =
                document.getElementById(targetId);


            // Stop if the input does not exist

            if (!passwordInput) {

                return;

            }


            // Change the visibility of the password

            if (passwordInput.type === "password") {

                passwordInput.type = "text";

                button.textContent = "Hide";

                button.setAttribute("aria-pressed", "true");

            } else {

                passwordInput.type = "password";

                button.textContent = "Show";

                button.setAttribute("aria-pressed", "false");

            }

        });

    });



    // ========================================
    // 4. Check that passwords match
    // ========================================

    const password =

        document.getElementById("new_password")

        || document.getElementById("password");


    const confirmPassword =
        document.getElementById("confirm_password");


    // Only run on pages containing both password fields

    if (password && confirmPassword) {

        function checkPasswords() {

            if (password.value !== confirmPassword.value) {

                confirmPassword.setCustomValidity(

                    "Passwords do not match."

                );

            } else {

                confirmPassword.setCustomValidity("");

            }

        }


        // Validate whenever either password changes

        password.addEventListener(

            "input",

            checkPasswords

        );


        confirmPassword.addEventListener(

            "input",

            checkPasswords

        );

    }


});