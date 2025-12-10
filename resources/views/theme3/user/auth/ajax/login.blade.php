<div class="d-none" id="currentPath">login_page</div>

<section class="section px-4 pt-120 pb-120">
    <div class="row justify-content-center">
        <div class="col">
            <div class="login-area">

                <!-- LOGIN FORM -->
                <form class="action-form mt-50 loginForm" id="loginForm" action="{{ route('user.login') }}" method="post">
                    @csrf
                    <span style="color: #FFFFFF; margin-bottom: 10px; font-size: 19px;">Login your account</span><br/>

                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <input type="text" name="phone" placeholder="@lang('Mobile Number')" class="form-control text-warning" value="{{ old('username') }}">
                        </div>
                    </div>

                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <input type="password" name="password" placeholder="@lang('Password')" class="form-control text-warning" value="{{ old('password') }}">
                        </div>
                    </div>

                    <p>
                        <font color="#f0b90b" style="cursor:pointer" onclick="window.location.href='./forgot/password'">Forgot your password?</font>
                    </p>

                    <button type="submit" class="btn login-btn w-100 mt-3 py-1 loginSubmitBtn">Login</button>
                    <p>
                        <span style="color: #838383; margin-top: 10px;">Don't have an account? 
                            <font color="#f0b90b" id="registerPageBtn" style="cursor:pointer">Create New One</font>
                        </span>
                    </p>
                </form>

                <!-- 2FA FORM (Matching UI) -->
                <div id="twoFaSection" class="d-none mt-50">
                    <span style="color: #FFFFFF; margin-bottom: 10px; font-size: 19px;">Enter Google Authenticator Code</span><br/>

                    <form id="twoFaForm" class="action-form">
                        @csrf
                        <div class="form-group boxed">
                            <div class="input-wrapper">
                                <input type="text" name="code" maxlength="6" placeholder="6-digit code" class="form-control text-warning">
                            </div>
                        </div>

                        <button type="submit" class="btn login-btn w-100 mt-3 py-1 verifyBtn">Verify</button>
                        <p>
                            <span style="color: #838383; margin-top: 10px;">
                                <font color="#f0b90b" id="backToLoginBtn" style="cursor:pointer">Back to Login</font>
                            </span>
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- jquery -->
<script src="{{ asset('asset/theme3/frontend/js/jquery.min.js') }}"></script>
@include('theme3.includes.auth.nav_script')

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// LOGIN FORM SUBMIT
$(document).on('submit', '#loginForm', function (e) {
    e.preventDefault();
    $('.loginSubmitBtn').html(BtnSPIN);
    var formData = new FormData($('#loginForm')[0]);

    $.ajax({
        type: "POST",
        url: "{{ route('user.login') }}",
        data: formData,
        dataType: "json",
        contentType: false,
        processData: false,
        success: function (res) {
            $('.loginSubmitBtn').html('Login');
            notifyMsg(res.msg, res.cls);

            if (res.cls === 'success') {
                window.location.href = "{{ route('user.dashboard') }}";
            }

            if (res.cls === '2fa_required') {
                $('#loginForm').hide();
                $('#twoFaSection').removeClass('d-none');
            }
        },
        error: function (err) {
            $('.loginSubmitBtn').html('Login');
            let errors = err.responseJSON.errors;
            let result = '';
            $.each(errors, function (index, value) {
                result += value + '<br>';
            });
            notifyMsg(result, 'error');
        }
    });
});

// 2FA VERIFY
$(document).on('submit', '#twoFaForm', function (e) {
    e.preventDefault();
    $('.verifyBtn').html(BtnSPIN);

    $.ajax({
        type: "POST",
        url: "{{ route('user.verify2fa') }}",
        data: $('#twoFaForm').serialize(),
        dataType: "json",
        success: function (res) {
            $('.verifyBtn').html('Verify');
            notifyMsg(res.msg, res.cls);

            if (res.cls === 'success') {
                window.location.href = "{{ route('user.dashboard') }}";
            }
        },
        error: function () {
            $('.verifyBtn').html('Verify');
            notifyMsg('Something went wrong', 'error');
        }
    });
});

// BACK TO LOGIN BUTTON
$(document).on('click', '#backToLoginBtn', function () {
    $('#twoFaSection').addClass('d-none');
    $('#loginForm').show();
});
</script>
