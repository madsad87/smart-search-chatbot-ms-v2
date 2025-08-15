jQuery(document).ready(function($) {
    
    // Character count for instructions textarea
    const $instructions = $('#persona-instructions');
    const $charCount = $('#char-count');
    const maxLength = 10000;
    
    function updateCharCount() {
        const currentLength = $instructions.val().length;
        const remaining = maxLength - currentLength;
        
        $charCount.text(remaining + ' characters remaining');
        
        if (remaining < 500) {
            $charCount.addClass('warning');
        } else {
            $charCount.removeClass('warning');
        }
    }
    
    // Initialize character count
    updateCharCount();
    
    // Update character count on input
    $instructions.on('input', updateCharCount);
    
    // Preview functionality
    const $previewPrompt = $('#preview-prompt');
    const $testBtn = $('#test-persona-btn');
    const $previewResult = $('#preview-result');
    const $previewText = $('#preview-text');
    const $previewStats = $('#preview-stats');
    const $previewLoading = $('#preview-loading');
    const $previewError = $('#preview-error');
    
    // Test persona button click handler
    $testBtn.on('click', function() {
        const prompt = $previewPrompt.val().trim();
        
        if (!prompt) {
            alert('Please enter a question to test.');
            $previewPrompt.focus();
            return;
        }
        
        // Disable button and show loading
        $testBtn.prop('disabled', true);
        $previewResult.hide();
        $previewError.hide();
        $previewLoading.show();
        
        // Get current form values for preview
        const formData = {
            action: 'ssgc_persona_preview',
            nonce: ssgcPersona.preview_nonce,
            prompt: prompt,
            // Include current form values so preview reflects unsaved changes
            instructions: $instructions.val(),
            format: $('select[name="format"]').val(),
            length: $('input[name="length"]:checked').val(),
            citations: $('input[name="citations"]').is(':checked') ? 1 : 0,
            refusal_policy: $('input[name="refusal_policy"]').is(':checked') ? 1 : 0
        };
        
        // Make AJAX request
        $.post(ssgcPersona.ajax_url, formData)
            .done(function(response) {
                if (response.success) {
                    // Show successful response
                    $previewText.text(response.data.text);
                    $previewStats.html(
                        '<span style="background: #e8f5e8; padding: 2px 6px; border-radius: 3px; margin-right: 8px;">Tokens: ~' + response.data.token_estimate + '</span>' +
                        '<span style="background: #e8f0ff; padding: 2px 6px; border-radius: 3px;">Latency: ' + response.data.latency_ms + 'ms</span>'
                    );
                    $previewResult.show();
                } else {
                    // Show error
                    $previewError.text('Error: ' + (response.data || 'Unknown error occurred')).show();
                }
            })
            .fail(function(xhr, status, error) {
                // Handle request failure
                let errorMessage = 'Request failed. ';
                
                if (xhr.status === 0) {
                    errorMessage += 'Please check your internet connection.';
                } else if (xhr.status >= 500) {
                    errorMessage += 'Server error. Please try again later.';
                } else if (xhr.status === 403) {
                    errorMessage += 'Permission denied.';
                } else {
                    errorMessage += 'Please try again.';
                }
                
                $previewError.text(errorMessage).show();
            })
            .always(function() {
                // Re-enable button and hide loading
                $testBtn.prop('disabled', false);
                $previewLoading.hide();
            });
    });
    
    // Allow Enter key to trigger test
    $previewPrompt.on('keydown', function(e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            $testBtn.click();
        }
    });
    
    // Auto-focus preview input when page loads
    if ($previewPrompt.length) {
        // Small delay to ensure page is fully loaded
        setTimeout(function() {
            $previewPrompt.focus();
        }, 100);
    }
    
    // Form validation before submit
    $('#ssgc-persona-form').on('submit', function(e) {
        const instructions = $instructions.val().trim();
        
        if (!instructions) {
            alert('Please enter persona instructions before saving.');
            $instructions.focus();
            e.preventDefault();
            return false;
        }
        
        if (instructions.length > maxLength) {
            alert('Persona instructions are too long. Maximum ' + maxLength + ' characters allowed.');
            $instructions.focus();
            e.preventDefault();
            return false;
        }
        
        // Show loading state on save button
        const $submitBtn = $(this).find('input[type="submit"][name="submit"]');
        $submitBtn.val('Saving...').prop('disabled', true);
        
        return true;
    });
    
    // Real-time preview of style changes (optional enhancement)
    $('select[name="format"], input[name="length"], input[name="citations"], input[name="refusal_policy"]').on('change', function() {
        // Clear previous preview when settings change
        $previewResult.hide();
        $previewError.hide();
        
        // Optional: Show a subtle indication that settings have changed
        if ($previewText.text()) {
            $previewText.css('opacity', '0.6');
            $previewStats.append(' <em style="color: #d63638;">(Settings changed - test again)</em>');
        }
    });
    
    // Helper function to show temporary messages
    function showTempMessage(message, type = 'info') {
        const $message = $('<div class="notice notice-' + type + ' is-dismissible" style="margin: 10px 0;"><p>' + message + '</p></div>');
        $('.wrap h1').after($message);
        
        // Auto-dismiss after 3 seconds
        setTimeout(function() {
            $message.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }
    
    // Add some helpful tooltips/hints
    $instructions.attr('title', 'Define how your chatbot should behave, its personality, and response style. This will be prepended to every conversation.');
    $previewPrompt.attr('title', 'Enter a sample question to see how your persona affects the response style.');
    
});
