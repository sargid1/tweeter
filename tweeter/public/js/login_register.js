    $(function () {
        const passwordMismatchToast = document.getElementById('password-mismatch-toast');
        let passwordMismatchToastTimeout;

        $(document).on('click', '.social-popup-btn', function (e) {
            e.preventDefault();

            const url = $(this).attr('href');
            const width = 500;
            const height = 600;
            const left = (window.screen.width / 2) - (width / 2);
            const top = (window.screen.height / 2) - (height / 2);

            window.open(
                url,
                'SocialLoginPopup',
                `width=${width},height=${height},top=${top},left=${left},scrollbars=yes,resizable=yes`
            );
        });


        function showSuccessPrompt(message) {
            $('#success-toast-message').text(message);
            $('#success-toast').removeClass('hidden');

            // Auto-hide after 3 seconds
            setTimeout(function () {
                $('#success-toast').addClass('hidden');
            }, 3000);
        }

        // Manual close button
        $('#close-toast').on('click', function () {
            $('#success-toast').addClass('hidden');
        });


        $('#register-form').on('submit', function (event) {
            event.preventDefault();
            formData = $(this).serialize();
            $.ajax({
                url: '/services/register',
                type: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',                // Expects JSON back from the server
                data: formData,  
                success: function(response) {
                    if (response.code === 200) {
                        showSuccessPrompt(response.message);
                        // Optionally, you can redirect the user after a short delay
                        setTimeout(function () {
                            window.location.href = '/dashboard'; // Redirect to dashboard or any other page
                        }, 1000); // 1 second delay
                    } else {
                        console.error('Unexpected response code:', response.code + response.message);
                    }
                },
                error: function(response) {
                    console.error('Error:', response.responseText);
                    var responseText = JSON.parse(response.responseText);
                    showToast(responseText.message);
                }
            });
        });

        $('#login-form').on('submit', function (event) {
            event.preventDefault();
            formData = $(this).serialize();
            $.ajax({
                url: '/services/login',
                type: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',                // Expects JSON back from the server
                data: formData,  
                success: function(response) {
                    if (response.code === 200) {
                        setTimeout(function () {
                            console.log(response);
                            window.location.href = '/dashboard'; // Redirect to dashboard or any other page
                        }, 1000); // 1 second delay
                    } else {
                        console.error('Unexpected response code:', response.code + response.message);
                    }
                },
                error: function(response) {
                    console.error('Error:', response.responseText);
                    var responseText = JSON.parse(response.responseText);
                    showToast(responseText.message);
                }
            });
        });

        
    function showToast(errorMessage) {
        passwordMismatchToast.classList.remove('hidden');
        passwordMismatchToast.setAttribute('aria-hidden', 'false');
        $('#password-mismatch-toast').text(errorMessage);
        clearTimeout(passwordMismatchToastTimeout);
        passwordMismatchToastTimeout = setTimeout(() => {
            passwordMismatchToast.classList.add('hidden');
            passwordMismatchToast.setAttribute('aria-hidden', 'true');
        }, 4000);
    }
    });
    