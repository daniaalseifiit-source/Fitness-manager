(function( $ ) {
    'use strict';

    $( document ).ready(function() {
        $( '#fitmanager-request-form' ).on( 'submit', function( e ) {
            e.preventDefault();

            var formData = $( this ).serialize();
            formData += '&action=submit_request_form';

            $.ajax({
                type: 'POST',
                url: fitmanager_ajax.ajax_url,
                data: formData,
                success: function( response ) {
                    if ( response.success ) {
                        $( '#fitmanager-request-form' ).hide();
                        $( '#request-success-message' ).show();
                    } else {
                        alert( response.data );
                    }
                }
            });
        });

        // Complementary Info Form Submission
        $( '#fitmanager-complementary-form' ).on( 'submit', function( e ) {
            e.preventDefault();

            var formData = new FormData(this);
            formData.append('action', 'submit_complementary_info');
            formData.append('nonce', $('#fitmanager-complementary-form #nonce').val());

            var $form = $(this);
            var $successMessage = $('#complementary-success-message');
            var $errorMessage = $('#complementary-error-message');

            $.ajax({
                type: 'POST',
                url: fitmanager_ajax.ajax_url,
                data: formData,
                processData: false,
                contentType: false,
                success: function( response ) {
                    if ( response.success ) {
                        $form.hide();
                        $successMessage.show();
                        $errorMessage.hide();
                    } else {
                        $errorMessage.html(response.data).show();
                    }
                },
                error: function() {
                    $errorMessage.html('خطایی در ارتباط با سرور رخ داد.').show();
                }
            });
        });

        // Display file size on select
        $('input[type="file"]').on('change', function() {
            var file = this.files[0];
            var size = (file.size / 1024 / 1024).toFixed(2); // in MB
            $(this).next('.file-size-display').text('حجم فایل: ' + size + ' MB');
        });
    });

})( jQuery );
