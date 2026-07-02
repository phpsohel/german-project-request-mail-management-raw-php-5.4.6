$(document).ready(function() {
    // Configure Toastr
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-bottom-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "10000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    $('#submittingForm').on('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        var $submitBtn = $('.submit_button');
        var originalText = $submitBtn.find('.button_text').text();
        $submitBtn.prop('disabled', true);
        $submitBtn.find('.button_text').html('<div class="loader"></div>');
        
        // Submit via AJAX
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success(response.message);
                    // Optionally reset the form
                    // $('form')[0].reset();
                } else {
                    toastr.error(
                        response.message || 'Ein Fehler ist aufgetreten', 
                        'Error'
                    );
                }
            },
            error: function(xhr) {
                var errorMsg = 'Ein Fehler ist aufgetreten';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.statusText) {
                    errorMsg = xhr.statusText;
                }
                toastr.error(errorMsg, 'Error');
            },
            complete: function() {
                // Reset button state
                $submitBtn.prop('disabled', false);
                $submitBtn.find('.button_text').html(originalText);
            }
        });
    });
});