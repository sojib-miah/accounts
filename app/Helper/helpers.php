<?php

use App\Models\CompanyPackage;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

if (! function_exists('format_number')) {
    function format_number($number, int $decimals = 0, string $decimalSeparator = '.', string $thousandsSeparator = ','): string
    {
        $value = number_format((float) ($number ?? 0), $decimals, '.', '');
        [$integerPart, $decimalPart] = array_pad(explode('.', $value, 2), 2, null);
        $isNegative = str_starts_with($integerPart, '-');
        $digits = $isNegative ? substr($integerPart, 1) : $integerPart;

        if ($thousandsSeparator !== '' && strlen($digits) > 3) {
            $lastThreeDigits = substr($digits, -3);
            $remainingDigits = substr($digits, 0, -3);
            $remainingDigits = preg_replace('/\B(?=(?:\d{2})+$)/', $thousandsSeparator, $remainingDigits);
            $digits = $remainingDigits.$thousandsSeparator.$lastThreeDigits;
        }

        $formatted = ($isNegative ? '-' : '').$digits;

        return $decimalPart === null ? $formatted : $formatted.$decimalSeparator.$decimalPart;
    }
}

if (! function_exists('document_number')) {
    function document_number(?string $number, string $prefix, string $fallback = '-'): string
    {
        if ($number === null || trim($number) === '') {
            return $fallback;
        }

        if (str_starts_with($number, $prefix)) {
            return $number;
        }

        $legacyNumber = preg_replace('/^[A-Z]{2,5}-/', '', $number);

        return $prefix.$legacyNumber;
    }
}

if (! function_exists('setting')) {
    function setting()
    {
        if (! Auth::check()) {
            return null;
        }

        return Setting::where('user_id', Auth::id())->first();
    }
}

if (! function_exists('numberToWords')) {
    function numberToWords($number)
    {
        $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);

        return ucfirst($formatter->format($number));
    }
}

if (! class_exists('PackageHelper')) {
    class PackageHelper
    {
        public static function package()
        {
            $user = Auth::user();

            if (! $user) {
                return null;
            }

            return CompanyPackage::with('package')
                ->where(function ($query) use ($user) {
                    $query->where('company_id', $user->company_id)
                        ->orWhere('user_id', $user->id);
                })
                ->where('status', 'Active')
                ->where(function ($query) {
                    $query->whereNull('expire_date')
                        ->orWhereDate('expire_date', '>=', now()->toDateString());
                })
                ->whereHas('package', function ($query) {
                    $query->where('is_active', true);
                })->latest()->first();
        }

        /**
         * Check package limit
         */
        public static function checkLimit($field, $currentCount)
        {
            $companyPackage = self::package();

            if (! $companyPackage || ! $companyPackage->package) {
                return 'No active package assigned.';
            }

            $limit = $companyPackage->package->{$field};

            // Unlimited support
            if ($limit === null || strtolower(trim((string) $limit)) === 'unlimited' || (string) $limit === '-1') {
                return null;
            }

            $limit = (int) $limit;

            if ($limit <= 0) {
                return ucfirst(str_replace('_', ' ', $field)).' limit is not configured.';
            }

            if ($currentCount >= $limit) {
                return ucfirst(str_replace('_', ' ', $field)).' limit exceeded. Your package allows maximum '.$limit.'.';
            }

            return null;
        }
    }
}
