<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;

class UserAuthController extends Controller
{
    public function showLogin()
    {
        return response()->view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator($request->all(), [
            'email' => 'required|email',
            'password' => 'required',

        ]);

        if ($validator->fails()) {
            return response()->json(['icon' => 'error', 'title' => $validator->getMessageBag()->first()], 400);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');


        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            return response()->json([
                'status' => 'logged',
                'redirect_url' => '/cms/admin/home',

            ], 200);
        }


        if (Auth::guard('auther')->attempt($credentials, $remember)) {
            return response()->json([
                'status' => 'logged',
                'redirect_url' => '/cms/admin/home',

            ], 200);
        }


        return response()->json([
            'icon' => 'error',
            'title' => 'Invalid Data'
        ], 401);
    }

    public function logout(Request $request)
    {

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('auther')->check()) {
            Auth::guard('auther')->logout();
        }

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('website.index');
    }

    //view change Password page (in dashboard)
    public function changePassword()
    {
        return view('auth.change_password');
    }


    //change Password page (in dashboard)
    public function resetPassword(Request $request)
    {
        $validator = Validator($request->all(), [
            'current_password' => 'required',
            'password' => 'required|string|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['icon' => 'error', 'title' => $validator->getMessageBag()->first()], 400);
        }

        $user = auth()->user();


        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['icon' => 'error', 'title' => 'كلمة السر الحالية غير صحيحة'], 400);
        }


        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['icon' => 'success', 'title' => 'تم تغيير كلمة السر بنجاح'], 200);
    }

    //view forget Password page to enter email (out dashboard)
    public function showForgotForm()
    {
        return view('auth.forgot_password');
    }


    //send Reset Link forget Password page (out dashboard)
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $broker = 'admins';

        $status = Password::broker($broker)->sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'We sent URL for reset password')
            : back()->withErrors(['email' => 'This email not registerd here']);
    }

    // view Reset Password page to confirm new password (out dashboard)
    public function showResetPasswordForm(Request $request, $token)
    {
        return view('auth.reset_password', ['token' => $token, 'email' => $request->email]);
    }

    // Reset Password page to confirm new password (out dashboard)
    public function resetPassword_link(Request $request)
    {

        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8', // confirmed تعني يجب أن تطابق password_confirmation
        ]);


        $status = Password::broker('admins')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        return $status == Password::PASSWORD_RESET
            ? redirect()->route('view.login')->with('success', 'تم تغيير كلمة المرور بنجاح، يمكنك الدخول الآن!')
            : back()->withErrors(['email' => 'الرابط غير صالح أو انتهت صلاحيته.']);
    }
}
