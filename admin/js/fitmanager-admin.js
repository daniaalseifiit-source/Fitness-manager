(function( $ ) {
    'use strict';

    $( document ).ready(function() {
        // Show pricing modal on approve
        $('.approve-request').on('click', function() {
            var requestId = $(this).data('id');
            $('#request-id-input').val(requestId);
            $('#pricing-modal').removeClass('hidden');
        });

        // Close pricing modal
        $('#close-modal').on('click', function() {
            $('#pricing-modal').addClass('hidden');
        });

        // Handle pricing form submission
        $('#pricing-form').on('submit', function(e) {
            e.preventDefault();

            var formData = $(this).serialize();
            formData += '&action=submit_pricing';

            var requestId = $('#request-id-input').val();
            var $row = $('.approve-request[data-id="' + requestId + '"]').closest('tr');

            $.ajax({
                type: 'POST',
                url: ajaxurl,
                data: formData,
                success: function(response) {
                    if (response.success) {
                        $('#pricing-modal').addClass('hidden');
                        $row.fadeOut(300, function() { $(this).remove(); });
                    }
                }
            });
        });

        $('.reject-request').on('click', function() {
            var requestId = $(this).data('id');
            var $row = $(this).closest('tr');

            $.ajax({
                type: 'POST',
                url: ajaxurl,
                data: {
                    action: 'reject_request',
                    request_id: requestId
                },
                success: function(response) {
                    if (response.success) {
                        $row.fadeOut(300, function() { $(this).remove(); });
                    }
                }
            });
        });
    });

})( jQuery );
