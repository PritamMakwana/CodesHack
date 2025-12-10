@extends(template().'layout.master2')

@section('content2')
<div class="dashboard-body-part">
    <div class="container mt-5">
        <div class="card p-4 shadow-lg" style="max-width:400px;margin:auto;">
            <h4 class="mb-3 text-center">Security Verification</h4>
            <p class="text-center">Enter the 6-digit code from your Google Authenticator app.</p>
            <form method="POST" action="{{ route('login.security.verify') }}">
                @csrf
                <div class="mb-3">
                    <label for="code" class="form-label">Authentication Code</label>
                    <input type="text" name="code" id="code" class="form-control text-center" maxlength="6" required autofocus>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary w-100">Verify & Continue</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
