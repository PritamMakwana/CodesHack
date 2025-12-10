<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class ForgotPasswordController extends Controller
{
    public function __construct()
    {
        $general = GeneralSetting::first();
        $this->template = $general->theme == 1 ? 'frontend.' : "theme{$general->theme}.";
    }

    public function index()
    {
        $pageTitle = 'Forgot Password';

        return view($this->template.'user.auth.forgot_password', compact('pageTitle'));
    }

    public function sendVerification(Request $request)
    {
        $general = GeneralSetting::first();
        $request->validate([
            'email' => 'required|email',
            'g-recaptcha-response'=>Rule::requiredIf($general->allow_recaptcha== 1)
        ],[
            'g-recaptcha-response.required' => 'You Have To fill recaptcha'
        ]);

        $user = User::where('email', $request->email)->first();


        if (!$user) {
            $notify[] = ['error', 'Please Provide a valid Email'];
            return back()->withNotify($notify);
        }

        $code = random_int(100000, 999999);

        $user->verification_code = $code;

        $user->save();

        sendMail('PASSWORD_RESET', ['code' => $code],  $user);

        session()->put('email',$user->email);


        $notify[] = ['success', 'Send verification code to your email'];
        return redirect()->route('user.auth.verify')->withNotify($notify);
    }

    public function verify()
    {
        $email = session('email');

        $pageTitle = 'Verify Code';

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('user.forgot.password');
        }

        return view($this->template.'user.auth.verify', compact('pageTitle', 'email'));
    }

    public function verifyCode(Request $request)
    {
        $general = GeneralSetting::first();
        $request->validate([
            'code' => 'required',
            'email' => 'required|email|exists:users,email',
            'g-recaptcha-response'=>Rule::requiredIf($general->allow_recaptcha== 1)
        ],[
            'g-recaptcha-response.required' => 'You Have To fill recaptcha'
        ]);

        $user = User::where('email', $request->email)->first();


        $token = $user->verification_code;

        if ($user->verification_code != $request->code) {

            $user->verification_code = null;

            $user->save();

            $notify[] = ['error','Invalid Code'];

            return back()->withNotify($notify);
        }

        $user->verification_code = null;

        $user->save();

        session()->put('identification', [
            "token" => $token,
            "email" => $user->email
        ]);

        return redirect()->route('user.reset.password');
    }

    public function reset()
    {
        $session = session('identification');

        if (!$session) {

            return redirect()->route('user.login');
        }

        $pageTitle = 'Reset Password';

        return view($this->template.'user.auth.reset', compact('pageTitle', 'session'));
    }

    public function resetPassword(Request $request)
    {
        $general = GeneralSetting::first();
        $request->validate([
            'email' => 'required|email|exists:users,email', 
            'password' => 'required|confirmed',
            'g-recaptcha-response'=>Rule::requiredIf($general->allow_recaptcha == 1)
        ],[
            'g-recaptcha-response.required' => 'You Have To fill recaptcha'
        ]
        );

        $user = User::where('email', $request->email)->first();

        $user->password = bcrypt($request->password);

        $user->save();

        $notify[] = ['success', 'Successfully Reset Your Password'];

        return redirect()->route('user.login')->withNotify($notify);
    }


     public function verifyAuth()
    {
        if(auth()->user()->ev && auth()->user()->sv){
            return redirect()->route('user.dashboard');
        }

        $pageTitle = 'Verify Account';
        return view($this->template.'user.auth.email_sms_verify',compact('pageTitle'));
    }

    public function verifyEmailAuth(Request $request)
    {
        $user = auth()->user();

        $request->validate(['code' => 'required']);

        if($user->verification_code != $request->code){
            return redirect()->back()->with('error','Invalid Verification Code');
        }

        $user->verification_code = null;

        $user->ev = 1 ;

        $user->save();

        return redirect()->route('user.dashboard');
    }


    public function verifySmsAuth(Request $request)
    {
        $user = auth()->user();

        $request->validate(['code' => 'required']);

        if($user->sms_verification_code != $request->code){
            return redirect()->back()->with('error','Invalid Verification Code');
        }

        $user->sms_verification_code = null;

        $user->sv = 1 ;

        $user->save();

        return redirect()->route('user.dashboard');
    }
        public function verifyPhone(Request $request)
    {
        $user = User::where('phone', $request->phone)->first();
        if (!$user)
            return response()->json(['cls' => 'error', 'msg' => 'Mobile number not found.']);

        session(['reset_phone' => $user->phone]);
        return response()->json(['cls' => 'success', 'msg' => 'Mobile verified, enter your Google Auth code.']);
    }

    public function verifyGoogle(Request $request)
    {
        $user = User::where('phone', $request->phone)->first();
        if (!$user || !$user->loginSecurity)
            return response()->json(['cls' => 'error', 'msg' => 'User or 2FA not found.']);

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($user->loginSecurity->google2fa_secret, $request->code);

        if (!$valid)
            return response()->json(['cls' => 'error', 'msg' => 'Invalid 2FA code.']);

        session(['verified_2fa_reset' => true]);
        return response()->json(['cls' => 'success', 'msg' => '2FA verified! You can now reset your password.']);
    }

public function resetPasswordAjax(Request $request)
    {
        if (!session('verified_2fa_reset'))
            return response()->json(['cls' => 'error', 'msg' => 'Unauthorized reset attempt.']);

        $user = User::where('phone', session('reset_phone'))->first();
        if (!$user)
            return response()->json(['cls' => 'error', 'msg' => 'User not found.']);

        $user->password = Hash::make($request->password);
        $user->save();

        session()->forget(['verified_2fa_reset', 'reset_phone']);
        return response()->json(['cls' => 'success', 'msg' => 'Password reset successful!']);
    }

}
