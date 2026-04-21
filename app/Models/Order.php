<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent model representing a course purchase order.
 * 
 * Links User to Course with payment details (Razorpay), invoice info, and status.
 * 
 * @package App\Models
 */
class Order extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'name',
        'email',
        'mobile',
        'qualification',
        'city',
        'state',
        'original_price',
        'final_price',
        'razorpay_order_id',
        'payment_id',
        'status',

        // Invoice & Tax fields
        'invoice_number',
        'invoice_pdf',
        'tax_amount',
        'refund_status'
    ];

    /**
     * Get the user who placed the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the purchased course.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
