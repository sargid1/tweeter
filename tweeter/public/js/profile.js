    $(function () {
        const modal = document.getElementById('edit-profile-modal');
        const openButton = document.querySelector('[data-profile-open]');

        if (!modal || !openButton) {
            return;
        }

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
