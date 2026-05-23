<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantProfile extends Model
{
    public const REQUEST_TYPE_NEW_SHOP = 'new_shop';

    public const REQUEST_TYPE_UPDATE_SHOP = 'update_shop';

    public const REQUEST_TYPE_SHOP_STATUS_CHANGE = 'shop_status_change';

    public const TRI_STATE_NO_INFO = 'no_info';

    public const TRI_STATE_YES = 'yes';

    public const TRI_STATE_NO = 'no';

    protected $fillable = [
        'request_type',
        'name_tc',
        'name_en',
        'region_id',
        'address_tc',
        'address_en',
        'phone_primary',
        'phone_secondary',
        'phone_secondary_is_whatsapp',
        'merchant_categories',
        'opening_hours',
        'other_info',
        'shop_front_image_path',
        'account_banner_image_path',
        'contact_name',
        'contact_email',
        'is_owner_contact',
        'contact_phone',
        'merchant_overview',
        'online_booking_status',
        'online_booking_note',
        'accessibility_status',
        'accessibility_note',
        'pet_friendly_status',
        'pet_friendly_note',
        'sea_view_status',
        'sea_view_note',
        'parking_status',
        'parking_note',
        'interest_tags',
        'interest_other',
        'customer_tip',
        'internal_note',
        'admin_status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'phone_secondary_is_whatsapp' => 'boolean',
            'is_owner_contact' => 'boolean',
            'merchant_categories' => 'array',
            'opening_hours' => 'array',
            'other_info' => 'array',
            'interest_tags' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * @return array<int, string>
     */
    public static function requestTypeOptions(): array
    {
        return [
            self::REQUEST_TYPE_NEW_SHOP,
            self::REQUEST_TYPE_UPDATE_SHOP,
            self::REQUEST_TYPE_SHOP_STATUS_CHANGE,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function triStateOptions(): array
    {
        return [
            self::TRI_STATE_NO_INFO,
            self::TRI_STATE_YES,
            self::TRI_STATE_NO,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function defaultMerchantCategories(): array
    {
        return [
            ['key' => 'arcade', 'label' => '室內玩樂場', 'enabled' => false, 'types' => [], 'other_type' => null, 'quantity' => null, 'services' => [], 'other_service' => null],
            ['key' => 'capsule_toy', 'label' => '扭蛋機', 'enabled' => false, 'types' => [], 'other_type' => null, 'quantity' => null, 'services' => [], 'other_service' => null],
            ['key' => 'pinball', 'label' => '彈珠機', 'enabled' => false, 'types' => [], 'other_type' => null, 'quantity' => null, 'services' => [], 'other_service' => null],
            ['key' => 'unmanned_store', 'label' => '自助無人店', 'enabled' => false, 'types' => [], 'other_type' => null, 'quantity' => null, 'services' => [], 'other_service' => null],
            ['key' => 'vending_machine', 'label' => '自動販賣機', 'enabled' => false, 'types' => [], 'other_type' => null, 'quantity' => null, 'services' => [], 'other_service' => null],
            ['key' => 'recycle_donation', 'label' => '回收/捐贈機', 'enabled' => false, 'types' => [], 'other_type' => null, 'quantity' => null, 'services' => [], 'other_service' => null],
            ['key' => 'other', 'label' => '其他', 'enabled' => false, 'types' => [], 'other_type' => null, 'quantity' => null, 'services' => [], 'other_service' => null],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function defaultOpeningHours(): array
    {
        $rows = [
            ['day_key' => 'mon', 'label' => '星期一'],
            ['day_key' => 'tue', 'label' => '星期二'],
            ['day_key' => 'wed', 'label' => '星期三'],
            ['day_key' => 'thu', 'label' => '星期四'],
            ['day_key' => 'fri', 'label' => '星期五'],
            ['day_key' => 'sat', 'label' => '星期六'],
            ['day_key' => 'sun', 'label' => '星期日'],
            ['day_key' => 'public_holiday', 'label' => '公共假期'],
        ];

        return array_map(static fn (array $row) => array_merge($row, [
            'enabled' => false,
            'is_24_hours' => false,
            'open_time' => null,
            'close_time' => null,
        ]), $rows);
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultOtherInfo(): array
    {
        return [
            'products_facilities' => ['tags' => [], 'other' => null],
            'services' => ['tags' => [], 'other' => null],
            'offers_rewards' => ['tags' => [], 'other' => null],
            'payment_methods' => ['tags' => [], 'other' => null],
        ];
    }
}
