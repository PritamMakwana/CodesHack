

<?php $__env->startSection('content2'); ?>
<div class="dashboard-body-part">
    <div class="mobile-page-header d-flex justify-content-between align-items-center mb-3">
        <h5 class="title text-warning fw-bold"><i class="bi bi-shield-lock me-1"></i> <?php echo e(__('Authentication')); ?></h5>
        <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> <?php echo e(__('Back')); ?>

        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xxl-6 col-xl-8 col-lg-10">
            <div class="card border-0 shadow-lg bg-dark text-light rounded-4">
                <div class="card-header border-bottom border-secondary">
                    <h5 class="mb-0 text-warning fw-bold">
                        <i class="bi bi-key me-2"></i><?php echo e(__('Two-Factor Authentication (2FA)')); ?>

                    </h5>
                </div>

                <div class="card-body px-4 py-4">
                    <p class="text-secondary mb-4">
                        <?php echo e(__('Add an extra layer of protection to your account. Two-Factor Authentication (2FA) requires a code from your mobile authenticator app in addition to your password. This helps prevent unauthorized access even if your password is stolen.')); ?>

                    </p>

                    
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger border-0 shadow-sm"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>
                    <?php if(session('success')): ?>
                        <div class="alert alert-success border-0 shadow-sm"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    
                    <?php if($data['user']->loginSecurity == null): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-shield-check text-warning" style="font-size: 3rem;"></i>
                            <h6 class="mt-3 text-light fw-semibold">2FA is not enabled yet</h6>
                            <form method="POST" action="<?php echo e(route('user.generate2faSecret')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-warning mt-3 rounded-pill px-4 py-2 fw-bold">
                                    <i class="bi bi-gear-wide-connected me-1"></i> <?php echo e(__('Generate Secret Key')); ?>

                                </button>
                            </form>
                        </div>

                    
                    <?php elseif(!$data['user']->loginSecurity->google2fa_enable): ?>
                        <div class="text-center">
                            <p class="text-light fw-semibold mb-3">
                                <i class="bi bi-qr-code-scan text-warning me-1"></i> <?php echo e(__('Step 1: Scan this QR code with your Google Authenticator App')); ?>

                            </p>
                            
                            <?= $data['google2fa_url'] ?>
                        </div>

                        <div class="text-center mb-4">
                            <p class="text-secondary small mb-1"><?php echo e(__('If you cannot scan the QR, manually enter the secret key below in your app:')); ?></p>
                            <span class="badge bg-warning text-dark py-2 px-3 fs-6"><?php echo e($data['user']->loginSecurity->google2fa_secret ?? 'XXXX-XXXX'); ?></span>
                        </div>

                        <form method="POST" action="<?php echo e(route('user.enable2fa')); ?>" class="mt-4">
                            <?php echo csrf_field(); ?>
                            <div class="form-group mb-3">
                                <label for="secret" class="form-label text-warning fw-semibold">
                                    <i class="bi bi-shield-lock"></i> <?php echo e(__('Enter the 6-digit code from your app')); ?>

                                </label>
                                <input type="text" id="secret" name="secret" class="form-control bg-dark text-warning border-warning rounded-3 text-center fw-bold" placeholder="000000" maxlength="6" required>
                                <?php $__errorArgs = ['verify-code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-semibold mt-2">
                                <i class="bi bi-check-circle me-1"></i> <?php echo e(__('Enable 2FA')); ?>

                            </button>
                        </form>

                    
                    <?php elseif($data['user']->loginSecurity->google2fa_enable): ?>
                        <div class="alert alert-success border-success bg-success bg-opacity-10 text-center">
                            <i class="bi bi-shield-lock-fill me-2"></i><?php echo e(__('2FA is currently active on your account.')); ?>

                        </div>

                        <p class="text-secondary text-center mb-4">
                            <?php echo e(__('To disable Two-Factor Authentication, please confirm your password below.')); ?>

                        </p>

                        <form method="POST" action="<?php echo e(route('user.disable2fa')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="form-group mb-3">
                                <label for="current-password" class="form-label text-warning fw-semibold">
                                    <i class="bi bi-lock"></i> <?php echo e(__('Current Password')); ?>

                                </label>
                                <input type="password" id="current-password" name="current-password" class="form-control bg-dark text-light border-warning rounded-3" placeholder="Enter your password" required>
                                <?php $__errorArgs = ['current-password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 py-2 rounded-pill fw-semibold">
                                <i class="bi bi-x-circle me-1"></i> <?php echo e(__('Disable 2FA')); ?>

                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>




<?php echo $__env->make(template().'layout.master2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/diginspire/laravelproject.diginspire.in/core/resources/views/theme3/user/2fa_settings.blade.php ENDPATH**/ ?>