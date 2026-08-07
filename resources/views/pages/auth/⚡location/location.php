<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Services\LocationService;

new #[Layout('layouts::location')] class extends Component
{
    public ?float $latitude = null;
    public ?float $longitude = null;
    public ?float $accuracy = null;

    public ?string $country = null;
    public ?string $state = null;
    public ?string $city = null;
    public ?string $area = null;

    public bool $loading = false;
    public bool $locationFound = false;

    public ?string $displayName = null;

    public ?string $error = null;

    /**
     * Called from JavaScript once the browser gets the GPS.
     */
    public function saveLocation(float $latitude, float $longitude, float $accuracy): void {

        $this->loading = true;
        $this->error = null;

        try {

            $service = app(LocationService::class);

            $user = $service->updateUserLocation(
                auth()->user(),
                $latitude,
                $longitude
            );

            $this->latitude = $latitude;
            $this->longitude = $longitude;
            $this->accuracy = round($accuracy);

            $this->country = $user->country;
            $this->state = $user->state;
            $this->city = $user->city;
            $this->area = $user->area;
            $this->displayName = $user->display_name;

            $this->locationFound = true;

        } catch (\Throwable $e) {

            report($e);

            $this->error = 'Unable to determine your location. Please try again.';

        } finally {

            $this->loading = false;

        }

    }

    public function continue()
    {
        return $this->redirectRoute('dashboard', navigate: true);
    }
};