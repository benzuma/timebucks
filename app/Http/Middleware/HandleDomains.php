<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleDomains
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (strpos(request()->getSchemeAndHttpHost(), 'localhost') !== false) {
            return $next($request);
        }


        $domain =  $this->getRandomDomain();

        if (!session('activeDomain')) {
            session()->put('activeDomain', $domain);
        }

        if (session('activeDomain') == request()->getSchemeAndHttpHost()) {
            return $next($request);
        }

        return redirect()->to((session('activeDomain') ?? $domain) . $request->getRequestUri());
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
                return $domain['domain'];
            }
        }

        // Fallback: return the last domain in case of any rounding issues
        return end($domains)['domain'];
    }
}
