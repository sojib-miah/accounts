<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnsRecord
{
    /**
     * Stop users from opening records of another company by changing the id in
     * the URL. A record is theirs when it belongs to their company or when they
     * created it. Super-Admins may open everything.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user->hasRole('Super-Admin')) {
            return $next($request);
        }

        foreach ($request->route()->parameters() as $record) {
            if (! $record instanceof Model) {
                continue;
            }

            $attributes = $record->getAttributes();

            if ($record instanceof Company) {
                $companyId = $record->id;
            } elseif (array_key_exists('company_id', $attributes)) {
                $companyId = $attributes['company_id'];
            } else {
                continue;
            }

            $sameCompany = $companyId !== null && (int) $companyId === (int) $user->company_id;
            $isCreator = isset($attributes['created_by']) && (int) $attributes['created_by'] === (int) $user->id;

            abort_unless($sameCompany || $isCreator || $record->is($user), 403);
        }

        return $next($request);
    }
}
