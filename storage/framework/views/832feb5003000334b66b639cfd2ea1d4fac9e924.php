

<?php $__env->startSection('content2'); ?>
<style>
    [chrome-autofilled] {
        color: #ffffff !important;
    }
</style>
    <div class="container">
        <div class="row gy-4">
            <div class="col-12">
                <div class="site-card">
                    <form action="" method="post">
                        <?php echo csrf_field(); ?>
                        <div class="card-header">
                            <h5 class="mb-0">
                                <?php echo e(__('Current Balance: ')); ?> <span class="color-change"><?php echo e(number_format(auth()->user()->balance, 2) . ' ' . $general->site_currency); ?></span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for=""><?php echo e(__('Withdraw Method')); ?></label>
                                <select name="method" id="" class="select">
                                    <option value="" selected><?php echo e(__('Select Method')); ?></option>
                                    <?php $__currentLoopData = $withdraws; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $withdraw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($withdraw->id); ?>"
                                            data-url="<?php echo e(route('user.withdraw.fetch', $withdraw->id)); ?>">
                                            <?php echo e($withdraw->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3 d-none" id="google2fa-section">
    <label for=""><?php echo e(__('Google Authenticator Code')); ?> <span class="text-danger">*</span></label>
    <input type="text" name="google_code" class="form-control" placeholder="Enter 6-digit code">
    <button type="button" class="btn main-btn mt-3 w-100" id="verify2faBtn"><?php echo e(__('Verify Code')); ?></button>
    <p class="text-danger mt-2 d-none" id="verifyError"></p>
</div>

                            <div class="row appendData"></div>
                        </div>
                    </form>
                </div>
            </div>

            
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
<style>
    .input-group>:not(:first-child):not(.dropdown-menu):not(.valid-tooltip):not(.valid-feedback):not(.invalid-tooltip):not(.invalid-feedback) {
        padding: 8px;
        background: #f0b90b !important;
    }
    .form-control {
        height: 40px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
<script>
$(function() {
    'use strict';

    // On method select
    $('select[name=method]').on('change', function() {
        const methodId = $(this).val();
        if (!methodId) {
            $('.appendData').addClass('d-none').empty();
            $('#google2fa-section').addClass('d-none');
            return;
        }
        // show google auth section before loading withdraw details
        $('#google2fa-section').removeClass('d-none');
        $('.appendData').html('');
    });

    // On verify 2FA button click
    $(document).on('click', '#verify2faBtn', function() {
        const code = $('input[name=google_code]').val();
        const methodId = $('select[name=method]').val();
        const url = $('select[name=method] option:selected').data('url');

        if (!code) {
            $('#verifyError').removeClass('d-none').text('Please enter your 2FA code.');
            return;
        }

        $('#verifyError').addClass('d-none').text('');

        $.ajax({
            url: "<?php echo e(route('user.verify2fa.withdraw')); ?>",
            method: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                code: code
            },
            success: function(response) {
                if (response.success) {
                    // Load withdraw data after successful 2FA verification
                    getWithdrawData(url);
                } else {
                    $('#verifyError').removeClass('d-none').text(response.message);
                }
            },
            error: function() {
                $('#verifyError').removeClass('d-none').text('Invalid or expired 2FA code.');
            }
        });
    });

    // Function to fetch withdraw method data
    function getWithdrawData(url) {
        $.ajax({
            url: url,
            method: "GET",
            success: function(response) {
                $('.appendData').removeClass('d-none');
                let html = `
                    <div class="col-md-12 mb-3 mt-3">
                        <label for=""><?php echo e(__('Withdraw Amount')); ?> <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control amount" required>
                        <p class="text-small color-change mb-0 mt-1"><span><?php echo e(__('Min Amount & ')); ?> ${Number.parseFloat(response.min_amount).toFixed(2)}</span> <span><?php echo e(__('Max Amount')); ?> ${Number.parseFloat(response.max_amount).toFixed(2)}</span></p>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label><?php echo e(__('Withdraw Charge')); ?></label>
                        <div class="input-group">
                            <input type="text" class="form-control charge" value="${Number.parseFloat(response.charge).toFixed(2)}" required disabled>
                            <div class="input-group-text">
                                <span class="withdraw_charge_type">${response.charge_type == 'fixed' ? '<?php echo e($general->site_currency); ?>' : '%'}<span>
                                <span class="withdraw_charge_type2 d-none">${response.charge_type}<span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for=""><?php echo e(__('Final Withdraw Amount')); ?> <span class="text-danger">*</span></label>
                        <input type="text" name="final_amo" class="form-control final_amo" required readonly>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for=""><?php echo e(__('Withdraw Pin')); ?> <span class="text-danger">*</span></label>
                        <input type="text" name="withdraw_pass" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <button class="btn main-btn w-100" type="submit"><?php echo e(__('Withdraw Now')); ?></button>
                    </div>`;
                $('.appendData').html(html);
            }
        });
    }

    // Update amount calculation
    $(document).on('keyup', '.amount', function() {
        const withdraw_charge_type = $('.withdraw_charge_type2').text();
        const charge = $('.charge').val();
        const value = $(this).val();
        if (!value) {
            $('.final_amo').val(0);
            return;
        }

        if (withdraw_charge_type == 'percent') {
            let percentAmount = parseFloat(value) - (parseFloat(charge) * parseFloat(value) / 100);
            $('.final_amo').val(percentAmount.toFixed(2));
        } else {
            let totalAmount = parseFloat(value) - parseFloat(charge);
            $('.final_amo').val(totalAmount.toFixed(2));
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

    


<?php echo $__env->make(template().'layout.master2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/diginspire/laravelproject.diginspire.in/core/resources/views/theme3/user/withdraw/index.blade.php ENDPATH**/ ?>