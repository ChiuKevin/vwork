<?php

namespace App\Http\Middleware;

use App\Models\Employee;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCompanyId
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $current_user = auth()->user();
        $employee = Employee::where('user_id', $current_user->id)->first();

        if ($employee) {
            app()->instance('company_id', $employee->company_id);
        } else {
            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
