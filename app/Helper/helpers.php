<?php

use App\Models\Account;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CompanyPackage;
use App\Models\CustomerCompany;
use App\Models\PaymentType;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\Setting;
use App\Models\User;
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

        $userId = Auth::id();

        return once(fn () => Setting::where('user_id', $userId)->first());
    }
}

if (! function_exists('versioned_asset')) {
    /**
     * URL of a CSS or JavaScript file that changes whenever the file changes,
     * so browsers can keep it and never show an old copy.
     */
    function versioned_asset(string $path): string
    {
        $file = public_path(ltrim($path, '/'));

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('avatar_placeholder')) {
    /**
     * Picture with the initials of a name, for users without a photo.
     */
    function avatar_placeholder(?string $name): string
    {
        $words = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
        $initials = mb_strtoupper(implode('', array_map(fn (string $word): string => mb_substr($word, 0, 1), array_slice($words, 0, 2))));

        return 'data:image/svg+xml;base64,'.base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#dddddd"/>'
            .'<text x="32" y="33" fill="#222222" font-family="sans-serif" font-size="26" text-anchor="middle" dominant-baseline="middle">'.e($initials).'</text></svg>'
        );
    }
}

if (! function_exists('numberToWords')) {
    /**
     * An amount in words the way it is counted in Bangladesh, for example
     * "One lakh twenty thousand taka and fifty paisa only".
     */
    function numberToWords($number): string
    {
        $paisa = (int) round(abs((float) $number) * 100);
        $taka = intdiv($paisa, 100);
        $paisa %= 100;
        $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);

        $parts = [];
        foreach (['crore' => 10000000, 'lakh' => 100000, 'thousand' => 1000, 'hundred' => 100] as $name => $size) {
            if ($taka >= $size) {
                $parts[] = $formatter->format(intdiv($taka, $size)).' '.$name;
                $taka %= $size;
            }
        }
        if ($taka > 0 || $parts === []) {
            $parts[] = $formatter->format($taka);
        }

        return ucfirst(implode(' ', $parts)).' taka'.($paisa > 0 ? ' and '.$formatter->format($paisa).' paisa' : '').' only';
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
                    $query->where('user_id', $user->id);

                    if ($user->company_id) {
                        $query->orWhere('company_id', $user->company_id);
                    }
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
         * Count what the user already used of a package limit. Sales orders
         * are counted from the start of the current package.
         */
        private static function used(string $field, CompanyPackage $companyPackage): int
        {
            $user = Auth::user();
            $query = match ($field) {
                'company_limit' => Company::query(),
                'branch_limit' => Branch::query(),
                'user_limit' => User::query(),
                'supplier_limit' => CustomerCompany::where('status', 'Supplier'),
                'customer_limit' => CustomerCompany::where('status', 'Customer'),
                'payment_type_limit' => PaymentType::query(),
                'account_limit' => Account::query(),
                'product_limit' => Product::query(),
                'sales_order_limit' => Receipt::whereIn('type', ['Sales-Order', 'Direct-Income'])
                    ->when($companyPackage->start_date, fn ($query, $date) => $query->whereDate('created_at', '>=', $date)),
            };

            return $query->where(function ($query) use ($field, $user) {
                $query->where('created_by', $user->id);

                if ($user->company_id) {
                    $query->orWhere($field === 'company_limit' ? 'id' : 'company_id', $user->company_id);
                }

                if ($field === 'user_limit') {
                    $query->orWhere('id', $user->id);
                }
            })->count();
        }

        /**
         * Get the message to show when the package does not allow one more, or
         * null when there is room.
         */
        public static function checkLimit(string $field): ?string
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
                return ucfirst(str_replace('_', ' ', $field)).' is not configured.';
            }

            if (self::used($field, $companyPackage) >= $limit) {
                return ucfirst(str_replace('_', ' ', $field)).' exceeded. Your package allows maximum '.$limit.'.';
            }

            return null;
        }
    }
}
