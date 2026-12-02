<?php

namespace App\Http\Middleware;

use App\Services\Authorization\EnterpriseAccessMatrix;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireEnterpriseAbility
{
    public function __construct(private readonly EnterpriseAccessMatrix $access) {}

    public function handle(Request $request, Closure $next, string $ability): Response
    {
        $this->access->authorize($request->user(), $ability);

        return $next($request);
    }
}
