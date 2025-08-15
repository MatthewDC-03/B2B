import { parsePhoneNumberFromString } from 'libphonenumber-js';
import './bootstrap';
import intlTelInput from "intl-tel-input";
import "intl-tel-input/build/css/intlTelInput.css";

const phoneInput = document.querySelector("#phone");
const phoneError = document.querySelector("#phone-error");
const phoneCorrect = document.querySelector("#phone-correct");
const fullPhoneInput = document.querySelector("#full-phone");

let iti;


if (phoneInput) {
    const container = phoneInput.parentNode;
    container.style.position = "relative";
    const iti = intlTelInput(phoneInput, {
        initialCountry: "ph",
        nationalMode: true,
        dropdownContainer: container,
        separateDialCode: true,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
    });

    const validatePhone = async () => {
        const countryCode = iti.getSelectedCountryData().iso2.toUpperCase();
        const phoneNumber = parsePhoneNumberFromString(phoneInput.value, countryCode);

        if (phoneNumber && phoneNumber.isValid()) {
            phoneError.classList.add("hidden");
            fullPhoneInput.value = phoneNumber.number;// E.164 format
            console.log("Valid phone number:", fullPhoneInput.value);
            fetch("/check-phone",{
                method: "POST",
                headers: {
                    "Content-Type":"application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                },
                body: JSON.stringify({phone: fullPhoneInput.value})
            })
            .then(response=>response.json())
            .then(data=>{
                if(data.exists){
                    phoneError.textContent="Phone number already registered.";
                    phoneError.classList.remove("hidden");
                    fullPhoneInput.value = "";
                }
            })
            .catch(err =>{
                console.error("Error checking phone:", err);
            });
            return true;
        } else {
            phoneError.classList.remove("hidden");
            fullPhoneInput.value = "";
            console.log("Invalid phone number");
            return false;
        }
    };

    phoneInput.addEventListener("input", validatePhone);

    // Final check on form submit
    phoneInput.closest("form").addEventListener("submit", (e) => {
        if (!validatePhone()) {
            e.preventDefault();
        }
    });
}

