@extends(template().'layout.master2')

@section('content2')
<div class="dashboard-body-part">
    <div class="mobile-page-header d-flex justify-content-between align-items-center mb-3">
        <h5 class="title text-warning fw-bold"><i class="bi bi-shield-lock me-1"></i> {{ __('Authentication') }}</h5>
        <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> {{ __('Back') }}
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xxl-6 col-xl-8 col-lg-10">
            <div class="card border-0 shadow-lg bg-dark text-light rounded-4">
                <div class="card-header border-bottom border-secondary">
                    <h5 class="mb-0 text-warning fw-bold">
                        <i class="bi bi-key me-2"></i>{{ __('Two-Factor Authentication (2FA)') }}
                    </h5>
                </div>

                <div class="card-body px-4 py-4">
                    <p class="text-secondary mb-4">
                        {{ __('Add an extra layer of protection to your account. Two-Factor Authentication (2FA) requires a code from your mobile authenticator app in addition to your password. This helps prevent unauthorized access even if your password is stolen.') }}
                    </p>

                    {{-- Notifications --}}
                    @if (session('error'))
                        <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
                    @endif

                    {{-- STEP 1: Generate Secret Key --}}
                    @if ($data['user']->loginSecurity == null)
                        <div class="text-center py-4">
                            <i class="bi bi-shield-check text-warning" style="font-size: 3rem;"></i>
                            <h6 class="mt-3 text-light fw-semibold">2FA is not enabled yet</h6>
                            <form method="POST" action="{{ route('user.generate2faSecret') }}">
                                @csrf
                                <button type="submit" class="btn btn-warning mt-3 rounded-pill px-4 py-2 fw-bold">
                                    <i class="bi bi-gear-wide-connected me-1"></i> {{ __('Generate Secret Key') }}
                                </button>
                            </form>
                        </div>

                    {{-- STEP 2: Enable 2FA --}}
                    @elseif(!$data['user']->loginSecurity->google2fa_enable)
                        <div class="text-center">
                            <p class="text-light fw-semibold mb-3">
                                <i class="bi bi-qr-code-scan text-warning me-1"></i> {{ __('Step 1: Scan this QR code with your Google Authenticator App') }}
                            </p>
                            
                            <?= $data['google2fa_url'] ?>
                        </div>

                        <div class="text-center mb-4">
                            <p class="text-secondary small mb-1">{{ __('If you cannot scan the QR, manually enter the secret key below in your app:') }}</p>
                            <span class="badge bg-warning text-dark py-2 px-3 fs-6">{{ $data['user']->loginSecurity->google2fa_secret ?? 'XXXX-XXXX' }}</span>
                        </div>

                        <form method="POST" action="{{ route('user.enable2fa') }}" class="mt-4">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="secret" class="form-label text-warning fw-semibold">
                                    <i class="bi bi-shield-lock"></i> {{ __('Enter the 6-digit code from your app') }}
                                </label>
                                <input type="text" id="secret" name="secret" class="form-control bg-dark text-warning border-warning rounded-3 text-center fw-bold" placeholder="000000" maxlength="6" required>
                                @error('verify-code')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-semibold mt-2">
                                <i class="bi bi-check-circle me-1"></i> {{ __('Enable 2FA') }}
                            </button>
                        </form>

                    {{-- STEP 3: Disable 2FA --}}
                    @elseif($data['user']->loginSecurity->google2fa_enable)
                        <div class="alert alert-success border-success bg-success bg-opacity-10 text-center">
                            <i class="bi bi-shield-lock-fill me-2"></i>{{ __('2FA is currently active on your account.') }}
                        </div>

                        <p class="text-secondary text-center mb-4">
                            {{ __('To disable Two-Factor Authentication, please confirm your password below.') }}
                        </p>

                        <form method="POST" action="{{ route('user.disable2fa') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="current-password" class="form-label text-warning fw-semibold">
                                    <i class="bi bi-lock"></i> {{ __('Current Password') }}
                                </label>
                                <input type="password" id="current-password" name="current-password" class="form-control bg-dark text-light border-warning rounded-3" placeholder="Enter your password" required>
                                @error('current-password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-danger w-100 py-2 rounded-pill fw-semibold">
                                <i class="bi bi-x-circle me-1"></i> {{ __('Disable 2FA') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



