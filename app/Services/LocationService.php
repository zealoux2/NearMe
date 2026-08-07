<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class LocationService
{
    /**
     * Reverse geocode latitude and longitude.
     */
    public function reverseGeocode(float $latitude, float $longitude): array
    {
        try { 
            $response = Http::withoutVerifying()->timeout(10)
                ->withHeaders([
                    'User-Agent' => config('location.nominatim.user_agent'),
                ])
                ->get(config('location.nominatim.url') . '/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                ]);

            if (! $response->successful()) {
                throw new \Exception('Unable to determine your location.');
            }

            $address = $response->json('address', []);

            return [
                'country'  => $address['country'] ?? null,
                'state'    => $address['state'] ?? null,
                'city'     => $address['city']
                                ?? $address['town']
                                ?? $address['village']
                                ?? null,
                'area'     => $address['suburb']
                                ?? $address['neighbourhood']
                                ?? $address['quarter']
                                ?? $address['hamlet']
                                ?? null,
            ];
        } catch (\Throwable $e) {

            throw new \Exception('Unable to connect to the location service.');
        }
    }

    /**
     * Update the authenticated user's location.
     */
    public function updateUserLocation(
        User $user,
        float $latitude,
        float $longitude
    ): User {

        $location = $this->reverseGeocode($latitude, $longitude);

        $displayName = collect([
            $location['area'],
            $location['city'],
            $location['state'],
        ])
            ->filter()
            ->unique()
            ->implode(', ');

        $displayName = $displayName ?: 'Unknown Location';

        $user->update([
            'country' => $location['country'],
            'state' => $location['state'],
            'city' => $location['city'],
            'area' => $location['area'],
            'latitude' => $latitude,
            'longitude' => $longitude,
            'display_name' => $displayName,
            'location_updated_at' => now(),
        ]);

        return $user->fresh();
    }

    public function shouldRefresh(User $user): bool
    {
        $minutes = config('location.refresh_after', 15);
        if (
            empty($user->latitude) ||
            empty($user->longitude) ||
            empty($user->location_updated_at)
        ) {
            return true;
        }

        return $user->location_updated_at->lt(now()->subMinutes($minutes));
    }
    
}
