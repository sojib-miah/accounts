<?php

namespace App\Http\Middleware;

use App\Models\Account;
use App\Models\AccountHead;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Company;
use App\Models\CustomerCompany;
use App\Models\Party;
use App\Models\PaymentType;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnsRecord
{
    /**
     * Form fields that point to a record owned by a company.
     *
     * @var array<string, class-string<Model>>
     */
    private const OWNED_FIELDS = [
        'account_head_id' => AccountHead::class,
        'account_id' => Account::class,
        'branch_id' => Branch::class,
        'brand_id' => Brand::class,
        'category_id' => Category::class,
        'company_id' => Company::class,
        'customer_company_id' => CustomerCompany::class,
        'original_receipt_id' => Receipt::class,
        'party_id' => Party::class,
        'payment_type_id' => PaymentType::class,
        'product_id' => Product::class,
        'receipt_id' => Receipt::class,
    ];

    /**
     * Stop users from opening records of another company by changing the id in
     * the URL, and from submitting forms that point to such records.
     * Super-Admins may use everything.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user->hasRole('Super-Admin')) {
            return $next($request);
        }

        $records = array_filter($request->route()->parameters(), fn (mixed $parameter): bool => $parameter instanceof Model);

        foreach ($records as $record) {
            abort_unless(self::allows($user, $record), 403);
        }

        if (! $request->isMethodSafe() && $field = $this->foreignField($request, $user, $records)) {
            return $this->reject($request, $field);
        }

        return $next($request);
    }

    /**
     * A record is the user's when it belongs to their company or to a company
     * they created, or when they created the record. Records without an owner
     * column are not restricted here.
     */
    public static function allows(User $user, Model $record): bool
    {
        $attributes = $record->getAttributes();

        if ($record instanceof Company) {
            $companyId = $record->id;
        } elseif (array_key_exists('company_id', $attributes)) {
            $companyId = $attributes['company_id'];
        } else {
            return true;
        }

        if ($record->is($user) || (isset($attributes['created_by']) && (int) $attributes['created_by'] === (int) $user->id)) {
            return true;
        }

        return $companyId !== null && (
            (int) $companyId === (int) $user->company_id
            || Company::whereKey($companyId)->where('created_by', $user->id)->exists()
        );
    }

    /**
     * Get the first submitted field that points to a record of someone else.
     * Ids already saved on the record being edited stay allowed, and unknown
     * ids are left to the validation of the form.
     *
     * @param  array<string, Model>  $records
     */
    private function foreignField(Request $request, User $user, array $records): ?string
    {
        $input = $request->all();

        // Receipt forms send their item rows as one JSON string.
        if (is_string($input['items'] ?? null)) {
            $input['items'] = json_decode($input['items'], true);
        }

        foreach ($this->submittedIds($input) as $field => $ids) {
            $foreign = self::OWNED_FIELDS[$field]::whereIn('id', $ids)->get()
                ->reject(fn (Model $record): bool => self::allows($user, $record));

            if ($foreign->isNotEmpty() && $foreign->pluck('id')->diff($this->savedIds($field, $records))->isNotEmpty()) {
                return $field;
            }
        }

        return null;
    }

    /**
     * Collect the ids of every owned field, however deep it is nested.
     *
     * @param  array<array-key, mixed>  $input
     * @param  array<string, list<scalar>>  $ids
     * @return array<string, list<scalar>>
     */
    private function submittedIds(array $input, array $ids = []): array
    {
        foreach ($input as $key => $value) {
            if (isset(self::OWNED_FIELDS[$key])) {
                $values = array_filter(Arr::flatten([$value]), fn (mixed $id): bool => is_scalar($id) && $id !== '');

                if ($values !== []) {
                    $ids[$key] = [...($ids[$key] ?? []), ...array_values($values)];
                }
            } elseif (is_array($value)) {
                $ids = $this->submittedIds($value, $ids);
            }
        }

        return $ids;
    }

    /**
     * @param  array<string, Model>  $records
     * @return list<int>
     */
    private function savedIds(string $field, array $records): array
    {
        $ids = [];

        foreach ($records as $record) {
            $ids[] = $record->getAttributes()[$field] ?? null;

            if ($record instanceof Receipt && in_array($field, ['account_head_id', 'category_id', 'product_id'], true)) {
                $ids = [...$ids, ...$record->items()->pluck($field)->all()];
            }
        }

        return array_values(array_filter($ids));
    }

    private function reject(Request $request, string $field): Response
    {
        $message = __('messages.record_of_another_company', ['field' => str_replace('_', ' ', substr($field, 0, -3))]);

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'errors' => [$field => [$message]]], 422);
        }

        return back()->withInput()->with('error', $message)
            ->withErrors([$field => $message], $request->isMethod('POST') ? 'add' : 'edit');
    }
}
