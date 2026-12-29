$(document).ready(function () {
    // Clear error highlight as user interacts
    $('input, select, textarea').on('input change', function () {
        $(this).removeClass('input-error');
        if (this.name === 'mode') {
            $('#modeError').text('');
        } else if (this.id) {
            $('#' + this.id + 'Error').text('');
        }
    });

    // Clear all errors on form reset
    $('#resetBtn').on('click', function () {
        $('.error-msg').text('');
        $('.input-error').removeClass('input-error');
    });

    // Form validation before submission
    $('#registrationForm').on('submit', function (e) {
        let isValid = true;

        const fullName     = $('#fullName').val().trim();
        const email        = $('#email').val().trim();
        const phone        = $('#phone').val().trim();
        const dob          = $('#dob').val().trim();
        const gender       = $('#gender').val();
        const guardianName = $('#guardianName').val().trim();
        const usn          = $('#usn').val().trim();
        const program      = $('#program').val();
        const semester     = $('#semester').val();
        const cgpa         = $('#cgpa').val().trim();
        const mode         = $('input[name="mode"]:checked').val();
        const city         = $('#city').val().trim();
        const state        = $('#state').val().trim();
        const address      = $('#address').val().trim();
        const declaration  = $('#declaration').is(':checked');

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phonePattern = /^[0-9]{10}$/;

        function setError(id, msg) {
            $('#' + id).addClass('input-error');
            $('#' + id + 'Error').text(msg);
            isValid = false;
        }

        if (fullName.length < 3) setError('fullName', 'Enter at least 3 characters.');
        if (!emailPattern.test(email)) setError('email', 'Enter a valid email address.');
        if (!phonePattern.test(phone)) setError('phone', 'Enter a valid 10-digit phone number.');
        if (!dob) setError('dob', 'Select your date of birth.');
        if (!gender) setError('gender', 'Select a gender.');
        if (guardianName.length < 3) setError('guardianName', 'Enter parent/guardian name.');
        if (usn.length < 4) setError('usn', 'Enter a valid USN / Roll Number.');
        if (!program) setError('program', 'Select a program.');
        if (!semester) setError('semester', 'Select your current semester.');
        if (!cgpa) setError('cgpa', 'Enter your CGPA or percentage.');
        if (!mode) {
            $('#modeError').text('Select a preferred mode.');
            isValid = false;
        }
        if (!city) setError('city', 'Enter your city.');
        if (!state) setError('state', 'Enter your state.');
        if (address.length < 10) setError('address', 'Enter your complete address with PIN.');
        if (!declaration) {
            $('#declarationError').text('You must agree to the declaration before submitting.');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            const firstError = $('.input-error, .error-msg:not(:empty)').first();
            if (firstError.length) {
                $('html, body').animate({ scrollTop: firstError.offset().top - 100 }, 300);
            }
        }
    });
});
