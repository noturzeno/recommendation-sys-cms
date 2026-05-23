<?php

namespace App\Services\Admin;

use App\Models\MerchantProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MerchantProfileService
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function create(array $payload): MerchantProfile
    {
        $profile = new MerchantProfile;

        return $this->update($profile, $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function update(MerchantProfile $profile, array $payload): MerchantProfile
    {
        $profile->request_type = $this->trimString($payload['request_type'] ?? null) ?? MerchantProfile::REQUEST_TYPE_NEW_SHOP;
        $profile->name_tc = $this->trimString($payload['name_tc'] ?? null) ?? '';
        $profile->name_en = $this->trimString($payload['name_en'] ?? null);
        $profile->region_id = $this->normalizeNullableInt($payload['region_id'] ?? null);
        $profile->address_tc = $this->trimString($payload['address_tc'] ?? null);
        $profile->address_en = $this->trimString($payload['address_en'] ?? null);
        $profile->phone_primary = $this->trimString($payload['phone_primary'] ?? null);
        $profile->phone_secondary = $this->trimString($payload['phone_secondary'] ?? null);
        $profile->phone_secondary_is_whatsapp = (bool) ($payload['phone_secondary_is_whatsapp'] ?? false);

        $profile->merchant_categories = $this->normalizeMerchantCategories($payload['merchant_categories'] ?? []);
        $profile->opening_hours = $this->normalizeOpeningHours($payload['opening_hours'] ?? []);
        $profile->other_info = $this->normalizeOtherInfo($payload['other_info'] ?? []);

        $profile->shop_front_image_path = $this->resolveImagePath(
            $payload['shop_front_image'] ?? null,
            (bool) ($payload['clear_shop_front_image'] ?? false),
            $payload['current_shop_front_image'] ?? null,
            $profile->shop_front_image_path,
            'merchant_profiles/shop_front'
        );
        $profile->account_banner_image_path = $this->resolveImagePath(
            $payload['account_banner_image'] ?? null,
            (bool) ($payload['clear_account_banner_image'] ?? false),
            $payload['current_account_banner_image'] ?? null,
            $profile->account_banner_image_path,
            'merchant_profiles/account_banner'
        );

        $profile->contact_name = $this->trimString($payload['contact_name'] ?? null);
        $profile->contact_email = $this->trimString($payload['contact_email'] ?? null);
        $profile->is_owner_contact = (bool) ($payload['is_owner_contact'] ?? false);
        $profile->contact_phone = $this->trimString($payload['contact_phone'] ?? null);

        $profile->merchant_overview = $this->trimString($payload['merchant_overview'] ?? null);
        $profile->online_booking_status = $this->normalizeTriState($payload['online_booking_status'] ?? null);
        $profile->online_booking_note = $this->trimString($payload['online_booking_note'] ?? null);
        $profile->accessibility_status = $this->normalizeTriState($payload['accessibility_status'] ?? null);
        $profile->accessibility_note = $this->trimString($payload['accessibility_note'] ?? null);
        $profile->pet_friendly_status = $this->normalizeTriState($payload['pet_friendly_status'] ?? null);
        $profile->pet_friendly_note = $this->trimString($payload['pet_friendly_note'] ?? null);
        $profile->sea_view_status = $this->normalizeTriState($payload['sea_view_status'] ?? null);
        $profile->sea_view_note = $this->trimString($payload['sea_view_note'] ?? null);
        $profile->parking_status = $this->normalizeTriState($payload['parking_status'] ?? null);
        $profile->parking_note = $this->trimString($payload['parking_note'] ?? null);

        $profile->interest_tags = $this->normalizeStringList($payload['interest_tags'] ?? []);
        $profile->interest_other = $this->trimString($payload['interest_other'] ?? null);
        $profile->customer_tip = $this->trimString($payload['customer_tip'] ?? null);
        $profile->internal_note = $this->trimString($payload['internal_note'] ?? null);

        $profile->save();

        return $profile;
    }

    /**
     * @param  mixed  $rows
     * @return array<int, array<string, mixed>>
     */
    private function normalizeMerchantCategories(mixed $rows): array
    {
        if (! is_array($rows)) {
            return MerchantProfile::defaultMerchantCategories();
        }

        $normalized = [];
        foreach (array_values($rows) as $row) {
            if (! is_array($row)) {
                continue;
            }

            $normalized[] = [
                'key' => $this->trimString($row['key'] ?? null),
                'label' => $this->trimString($row['label'] ?? null),
                'enabled' => (bool) ($row['enabled'] ?? false),
                'types' => $this->normalizeStringList($row['types'] ?? []),
                'other_type' => $this->trimString($row['other_type'] ?? null),
                'quantity' => $this->trimString($row['quantity'] ?? null),
                'services' => $this->normalizeStringList($row['services'] ?? []),
                'other_service' => $this->trimString($row['other_service'] ?? null),
            ];
        }

        return $normalized !== [] ? $normalized : MerchantProfile::defaultMerchantCategories();
    }

    /**
     * @param  mixed  $rows
     * @return array<int, array<string, mixed>>
     */
    private function normalizeOpeningHours(mixed $rows): array
    {
        if (! is_array($rows)) {
            return MerchantProfile::defaultOpeningHours();
        }

        $normalized = [];
        foreach (array_values($rows) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $normalized[] = [
                'day_key' => $this->trimString($row['day_key'] ?? null),
                'label' => $this->trimString($row['label'] ?? null),
                'enabled' => (bool) ($row['enabled'] ?? false),
                'is_24_hours' => (bool) ($row['is_24_hours'] ?? false),
                'open_time' => $this->trimString($row['open_time'] ?? null),
                'close_time' => $this->trimString($row['close_time'] ?? null),
            ];
        }

        return $normalized !== [] ? $normalized : MerchantProfile::defaultOpeningHours();
    }

    /**
     * @param  mixed  $section
     * @return array<string, mixed>
     */
    private function normalizeOtherInfo(mixed $section): array
    {
        $default = MerchantProfile::defaultOtherInfo();
        if (! is_array($section)) {
            return $default;
        }

        foreach (array_keys($default) as $key) {
            $raw = $section[$key] ?? [];
            if (! is_array($raw)) {
                continue;
            }
            $default[$key] = [
                'tags' => $this->normalizeStringList($raw['tags'] ?? []),
                'other' => $this->trimString($raw['other'] ?? null),
            ];
        }

        return $default;
    }

    /**
     * @param  mixed  $rows
     * @return array<int, string>
     */
    private function normalizeStringList(mixed $rows): array
    {
        if (is_string($rows)) {
            $rows = preg_split('/[\r\n,]+/', $rows) ?: [];
        }
        if (! is_array($rows)) {
            return [];
        }

        $normalized = [];
        foreach ($rows as $value) {
            $trimmed = $this->trimString($value);
            if ($trimmed !== null) {
                $normalized[] = $trimmed;
            }
        }

        return array_values(array_unique($normalized));
    }

    private function normalizeTriState(mixed $value): string
    {
        $value = $this->trimString($value);
        if ($value === null || ! in_array($value, MerchantProfile::triStateOptions(), true)) {
            return MerchantProfile::TRI_STATE_NO_INFO;
        }

        return $value;
    }

    private function normalizeNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        $id = (int) $value;

        return $id > 0 ? $id : null;
    }

    private function trimString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }
        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function resolveImagePath(
        mixed $uploadedFile,
        bool $clearRequested,
        mixed $currentPath,
        ?string $existingPath,
        string $directory
    ): ?string {
        $currentPath = $this->trimString($currentPath);

        if ($clearRequested) {
            $this->deleteStoredImageIfLocal($existingPath);

            return null;
        }

        if ($uploadedFile instanceof UploadedFile) {
            $newPath = $uploadedFile->store($directory, 'public');
            if ($newPath !== $existingPath) {
                $this->deleteStoredImageIfLocal($existingPath);
            }

            return $newPath;
        }

        if ($currentPath !== null) {
            return $currentPath;
        }

        return $existingPath;
    }

    private function deleteStoredImageIfLocal(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
