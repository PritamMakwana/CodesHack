@extends(template().'layout.master2')

@section('content2')
<div class="d-none" id="currentPath">verify_code</div>

<section class="section px-4 pt-120 pb-120">
    <div class="row justify-content-center">
        <div class="col">
            <div class="login-area text-center">
                <h4 class="text-white mb-3">Security Verification</h4>
                <p class="text-muted mb-4">Enter the 6-digit code from your Google Authenticator app.</p>

                <form id="verifyCodeForm">
                    @csrf
                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <input type="text" name="code" id="code" placeholder="Enter 6-digit code" class="form-control text-warning" maxlength="6" autocomplete="one-time-code" inputmode="numeric">
                        </div>
                    </div>

                    <button type="submit" class="btn login-btn w-100 mt-3 py-1 verifyCodeBtn">Verify</button>
                    <p class="mt-3 text-muted">If you can't access your authenticator, use account recovery.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- include jQuery if not already included -->
<script src="{{ asset('asset/theme3/frontend/js/jquery.min.js') }}"></script>

<script>
    $(document).on('submit', '#verifyCodeForm', function(e) {
        e.preventDefault();
        $('.verifyCodeBtn').html('Verifying...');

        $.ajax({
            url: "{{ route('verify.code.post') }}",
            method: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res) {
                $('.verifyCodeBtn').html('Verify');
                if (res.success) {
                    notifyMsg(res.message, 'success');
                    // redirect to dashboard after short delay
                    setTimeout(function() {
                        window.location.href = "{{ route('user.dashboard') }}";
                    }, 500);
                } else {
                    notifyMsg(res.message, 'error');
                }
            },
            error: function(xhr) {
                $('.verifyCodeBtn').html('Verify');
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    let msg = '';
                    $.each(errors, function(k, v) { msg += v + '<br>'; });
                    notifyMsg(msg, 'error');
                } else {
                    notifyMsg('Something went wrong. Try again.', 'error');
                }
            }
        });
    });

    // optional: allow only numbers in the input
    $(document).on('input', '#code', function() {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0,6);
    });
</script>
@endsection
