<?php

namespace App\Livewire;

use Livewire\Component;
use Razorpay\Api\Api;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use App\Models\Referral;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Livewire component for course checkout page.
 * 
 * Handles form data, coupon/referral application, Razorpay order creation.
 * 
 * @package App\Livewire
 */
class CheckoutPage extends Component
{
    public $course;
    public $order;
    public $referralCode;
    public $name, $email, $mobile, $qualification, $city, $state;

    public $appliedReferral = null;
    public $couponCode;
    public $discount = 0;
    public $finalPrice = 0;
    public $appliedCoupon = null;
    public $coupons = [];
    public $couponMessage;
    public $couponMessageType;
    public $formMessage;
    public $formMessageType;
    public $finalAmount = 0;

    protected $listeners = ['restoreForm'];

    /**
     * Initialize checkout with course data, load coupons/pending order.
     * 
     * @param Course $course
     */
    public function mount(Course $course)
    {
        $this->course = $course;
        $this->finalPrice = $course->price;
        $this->finalAmount = $course->price;

        // Load active coupons
        $this->coupons = Coupon::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->get();

        // Load pending order if exists
        if (Auth::check()) {
            $this->order = Order::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->latest()
                ->first();

            if ($this->order) {
                $this->name = $this->order->name;
                $this->email = $this->order->email;
                $this->mobile = $this->order->mobile;
                $this->qualification = $this->order->qualification;
                $this->city = $this->order->city;
                $this->state = $this->order->state;

                if ($this->order->coupon_id) {
                    $coupon = Coupon::find($this->order->coupon_id);
                    if ($coupon) {
                        $this->appliedCoupon = $coupon;
                        $this->couponCode = $coupon->code;
                        $this->discount = $coupon->type === 'percent'
                            ? ($course->price * $coupon->value) / 100
                            : $coupon->value;
                        $this->finalPrice = max(0, $course->price - $this->discount);
                        $this->finalAmount = $this->finalPrice;
                    }
                }
            }
        }
    }

    public function applyCoupon()
    {
        $input = trim($this->couponCode);

        $couponApplied = false;
        $referralApplied = false;

        // --- Coupon Check ---
        $coupon = Coupon::where('code', $input)->where('is_active', true)->first();
        if ($coupon) {
            $this->appliedCoupon = $coupon;
            $this->discount += $coupon->type === 'percent'
                ? ($this->course->price * $coupon->value) / 100
                : $coupon->value;
            $couponApplied = true;
            $this->couponMessage = 'Coupon applied successfully!';
            $this->couponMessageType = 'success';
        }

        // --- Referral Check ---
        $referrer = User::where('referral_code', $input)->first();
        if ($referrer && $referrer->id !== Auth::id()) {
            $this->appliedReferral = $referrer;
            $this->discount += 1000; // fixed referral discount
            $referralApplied = true;
            $this->couponMessage = 'Referral applied successfully! ₹1000 off';
            $this->couponMessageType = 'success';
        }

        if (!$couponApplied && !$referralApplied) {
            $this->couponMessage = 'Invalid code.';
            $this->couponMessageType = 'danger';
            $this->appliedCoupon = null;
            $this->appliedReferral = null;
            $this->discount = 0;
        }

        $this->finalPrice = max(0, $this->course->price - $this->discount);
        $this->finalAmount = $this->finalPrice;
    }

    public function removeCoupon()
    {
        $this->couponCode = null;
        $this->appliedCoupon = null;
        $this->appliedReferral = null;
        $this->discount = 0;
        $this->finalPrice = $this->course->price;
        $this->finalAmount = $this->course->price;

        session()->flash('success', 'Coupon / Referral removed');
    }

    public function saveDetails()
    {
        if (!Auth::check()) {
            $this->formMessage = 'Please login first.';
            $this->formMessageType = 'danger';
            return;
        }

        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'qualification' => 'required',
            'city' => 'required',
            'state' => 'required',
        ]);

        // 🔥 ALWAYS create fresh pending order
        $this->order = Order::create([
            'user_id' => Auth::id(),
            'course_id' => $this->course->id,
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'qualification' => $this->qualification,
            'city' => $this->city,
            'state' => $this->state,
            'original_price' => $this->course->price,
            'final_price' => $this->finalAmount,
            'status' => 'pending',
        ]);

        session()->flash('form_success', 'Details saved successfully');
    }
    public function placeOrder()
    {
        if (!$this->order) {
            $this->formMessage = 'Please save your details before placing order.';
            $this->formMessageType = 'danger';
            return;
        }

        $amount = (int) round($this->finalAmount * 100);

        $api = new \Razorpay\Api\Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $razorpayOrder = $api->order->create([
            'receipt' => 'order_' . $this->order->id,
            'amount' => $amount,
            'currency' => 'INR',
        ]);

        $this->order->update([
            'razorpay_order_id' => $razorpayOrder['id']
        ]);

        session(['current_order_id' => $this->order->id]);

        $this->dispatch('razorpay-payment', [
            'orderId' => $razorpayOrder['id'],
            'amount' => $amount,
        ]);
    }
    public function restoreForm($data)
    {
        $this->name = $data['name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->mobile = $data['mobile'] ?? '';
        $this->qualification = $data['qualification'] ?? '';
        $this->city = $data['city'] ?? '';
        $this->state = $data['state'] ?? '';
    }

    public function render()
    {
        return view('livewire.checkout-page')->layout('layouts.app');
    }
}
