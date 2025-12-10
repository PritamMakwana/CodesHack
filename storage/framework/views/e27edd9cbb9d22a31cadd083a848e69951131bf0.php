<div class="d-none" id="currentPath">forgot_password_page</div>

<section class="section px-4 pt-120 pb-120">
  <div class="row justify-content-center">
    <div class="col">
      <div class="login-area">
        <form class="action-form mt-50 forgotForm" id="forgotForm" method="POST">
          <?php echo csrf_field(); ?>

          <span style="color: #FFFFFF; margin-bottom: 10px; font-size: 19px;">Forgot Password</span><br/>
          <p style="color: #a0a0a0; font-size: 15px;">Enter your registered mobile number to begin verification.</p>

          <!-- Step 1: Mobile Number -->
          <div class="step" id="step1">
            <div class="form-group boxed mt-3">
              <div class="input-wrapper">
                <input type="text" name="phone" placeholder="Registered Mobile Number" class="form-control text-warning" required>
              </div>
            </div>
            <button type="button" class="btn login-btn w-100 mt-3 py-1 step1Btn">Next</button>
          </div>

          <!-- Step 2: Google Authenticator -->
          <div class="step d-none" id="step2">
            <p style="color: #a0a0a0; font-size: 15px;">Enter the 6-digit code from your Google Authenticator app.</p>
            <div class="form-group boxed mt-3">
              <div class="input-wrapper">
                <input type="text" name="google_code" maxlength="6" placeholder="Enter Google Auth Code" class="form-control text-warning" required>
              </div>
            </div>
            <button type="button" class="btn login-btn w-100 mt-3 py-1 step2Btn">Verify Code</button>
          </div>

          <!-- Step 3: Create New Password -->
          <div class="step d-none" id="step3">
            <p style="color: #a0a0a0; font-size: 15px;">Enter your new password below.</p>

            <div class="form-group boxed mt-3">
              <div class="input-wrapper">
                <input type="password" name="password" placeholder="New Password" class="form-control text-warning" required>
              </div>
            </div>
            <div class="form-group boxed mt-3">
              <div class="input-wrapper">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" class="form-control text-warning" required>
              </div>
            </div>
            <button type="button" class="btn login-btn w-100 mt-3 py-1 step3Btn">Reset Password</button>
          </div>

          <p class="mt-3 text-center">
            <span style="color: #838383;">Remember your password?
              <font color="#f0b90b" onclick="window.location.href='../login'">Back to Login</font>
            </span>
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- jquery -->
<script src="<?php echo e(asset('asset/theme3/frontend/js/jquery.min.js')); ?>"></script>
<?php echo $__env->make('theme3.includes.auth.nav_script', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">


<script>
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

$(function() {
    // Step 1: Verify phone number
    $(document).on('click', '.step1Btn', function() {
        let phone = $('input[name="phone"]').val().trim();
        if (!phone) return notifyMsg('Please enter your mobile number', 'error');
        $('.step1Btn').html(BtnSPIN);

        $.ajax({
            url: "<?php echo e(route('user.verify.phone')); ?>",
            type: 'POST',
            data: { phone: phone, _token: '<?php echo e(csrf_token()); ?>' },
            success: function(res) {
                $('.step1Btn').html('Next');
                if (res.cls === 'success') {
                    notifyMsg(res.msg, 'success');
                    $('#step1').addClass('d-none');
                    $('#step2').removeClass('d-none');
                } else {
                    notifyMsg(res.msg, 'error');
                }
            },
            error: function() {
                $('.step1Btn').html('Next');
                notifyMsg('Something went wrong.', 'error');
            }
        });
    });

    // Step 2: Verify Google Auth code
    $(document).on('click', '.step2Btn', function() {
        let code = $('input[name="google_code"]').val().trim();
        let phone = $('input[name="phone"]').val().trim();
        if (code.length !== 6) return notifyMsg('Enter a valid 6-digit code', 'error');
        $('.step2Btn').html(BtnSPIN);

        $.ajax({
            url: "<?php echo e(route('user.verify.google')); ?>",
            type: 'POST',
            data: { phone: phone, code: code, _token: '<?php echo e(csrf_token()); ?>' },
            success: function(res) {
                $('.step2Btn').html('Verify Code');
                if (res.cls === 'success') {
                    notifyMsg(res.msg, 'success');
                    $('#step2').addClass('d-none');
                    $('#step3').removeClass('d-none');
                } else {
                    notifyMsg(res.msg, 'error');
                }
            },
            error: function() {
                $('.step2Btn').html('Verify Code');
                notifyMsg('Invalid or expired code.', 'error');
            }
        });
    });

    // Step 3: Reset Password
    $(document).on('click', '.step3Btn', function() {
        let phone = $('input[name="phone"]').val().trim();
        let password = $('input[name="password"]').val();
        let confirm = $('input[name="password_confirmation"]').val();

        if (!password || password !== confirm)
            return notifyMsg('Passwords do not match', 'error');

        $('.step3Btn').html(BtnSPIN);

        $.ajax({
            url: "<?php echo e(route('user.reset.password')); ?>",
            type: 'POST',
            data: { phone: phone, password: password, _token: '<?php echo e(csrf_token()); ?>' },
            success: function(res) {
                $('.step3Btn').html('Reset Password');
                if (res.cls === 'success') {
                    notifyMsg(res.msg, 'success');
                    setTimeout(() => window.location.href = "<?php echo e(route('user.login')); ?>", 1500);
                } else {
                    notifyMsg(res.msg, 'error');
                }
            },
            error: function() {
                $('.step3Btn').html('Reset Password');
                notifyMsg('Something went wrong.', 'error');
            }
        });
    });
});
</script>
<?php /**PATH /home/diginspire/laravelproject.diginspire.in/core/resources/views/theme3/user/auth/ajax/forgot_password.blade.php ENDPATH**/ ?>