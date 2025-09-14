<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class check
{
    public function handle(Request $request, Closure $next): Response
    {
        $companyId = $request->route('id'); // أو حسب اسم الباراميتر في ال route

        $company = Company::find($companyId);

        if (!$company || Auth::user()->company_id != $company->id) {
            abort(403, 'غير مسموح لك بالوصول إلى هذه الشركة');
        }

        return $next($request);
    }

}
