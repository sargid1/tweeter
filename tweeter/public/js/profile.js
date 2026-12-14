$(function () {
    const modal = document.getElementById('edit-profile-modal');
    const openButton = document.querySelector('[data-profile-open][href="#edit-profile"]');
    const changePasswordModal = document.getElementById('change-password-modal');
    const changePasswordButton = document.querySelector('[data-profile-open][href="#change-password"]');
    const passwordMismatchToast = document.getElementById('password-mismatch-toast');
    let passwordMismatchToastTimeout;

    const form = document.getElementById('edit-profile-form');
    const pictureInput = document.getElementById('profile-picture');
    const removeInput = document.getElementById('remove-profile-picture');
    const picturePreview = document.getElementById('profile-picture-preview');
    const placeholder = modal.querySelector('[data-profile-placeholder]');
    const removeButton = modal.querySelector('[data-profile-remove]');
    const initialPicture = picturePreview.getAttribute('src');
    let previewUrl = null;
        
    // Create a new post or Edit an existing one
    $('#edit-profile-form').on('submit', function (event) {
        event.preventDefault();
        let formData = new FormData(this);

        // 2. Append extra key-value pairs using .append() instead of '+='
        
        $.ajax({
            url: '/services/updateUser',
            type: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',                // Expects JSON back from the server
            processData: false, // <-- ADD THIS: Prevents jQuery from processing FormData into a string
            contentType: false,
            data: formData,
            
            success: function(response) {
                if (response.code === 200) {
                    hideModal();
                    location.reload();
                } else {
                    console.error('Unexpected response code:', response.code + response.message);
                }
            },
            error: function(response) {
                console.error('Error:', response.responseText);
            }
        });
        // }
        // resetPostForm();
    });
        
    // Create a new post or Edit an existing one
    $('#change-password-form').on('submit', function (event) {
        const currentPassword = $('#current-password').val();
        const newPassword = $('#new-password').val();
        const confirmPassword = $('#confirm-password').val();
        var errorMessage;
        var is_error = false;
        event.preventDefault();
        formData = $(this).serialize();

        // 1. Check matching passwords on the frontend
        if (newPassword !== confirmPassword) {
            is_error = true;
            errorMessage = 'New password and confirmation do not match.';
        }

        // 2. Check minimum length
        if (newPassword.length < 8) {
            is_error = true;
            errorMessage = 'Password must be at least 8 characters.';
        }

        if (is_error) {
            showToast(errorMessage);
            return;
        }
        
        $.ajax({
            url: '/services/changePasswordUser',
            type: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            data: formData,
            
            success: function(response) {
                if (response.code === 200) {
                    console.log(response);
                    return;
                    hideModal();
                    location.reload();
                } else {
                    console.error('Unexpected response code:', response.code + response.message);
                }
            },
            error: function(response) {
                var responseText = JSON.parse(response.responseText);
                showToast(responseText.message);
                console.log('Error:', response.responseText);
            }
        });
        // }
        // resetPostForm();
    });



    if (changePasswordModal && changePasswordButton) {
        function showChangePasswordModal() {
            changePasswordModal.classList.remove('hidden');
            changePasswordModal.classList.add('flex');
            changePasswordModal.setAttribute('aria-hidden', 'false');
            changePasswordModal.querySelector('#current-password').focus();
        }

        function hideChangePasswordModal() {
            changePasswordModal.classList.add('hidden');
            changePasswordModal.classList.remove('flex');
            changePasswordModal.setAttribute('aria-hidden', 'true');
            changePasswordModal.querySelectorAll('input').forEach((input) => {
                input.value = '';
            });
            changePasswordModal.querySelectorAll('[data-password-toggle]').forEach((toggleButton) => {
                toggleButton.parentElement.querySelector('input').type = 'password';
                toggleButton.textContent = 'Show';
                toggleButton.setAttribute('aria-label', `Show ${toggleButton.dataset.passwordName}`);
                toggleButton.setAttribute('aria-pressed', 'false');
            });
            changePasswordButton.focus();
        }

        changePasswordButton.addEventListener('click', (event) => {
            event.preventDefault();
            showChangePasswordModal();
        });

        changePasswordModal.addEventListener('click', (event) => {
            const toggleButton = event.target.closest('[data-password-toggle]');
            if (toggleButton) {
                const passwordInput = toggleButton.parentElement.querySelector('input');
                const isVisible = passwordInput.type === 'password';

                passwordInput.type = isVisible ? 'text' : 'password';
                toggleButton.textContent = isVisible ? 'Hide' : 'Show';
                toggleButton.setAttribute('aria-label', `${isVisible ? 'Hide' : 'Show'} ${toggleButton.dataset.passwordName}`);
                toggleButton.setAttribute('aria-pressed', String(isVisible));
                return;
            }

            if (event.target === changePasswordModal || event.target.closest('[data-password-close]')) {
                hideChangePasswordModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !changePasswordModal.classList.contains('hidden')) {
                hideChangePasswordModal();
            }
        });
    }

    if (!modal || !openButton) {
        return;
    }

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

    function showModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.getElementById('profile-firstname').focus();
    }

    function hideModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        openButton.focus();
    }

    function resetPicturePreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        pictureInput.value = '';
        removeInput.value = '0';
        picturePreview.classList.toggle('hidden', !initialPicture);
        if (initialPicture) {
            picturePreview.src = initialPicture;
        } else {
            picturePreview.removeAttribute('src');
        }
        placeholder.classList.toggle('hidden', Boolean(initialPicture));
        placeholder.classList.toggle('flex', !initialPicture);
        removeButton.classList.toggle('hidden', !initialPicture);
    }

    openButton.addEventListener('click', (event) => {
        event.preventDefault();
        form.reset();
        resetPicturePreview();
        showModal();
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal || event.target.closest('[data-profile-close]')) {
            hideModal();
        }

        if (event.target.closest('[data-profile-remove]')) {
            pictureInput.value = '';
            removeInput.value = '1';
            picturePreview.removeAttribute('src');
            picturePreview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            placeholder.classList.add('flex');
            removeButton.classList.add('hidden');
        }
    });

    pictureInput.addEventListener('change', () => {
        const file = pictureInput.files[0];
        if (!file) {
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        picturePreview.src = previewUrl;
        picturePreview.classList.remove('hidden');
        placeholder.classList.add('hidden');
        removeInput.value = '0';
        removeButton.classList.remove('hidden');
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            hideModal();
        }
    });
});
