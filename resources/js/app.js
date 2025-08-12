import { parsePhoneNumberFromString } from 'libphonenumber-js';
import './bootstrap';
import intlTelInput from "intl-tel-input";
import "intl-tel-input/build/css/intlTelInput.css";

const phoneInput = document.querySelector("#phone");
const phoneError = document.querySelector("#phone-error");
const phoneCorrect = document.querySelector("#phone-correct");

let iti;

if (phoneInput) {
    // Initialize intl-tel-input for design + formatting
    iti = intlTelInput(phoneInput, {
        initialCountry: "ph", // default to Philippines
        nationalMode: true,
        separateDialCode: true,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
    });

    phoneInput.addEventListener("input", () => {
        const countryCode = iti.getSelectedCountryData().iso2.toUpperCase(); // dynamic country
        const phoneNumber = parsePhoneNumberFromString(phoneInput.value, countryCode);

        if (phoneNumber && phoneNumber.isValid()) {
            console.log("✅ Valid:", phoneNumber.formatInternational());
            // Show success message
    if (phoneCorrect) {
        // phoneCorrect.textContent = "Valid phone number";
        // phoneCorrect.classList.remove("hidden"); // unhide
        // phoneError.classList.add("hidden"); // hide
    }
        } else {
            console.log("❌ Invalid phone number");
            if (phoneError) {
            // phoneError.textContent = "Invalid phone number";
            // phoneError.classList.remove("hidden"); // unhide error
            // phoneCorrect.classList.add("hidden"); // unhide error
        }
        }
    });
}
