document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('expenseForm');
    
    if (!form) return;

    const amountInput = document.getElementById('amount');
    const dateInput = document.getElementById('date');
    const paymentMethodSelect = document.getElementById('paymentMethod');
    const categorySelect = document.getElementById('category');
    const commentTextarea = document.getElementById('comment');

    function showError(input, message) {
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        
        let feedback = input.parentElement.querySelector('.invalid-feedback');
        if (feedback && !feedback.classList.contains('d-block')) {
            feedback.textContent = message;
            feedback.classList.add('d-block');
        }
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        
        let feedback = input.parentElement.querySelector('.invalid-feedback');
        if (feedback && feedback.classList.contains('d-block')) {
            feedback.classList.remove('d-block');
        }
    }

    function validateAmount() {
        const value = amountInput.value.trim();
        
        if (value === '') {
            showError(amountInput, 'Amount is required.');
            return false;
        }
        
        const numValue = parseFloat(value);
        
        if (isNaN(numValue) || numValue <= 0) {
            showError(amountInput, 'Amount must be a number bigger than 0');
            return false;
        }
        
        if (numValue > 999999.99) {
            showError(amountInput, 'Amount is too large.');
            return false;
        }
        
        clearError(amountInput);
        return true;
    }

    function validateDate() {
        const value = dateInput.value.trim();
        
        if (value === '') {
            showError(dateInput, 'Date is required.');
            return false;
        }
        
        const selectedDate = new Date(value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (isNaN(selectedDate.getTime())) {
            showError(dateInput, 'Invalid date format.');
            return false;
        }
        
        if (selectedDate > today) {
            showError(dateInput, 'Date cannot be in the future.');
            return false;
        }
        
        clearError(dateInput);
        return true;
    }

    function validatePaymentMethod() {
        const value = paymentMethodSelect.value.trim();
        
        if (value === '' || value === null) {
            showError(paymentMethodSelect, 'Payment method is required.');
            return false;
        }
        
        clearError(paymentMethodSelect);
        return true;
    }

    function validateCategory() {
        const value = categorySelect.value.trim();
        
        if (value === '' || value === null) {
            showError(categorySelect, 'Category is required.');
            return false;
        }
        
        clearError(categorySelect);
        return true;
    }

    function validateComment() {
        const value = commentTextarea.value.trim();
        
        if (value.length > 100) {
            showError(commentTextarea, 'Comment is too long (max 100 characters).');
            return false;
        }
        
        if (value.length > 0) {
            clearError(commentTextarea);
        } else {
            commentTextarea.classList.remove('is-invalid', 'is-valid');
        }
        return true;
    }

    amountInput.addEventListener('blur', validateAmount);
    amountInput.addEventListener('input', function() {
        if (this.classList.contains('is-invalid')) {
            validateAmount();
        }
    });

    dateInput.addEventListener('blur', validateDate);
    dateInput.addEventListener('change', validateDate);

    paymentMethodSelect.addEventListener('blur', validatePaymentMethod);
    paymentMethodSelect.addEventListener('change', validatePaymentMethod);

    categorySelect.addEventListener('blur', validateCategory);
    categorySelect.addEventListener('change', validateCategory);

    commentTextarea.addEventListener('blur', validateComment);
    commentTextarea.addEventListener('input', function() {
        if (this.classList.contains('is-invalid')) {
            validateComment();
        }
    });

    form.addEventListener('submit', function(event) {
        event.preventDefault();
        event.stopPropagation();

        form.classList.remove('was-validated');

        const isAmountValid = validateAmount();
        const isDateValid = validateDate();
        const isPaymentMethodValid = validatePaymentMethod();
        const isCategoryValid = validateCategory();
        const isCommentValid = validateComment();

        if (isAmountValid && isDateValid && isPaymentMethodValid && isCategoryValid && isCommentValid) {
            form.submit();
        } else {
            const firstInvalid = form.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
        }
    });
});