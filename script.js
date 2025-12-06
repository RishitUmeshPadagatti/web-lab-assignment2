$(document).ready(function () {
    // File input custom label update
    $('#photo').on('change', function () {
        var fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $('.file-text').text(fileName);
            $('.file-custom-label').css('border-color', 'var(--primary-color)');
        } else {
            $('.file-text').text('Choose a file...');
            $('.file-custom-label').css('border-color', 'var(--border-color)');
        }
    });

    // Form Validation
    $('#registrationForm').on('submit', function (e) {
        let isValid = true;

        // Reset errors
        $('.error-message').text('');
        $('input, select, textarea').removeClass('error');

        // Helper function to show error
        function showError(fieldId, message) {
            $(`#error-${fieldId}`).text(message);
            $(`#${fieldId}`).addClass('error');
            isValid = false;
        }

        // 1. Full Name
        const fullName = $('#fullName').val().trim();
        if (fullName === '') {
            showError('fullName', 'Full Name is required');
        } else if (fullName.length < 3) {
            showError('fullName', 'Name must be at least 3 characters');
        }

        // 2. Email
        const email = $('#email').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === '') {
            showError('email', 'Email is required');
        } else if (!emailRegex.test(email)) {
            showError('email', 'Please enter a valid email address');
        }

        // 3. Phone
        const phone = $('#phone').val().trim();
        const phoneRegex = /^\d{10}$/; // Simple 10 digit validation
        if (phone === '') {
            showError('phone', 'Phone number is required');
        } else if (!phoneRegex.test(phone.replace(/[-()\s]/g, ''))) {
            showError('phone', 'Please enter a valid 10-digit phone number');
        }

        // 4. Date of Birth
        const dob = $('#dob').val();
        if (dob === '') {
            showError('dob', 'Date of Birth is required');
        }

        // 5. Gender
        if (!$('input[name="gender"]:checked').val()) {
            $('#error-gender').text('Please select a gender');
            isValid = false;
        }

        // 6. Course
        const course = $('#course').val();
        if (!course) {
            showError('course', 'Please select a course');
        }

        // 7. Address
        const address = $('#address').val().trim();
        if (address === '') {
            showError('address', 'Address is required');
        }

        if (!isValid) {
            e.preventDefault(); // Stop form submission

            // Shake animation for invalid fields
            $('.error').first().focus();
            $('.container').addClass('shake');
            setTimeout(() => {
                $('.container').removeClass('shake');
            }, 500);
        }
    });

    // Remove error on input
    $('input, select, textarea').on('input change', function () {
        $(this).removeClass('error');
        $(`#error-${$(this).attr('id')}`).text('');
        if ($(this).attr('name') === 'gender') {
            $('#error-gender').text('');
        }
    });
});

// Add shake animation to CSS via JS injection or assume it's in CSS?
// Let's add it to the style.css in the next step if missed, or just rely on visual cues.
// Actually, I'll add the keyframes to style.css now.
