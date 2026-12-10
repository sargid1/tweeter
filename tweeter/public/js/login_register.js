
    $(function () {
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
                        console.log('Success:', response);
                        // $('#result').text('Loaded: ' + response.message);
                    },
                    error: function(response) {
                        console.error('Error:', response.responseText);
                    }
                });
            })
        
    });
    