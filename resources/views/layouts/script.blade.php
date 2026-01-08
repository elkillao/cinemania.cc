@push('js')
    <script>
        "use strict";
        $(document).on('click', '.generate-content', function(e) {
            e.preventDefault();

            let url = $(this).data('url');
            let targetId = $(this).data('id');
            let targetType = $(this).data('type');

            // Get the current title from the input field dynamically
            if (targetType == 'live_tv_description' || targetType == 'live_tv_meta_description') {
                var titleInput = $(this).closest('.crud-form').find('input[name="tv_name"]');
            } else {
                var titleInput = $(this).closest('.crud-form').find('input[name="title"]');
            }
            let targetTitle = titleInput.val(); // Get the current value

            // Store original button text
            const button = $(this);
            const originalText = button.find('span').html();
            if (!targetTitle) {
                toastr.error('{{ __('title_is_required') }}')
            } else {
                // Show loading text
                button.find('span').text('Loading...');
            }

            $.ajax({
                url: url,
                type: "GET",
                data: {
                    type: targetType,
                    title: targetTitle
                },
                success: function(response) {
                    //console.log(response);

                    let $target = $("#" + targetId);
                    if ($target.length === 0) return;

                    if (!targetTitle) {
                        $target.attr("placeholder", "{{ __('title_not_provided') }}");
                    } else {
                        // console.log(response.content);
                        if (response.content !== undefined) {
                            $target.val(response.content);
                        } else {
                            $target.val("{{ __('failed_to_load_content') }}");
                        }
                    }
                },
                error: function(xhr) {
                    let $target = $("#" + targetId);
                    if ($target.length === 0) return;

                    // Handle server errors
                    let msg = xhr.responseJSON.content;
                    if (xhr.responseJSON && xhr.responseJSON.content) {
                        msg = xhr.responseJSON.content;
                    }
                    $target.val(msg);
                },
                complete: function() {
                    // Restore original button text
                    button.find('span').html(originalText);
                }
            });
        });

        // modal open with ajax and custom view
        function ajaxModal(size, url, title = null) {
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    size: size
                },
                success: function(result) {
                    // Handle the response (result)
                    $("#ajaxModal").modal("show");
                    // modal size
                    $("#modalSize").addClass(size);
                    $("#modalTitle").text(title);
                    // show the view
                    $("#modalContent").html(result);

                    // Re-initialize Recaptcha if it exists in the modal
                    if ($('#login_recaptcha').length > 0 && typeof grecaptcha !== 'undefined') {
                        try {
                            grecaptcha.render('login_recaptcha', {
                                'sitekey': '{{ get_config('recaptcha_site_key') }}',
                                'size': 'md'
                            });
                        } catch (error) {
                            console.error('Recaptcha rendering failed:', error);
                        }
                    }
                }
            });
        }


        function ajaxLogin() {
            // Clear previous errors
            $("#login-email, #login-password").removeClass('border border-danger');
            $("#error-email, #error-password").html('');

            // Get the values of the email and password fields
            var email = $("#login-email").val();
            var password = $("#login-password").val();

            // Basic client-side check for empty fields
            if (!email || !password) {
                if (!email) {
                    $("#login-email").addClass('border border-danger');
                    $("#error-email").html('<span class="text-danger fs-14px">{{ __('email_is_required') }}</span>');
                }
                if (!password) {
                    $("#login-password").addClass('border border-danger');
                    $("#error-password").html('<span class="text-danger fs-14px">{{ __('password_is_required') }}</span>');
                }
                return;
            }

            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var formData = $("#loginForm").serialize();

            $.ajax({
                url: $("#loginForm").attr('action'),
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: formData,
                success: function(response) {
                    // If login is successful
                    if (response.success) {
                        window.location.href = response.redirect_url;
                        return;
                    }

                    // If controller returns validation errors
                    if (response.errors) {
                        // Loop through each error and display it
                        $.each(response.errors, function(field, messages) {
                            var inputField = $("#login-" + field);
                            var errorDiv = $("#error-" + field);

                            inputField.addClass('border border-danger');
                            errorDiv.html('<span class="text-danger fs-14px">' + messages[0] +
                                '</span>');
                        });
                    }

                    // Optional: handle other custom response messages
                    if (response.message) {
                        if (response.type === 'email') {
                            $("#login-email").addClass('border border-danger');
                            $("#error-email").html('<span class="text-danger fs-14px">' + response.message + '</span>');
                        } else if (response.type === 'password') {
                            $("#login-password").addClass('border border-danger');
                            $("#error-password").html('<span class="text-danger fs-14px">' + response.message + '</span>');
                        } else {
                            toastr.error(response.message);
                        }
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            $("#login-" + field).addClass('border border-danger');
                            $("#error-" + field).html('<span class="text-danger fs-14px">' + messages[
                                0] + '</span>');
                        });
                    }
                }
            });
        }


        function ajaxSignUp() {}
    </script>
@endpush
@if (get_config('one_signal_status'))
<script src="{{static_asset('admin/js/OneSignalSDKWorker.js')}}" defer></script>
<script>
    var isCallback = {!! json_encode(request()->is(['auth.facebook.callback*','auth.google.callback*'])) !!};
    var appId = "{{ get_config('one_signal_id') }}";

    window.OneSignalDeferred = window.OneSignalDeferred || [];

    if (isCallback) {
        // Delay initialization only for callback URLs
        setTimeout(function() {
            OneSignalDeferred.push(async function(OneSignal) {
                await OneSignal.init({ appId: appId });
            });
        }, 5000); // adjust delay as needed
    } else {
      OneSignalDeferred.push(async function(OneSignal) {
        await OneSignal.init({ appId: appId });
      });
    }
</script>
@endif
