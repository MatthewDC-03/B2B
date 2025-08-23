// FORGOT_PASSWORD

const forgotPasswordEmail = document.getElementById('forgotPasswordEmail')
const forgotPasswordEmailSpan = document.getElementById('emailForgotPasswordCorrect')
const forgotPasswordEmailWrong = document.getElementById('emailForgotPasswordWrong')
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

/* PASSWORD */
const forgotPasswordReset = document.querySelector("#passwordResetpassword");
const forgotPasswordResetSpan = document.querySelector("#passwordResetCorrect");
const forgotPasswordResetWrong = document.querySelector("#passwordResetWrong");
const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z]).{8,}$/;

/* CONFIRM PASSWORD */
const forgotPasswordConfirmReset = document.querySelector("#confirmPasswordReset");
const forgotPasswordConfirmResetSpan = document.querySelector("#confirmPasswordCorrectReset");
const forgotPasswordConfirmResetWrong = document.querySelector("#confirmPasswordWrongReset");


if(forgotPasswordEmail){
    forgotPasswordEmail.addEventListener("input", () => {
        if(emailRegex.test(forgotPasswordEmail.value)){
            forgotPasswordEmail.style.borderColor = "#05df72";
            forgotPasswordEmailSpan.classList.add("flex");
            forgotPasswordEmailSpan.classList.remove("hidden");
            forgotPasswordEmailWrong.classList.add("hidden");
        }
        else{
            forgotPasswordEmail.style.borderColor = "#d1d5dc";
            forgotPasswordEmailSpan.classList.add("hidden");
            forgotPasswordEmailSpan.classList.remove("flex");
            forgotPasswordEmailWrong.classList.add("hidden");
        }
    });
}

if(forgotPasswordReset && forgotPasswordResetSpan && forgotPasswordResetWrong){
    forgotPasswordReset.addEventListener("input", () => {
        if (passwordRegex.test(forgotPasswordReset.value)) {
            forgotPasswordReset.style.borderColor = "#05df72";
            forgotPasswordResetSpan.classList.add("flex");
            forgotPasswordResetSpan.classList.remove("hidden");
            forgotPasswordResetWrong.classList.add("hidden");
            
        } else {
            forgotPasswordReset.style.borderColor = "#d1d5dc";
            forgotPasswordResetSpan.classList.add("hidden");
            forgotPasswordResetSpan.classList.remove("flex");
            forgotPasswordResetWrong.classList.add("hidden");
        }
    });
}

if(forgotPasswordConfirmReset){
    forgotPasswordConfirmReset.addEventListener("input", () => {
        if (forgotPasswordConfirmReset.value === forgotPasswordReset.value && forgotPasswordConfirmReset.value !== "" && passwordRegex.test(forgotPasswordConfirmReset.value)) {
            forgotPasswordConfirmReset.style.borderColor = "#05df72";
            forgotPasswordConfirmResetSpan.classList.add("flex");
            forgotPasswordConfirmResetSpan.classList.remove("hidden");
            forgotPasswordConfirmResetWrong.classList.add("hidden");
        } else {
            forgotPasswordConfirmReset.style.borderColor = "#d1d5dc";
            forgotPasswordConfirmResetSpan.classList.add("hidden");
            forgotPasswordConfirmResetSpan.classList.remove("flex");
            forgotPasswordConfirmResetWrong.classList.add("hidden");
        }
    });
}