{{--
  Account status pill — styles in public/assets/admin/css/master.css (.admin-account-status-pill).
  @var bool $blacklisted
  @var string|null $status account_status when not blacklisted
--}}
@php
    $blacklisted = ! empty($blacklisted);
    $raw = $status ?? 'pending';
    $raw = is_string($raw) && $raw !== '' ? $raw : 'pending';
    $key = is_string($raw) ? strtolower(str_replace([' ', '-'], '_', trim($raw))) : 'pending';
@endphp
@if($blacklisted)
<span class="admin-account-status-pill admin-account-status-pill--blacklisted" data-account-status-pill>
    <i class="admin-account-status-pill__icon fas fa-ban" aria-hidden="true"></i>Blacklisted
</span>
@else
@php
    $icons = [
        'active' => 'fa-check',
        'pending' => 'fa-clock',
        'invited' => 'fa-envelope',
        'inactive' => 'fa-moon',
        'suspended' => 'fa-hand-paper',
        'expired' => 'fa-hourglass-end',
    ];
    $modifier = array_key_exists($key, $icons) ? $key : 'default';
    $icon = $icons[$key] ?? 'fa-circle';
@endphp
<span class="admin-account-status-pill admin-account-status-pill--{{ $modifier }}" data-account-status-pill>
    <i class="admin-account-status-pill__icon fas {{ $icon }}" aria-hidden="true"></i>{{ ucfirst(str_replace('_', ' ', $key)) }}
</span>
@endif
