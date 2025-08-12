// app.js or bootstrap.js
import './bootstrap';
import intlTelInput from "intl-tel-input";
import "intl-tel-input/build/css/intlTelInput.css";

// Wait until DOM is ready
document.addEventListener("DOMContentLoaded", () => {
    const phoneInput = document.querySelector("#phone");
    const phoneHidden = document.querySelector("#phone_full");
    const phoneError = document.querySelector("#phone-error");

    if (phoneInput) {
        const iti = intlTelInput(phoneInput, {
            initialCountry: "ph",
            nationalMode: false,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
        });

        phoneInput.addEventListener("blur", () => {
            if (phoneInput.value.trim()) {
                if (iti.isValidNumber()) {
                    phoneError.classList.add("hidden");
                    phoneHidden.value = iti.getNumber();
                } else {
                    phoneError.textContent = "Invalid phone number.";
                    phoneError.classList.remove("hidden");
                }
            }
        });
    }
});
