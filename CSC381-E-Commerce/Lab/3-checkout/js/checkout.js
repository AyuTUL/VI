const form = document.getElementById('checkout-form');
const email = document.getElementById('checkout-email');
const billingAddress = document.getElementById('billing-address');
const cardNumber = document.getElementById('card-number');
const emailSignature = document.getElementById('email-signature');

function setFeedback(input, feedbackId, message, showMessage) {
    input.setCustomValidity(message);
    input.setAttribute('aria-invalid', showMessage && message ? 'true' : 'false');
    document.getElementById(feedbackId).textContent = showMessage ? message : '';
}

function validateEmail(showMessage) {
    const value = email.value.trim();
    const message = !value
        ? 'Email is required.'
        : !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
            ? 'Enter a valid email address.'
            : '';
    setFeedback(email, 'email-feedback', message, showMessage);
}

function validateBillingAddress(showMessage) {
    const length = billingAddress.value.trim().length;
    const message = length < 5 || length > 255
        ? 'Billing address must be 5 to 255 characters.'
        : '';
    setFeedback(billingAddress, 'billing-feedback', message, showMessage);
}

function validCardNumber(digits) {
    if (digits.length < 13 || digits.length > 19) return false;
    let sum = 0;
    let doubleDigit = false;
    for (let i = digits.length - 1; i >= 0; i--) {
        let digit = Number(digits[i]);
        if (doubleDigit) {
            digit *= 2;
            if (digit > 9) digit -= 9;
        }
        sum += digit;
        doubleDigit = !doubleDigit;
    }
    return sum % 10 === 0;
}

function validateCardNumber(showMessage) {
    const digits = cardNumber.value.replace(/\D/g, '').slice(0, 19);
    cardNumber.value = digits.replace(/(\d{4})(?=\d)/g, '$1 ');
    const message = !digits
        ? 'Card number is required.'
        : !validCardNumber(digits)
            ? 'Enter a valid 13 to 19 digit card number.'
            : '';
    setFeedback(cardNumber, 'card-feedback', message, showMessage);
}

function validateSignature(showMessage) {
    const length = emailSignature.value.trim().length;
    const message = length < 3 || length > 100
        ? 'Email signature must be 3 to 100 characters.'
        : '';
    setFeedback(emailSignature, 'signature-feedback', message, showMessage);
}

email.addEventListener('input', () => validateEmail(true));
billingAddress.addEventListener('input', () => validateBillingAddress(true));
cardNumber.addEventListener('input', () => validateCardNumber(true));
emailSignature.addEventListener('input', () => validateSignature(true));

validateEmail(false);
validateBillingAddress(false);
validateCardNumber(false);
validateSignature(false);

form.addEventListener('submit', event => {
    validateEmail(true);
    validateBillingAddress(true);
    validateCardNumber(true);
    validateSignature(true);
    if (!form.checkValidity()) event.preventDefault();
});
