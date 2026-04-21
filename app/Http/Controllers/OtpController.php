<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * Controller for phone-based OTP login via Twilio SMS.
 * 
 * @package App\Http\Controllers
 */
class OtpController extends Controller
{
    /**
     * Send OTP SMS to phone number and store in user record.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required'
        ]);

        $otp = rand(100000, 999999);

        $user = User::updateOrCreate(
            ['phone' => $request->phone],
            [
                'name' => 'User' . $request->phone,
                'password' => bcrypt('dummy123'),
                'otp' => $otp,
                'otp_expires_at' => Carbon::now()->addMinutes(5)
            ]
        );

        $client = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));

        $client->messages->create(
            $request->phone,
            [
                'from' => env('TWILIO_PHONE'),
                'body' => "Your OTP is: $otp"
            ]
        );

        return back()->with('success', 'OTP sent successfully!');
    }

    /**
     * Verify OTP, clear it, login user and redirect to dashboard.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'otp' => 'required'
        ]);

        $user = User::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->first();

        if (!$user) {
            return back()->with('error', 'Invalid OTP');
        }

        if (Carbon::now()->gt($user->otp_expires_at)) {
            return back()->with('error', 'OTP expired');
        }

        $user->update([
            'otp' => null,
            'otp_expires_at' => null
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }
}
