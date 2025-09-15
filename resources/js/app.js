import { parsePhoneNumberFromString } from 'libphonenumber-js';
import './bootstrap';
import intlTelInput from "intl-tel-input";
import "intl-tel-input/build/css/intlTelInput.css";

/* =========== SIGN IN ========== */
/* EMAIL */
const loginEmail = document.querySelector("#signinEmail");
const loginEmailSpan = document.querySelector("#emailLoginCorrect");
const loginEmailWrong = document.querySelector("#emailLoginWrong");

/* PASSWORD */
const loginPassword = document.querySelector("#signinPassword");
const loginPasswordSpan = document.querySelector("#passwordLoginCorrect");
const loginPasswordWrong = document.querySelector("#passwordLoginWrong");

/* ========= SIGN UP ============*/
/* PHONE NUMBER */
const phoneInput = document.querySelector("#phone");
const phoneError = document.querySelector("#phone-error");
const phoneCorrect = document.querySelector("#phone-correct");
const fullPhoneInput = document.querySelector("#full-phone");
const phoneSpan = document.querySelector("#phoneCorrect");
const phoneWrong = document.querySelector("#phoneWrong");
let allowRedBorder = false;

/* ROLE */
const role = document.querySelector("#role");
const roleSpan = document.querySelector("#roleCorrect");
const roleWrong = document.querySelector("#roleWrong");

/* INDUSTRY */
const industry = document.querySelector("#industry");
const industrySpan = document.querySelector("#industryCorrect");
const industryWrong = document.querySelector("#industryWrong");

/* NAME */
const name = document.querySelector("#name");
const nameSpan = document.querySelector("#nameCorrect");
const nameWrong = document.querySelector("#nameWrong");

/* EMAIL */
const email = document.querySelector("#signupEmail");
const emailSpan = document.querySelector("#emailCorrect");
const emailWrong = document.querySelector("#emailWrong");
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

/* COMPANY NAME */
const companyname = document.querySelector("#companyname");
const companynameSpan = document.querySelector("#companyCorrect");
const companynameWrong = document.querySelector("#companyWrong");

/* PASSWORD */
const password = document.querySelector("#signUppassword");
const passwordSpan = document.querySelector("#passwordCorrect");
const passwordWrong = document.querySelector("#passwordWrong");
const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z]).{8,}$/;

/* CONFIRM PASSWORD */
const passwordConfirm = document.querySelector("#confirmPassword");
const passwordConfirmSpan = document.querySelector("#confirmPasswordCorrect");
const passwordConfirmWrong = document.querySelector("#confirmPasswordWrong");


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
            phoneInput.style.borderColor = "#05df72";
            phoneSpan.classList.add("flex");
            phoneSpan.classList.remove("hidden");
            phoneWrong.classList.add("hidden");
            fullPhoneInput.value = phoneNumber.number;// E.164 format
            console.log("Valid phone number:", fullPhoneInput.value);
            /* fetch("/check-phone",{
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
            }); */
            allowRedBorder = true;
            return true;
        }
        else{
            if(allowRedBorder){
                phoneInput.style.borderColor = "#ff6467";
                phoneSpan.classList.remove("flex");
                phoneSpan.classList.add("hidden");
                phoneWrong.classList.add("flex");
                phoneWrong.classList.remove("hidden");
                fullPhoneInput.value = "";
                console.log("Invalid phone number");
            }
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
/* FRONTEND VALIDATION - SIGN IN */
if(loginEmail){
    loginEmail.addEventListener("input", () => {
        if(emailRegex.test(loginEmail.value)){
            loginEmail.style.borderColor = "#05df72";
            loginEmailSpan.classList.add("flex");
            loginEmailSpan.classList.remove("hidden");
            loginEmailWrong.classList.add("hidden");
        }
        else{
            loginEmail.style.borderColor = "#d1d5dc";
            loginEmailSpan.classList.add("hidden");
            loginEmailSpan.classList.remove("flex");
            loginEmailWrong.classList.add("hidden");
        }
    });
}

if(loginPassword){
    loginPassword.addEventListener("input", () => {
        if (passwordRegex.test(loginPassword.value)) {
            loginPassword.style.borderColor = "#05df72";
            loginPasswordSpan.classList.add("flex");
            loginPasswordSpan.classList.remove("hidden");
            loginPasswordWrong.classList.add("hidden");
        } else {
            loginPassword.style.borderColor = "#d1d5dc";
            loginPasswordSpan.classList.add("hidden");
            loginPasswordSpan.classList.remove("flex");
            loginPasswordWrong.classList.add("hidden");
        }
    });
}
/* FRONTEND VALIDATION - SIGN UP */
if(name){
    name.addEventListener("input", () => {
        if (name.value.length >= 5) {
            name.style.borderColor = "#05df72";
            nameSpan.classList.add("flex");
            nameSpan.classList.remove("hidden");
            nameWrong.classList.add("hidden");

        } else {
            name.style.borderColor = "#d1d5dc";
            nameSpan.classList.add("hidden");
            nameSpan.classList.remove("flex");
            nameWrong.classList.add("hidden");
        }
    });
}

if(email){
    email.addEventListener("input", () => {
        if(emailRegex.test(email.value)){
            email.style.borderColor = "#05df72";
            emailSpan.classList.add("flex");
            emailSpan.classList.remove("hidden");
            emailWrong.classList.add("hidden");
        }
        else{
            email.style.borderColor = "#d1d5dc";
            emailSpan.classList.add("hidden");
            emailSpan.classList.remove("flex");
            emailWrong.classList.add("hidden");
        }
    })
}

if(companyname){
    companyname.addEventListener("input", () => {
        if (companyname.value.length >= 2) {

            companyname.style.borderColor = "#05df72";
            companynameSpan.classList.add("flex");
            companynameSpan.classList.remove("hidden");
            companynameWrong.classList.add("hidden");

        } else {
            companyname.style.borderColor = "#d1d5dc";
            companynameSpan.classList.add("hidden");
            companynameSpan.classList.remove("flex");
            companynameWrong.classList.add("hidden");
        }
    });
}

if(role){
    role.addEventListener("input", () => {
        if (role.value === "") {
            role.style.borderColor = "#d1d5dc";
            roleSpan.classList.add("hidden");
            roleSpan.classList.remove("flex");
            roleWrong.classList.add("hidden");
        } else {
            role.style.borderColor = "#05df72";
            roleSpan.classList.add("flex");
            roleSpan.classList.remove("hidden");
            roleWrong.classList.add("hidden");
        }
    });
}

if(industry){
    industry.addEventListener("input", () => {
        if (industry.value === "") {
            industry.style.borderColor = "#d1d5dc";
            industrySpan.classList.add("hidden");
            industrySpan.classList.remove("flex");
            industryWrong.classList.add("hidden");
        } else {
            industry.style.borderColor = "#05df72";
            industrySpan.classList.add("flex");
            industrySpan.classList.remove("hidden");
            industryWrong.classList.add("hidden");
        }
    });
}

if(password && passwordSpan && passwordWrong){
    password.addEventListener("input", () => {
        if (passwordRegex.test(password.value)) {
            password.style.borderColor = "#05df72";
            passwordSpan.classList.add("flex");
            passwordSpan.classList.remove("hidden");
            passwordWrong.classList.add("hidden");

        } else {
            password.style.borderColor = "#d1d5dc";
            passwordSpan.classList.add("hidden");
            passwordSpan.classList.remove("flex");
            passwordWrong.classList.add("hidden");
        }
    });
}

if(passwordConfirm){
    passwordConfirm.addEventListener("input", () => {
        if (passwordConfirm.value === password.value && passwordConfirm.value !== "" && passwordRegex.test(passwordConfirm.value)) {
            passwordConfirm.style.borderColor = "#05df72";
            passwordConfirmSpan.classList.add("flex");
            passwordConfirmSpan.classList.remove("hidden");
            passwordConfirmWrong.classList.add("hidden");
        } else {
            passwordConfirm.style.borderColor = "#d1d5dc";
            passwordConfirmSpan.classList.add("hidden");
            passwordConfirmSpan.classList.remove("flex");
            passwordConfirmWrong.classList.add("hidden");
        }
    });
}

// document.addEventListener("DOMContentLoaded", ()=>{
//     const industrySelect = document.getElementById("industry");
//     const otherWrapper = document.getElementById("otherIndustryWrapper");
//     const otherInput = document.getElementById('other_industry');

//        industrySelect.addEventListener('change', function() {
//         if (this.value === 'Other') {
//             otherWrapper.classList.remove('hidden');
//             otherInput.required = true; // make it required if visible
//         } else {
//             otherWrapper.classList.add('hidden');
//             otherInput.required = false;
//             otherInput.value = ''; // clear if user switches back
//         }
//     });
// });

document.addEventListener("DOMContentLoaded", () => {


    const industrySelect = document.getElementById("industry");
    const otherWrapper = document.getElementById("otherIndustryWrapper");
    const otherInput = document.getElementById("other_industry");

    if (industrySelect) { // only run if the element exists
        industrySelect.addEventListener("change", function () {
            if (this.value === "Other") {
                otherWrapper?.classList.remove("hidden");
                if (otherInput) {
                    otherInput.required = true;
                }
            } else {
                otherWrapper?.classList.add("hidden");
                if (otherInput) {
                    otherInput.required = false;
                    otherInput.value = "";
                }
            }
        });
    }
});



