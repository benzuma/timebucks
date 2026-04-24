<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class HandleDomains
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // return $next($request);


        if (config('app.debug')) {
            return $next($request);
        }

        // if (fake()->boolean) {
        //     return $next($request);
        // }


        if (FacadesRequest::is('login*') || FacadesRequest::is('register*')) {
            session(['activeDomain' => config('app.activeDomain')]);
        } else if (!(FacadesRequest::is('login*') || FacadesRequest::is('register*')) &&  !session()->has('activeDomain')) {
            session(['activeDomain' => url('/')]);
        }

        if (session('activeDomain') == request()->getSchemeAndHttpHost() || !auth()->check() || !session()->has('activeDomain')) {
            return $next($request);
        }

        $domain = session('activeDomain');

        if (!$request->has('uuid')) {
            $url = $domain . '/custom-domain';
            $queryParams = ['uuid' => auth()->user()->uuid, 'id' => auth()->id(), 'path' => $request->getRequestUri()];
            $separator = Str::contains($url, '?') ? '&' : '?';
            $finalUrl = $url . $separator . http_build_query($queryParams);
            return redirect()->to($finalUrl);
        }

        return $next($request);
    }

    function getRandomDomain()
    {
        $domains = config('app.domains');
        $totalProbability = array_sum(array_column($domains, 'probability'));

        // If total probability is not 1, normalize it
        if ($totalProbability != 1) {
            foreach ($domains as &$domain) {
                $domain['probability'] /= $totalProbability;
            }
        }

        $randomNumber = mt_rand() / mt_getrandmax();

        $currentProbability = 0;
        foreach ($domains as $domain) {
            $currentProbability += $domain['probability'];
            if ($randomNumber <= $currentProbability) {
                // dd($domain['domain']);

                // if (!session('activeDomain')) {
                session()->put('activeDomain', $domain);
                // }

                return $domain['domain'];
            }
        }

        // Fallback: return the last domain in case of any rounding issues


        return end($domains)['domain'];
    }
}
