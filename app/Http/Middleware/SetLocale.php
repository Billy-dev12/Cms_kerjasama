<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Stevebauman\Location\Facades\Location;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if language is already set in the session
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } else {
            // 2. If not, try to detect from IP
            // Note: On localhost, $ip might be 127.0.0.1, which returns false/null from Location
            $ip = $request->ip();
            
            // --- TESTING ONLY: Allow forcing country via ?test_country=JP ---
            if ($request->has('test_country')) {
                $countryCode = strtoupper($request->query('test_country'));
            } else {
                // Real usage
                $position = Location::get($ip);
                $countryCode = $position ? $position->countryCode : 'ID'; // Default ID
            }

            // Map Country to Language
            switch ($countryCode) {
                case 'JP': // Japan
                    $locale = 'ja';
                    break;
                case 'US': // United States
                case 'GB': // UK
                case 'AU': // Australia
                    $locale = 'en';
                    break;
                case 'ID': // Indonesia
                default:
                    $locale = 'id';
                    break;
            }
            
            Session::put('locale', $locale);
        }

        App::setLocale($locale);

        return $next($request);
    }
}
