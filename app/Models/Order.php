<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_id',
        'customer_name',
        'customer_email',
        'item_code',
        'item_name',
        'price',
        'status',
        'payment_url',
        'payment_method',
        'payment_id',
        'service_url',
        'subdomain',
        'nsm',
        'npsn',
        'jenjang',
        'rdm_token',
    ];

    protected $casts = [
        'rdm_token' => 'encrypted',
        'price' => 'integer',
    ];

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'processing' => 'Processing',
            'active' => 'Active',
            'suspended' => 'Suspended',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'active' => 'bg-emerald-100 text-emerald-700',
            'processing' => 'bg-blue-100 text-blue-700',
            'suspended' => 'bg-amber-100 text-amber-700',
            'cancelled' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-600',
        };
    }

    public function getWhatsappConfirmUrlAttribute(): string
    {
        $phone = config('mincity.brand.whatsapp');
        $msg = "Assalamu'alaikum Admin Mincity Cloud, saya ingin konfirmasi pembayaran pesanan:\n"
            ."ID: {$this->invoice_id}\n"
            ."Layanan: {$this->item_name}\n"
            ."Total: {$this->formatted_price}";

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($msg);
    }

    public function getNormalizedServiceUrlAttribute(): ?string
    {
        if (! $this->service_url) {
            return null;
        }

        return str_starts_with($this->service_url, 'http') ? $this->service_url : 'https://'.$this->service_url;
    }
}
