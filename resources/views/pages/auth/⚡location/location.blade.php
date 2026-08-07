<div
    x-data="locationMap($wire)"
    x-init="init()"
>

    <div class="mx-auto md:max-w-md bg-white dark:bg-gray-800 min-h-screen">

        {{-- Header --}}
        <div class="p-3 sm:p-4">

            <h1 class="text-center text-xl font-bold">
                Verify Your Location
            </h1>

            <div class="mt-6 flex justify-center">
                <div class="rounded-full bg-green-100 p-3 flex items-center justify-center">
                    <div class="rounded-full bg-white flex items-center justify-center">
                        <img src="/images/icons/location_icon.png" alt="" class="size-10">
                    </div>
                </div>
            </div>

            <h2 class="mt-6 text-center text-2xl font-bold">
                Let's find what's happening around you
            </h2>

            <p class="my-3 text-center text-gray-600 dark:text-gray-300">
                We use your location to show real-time updates from people near you.
            </p>


            @if(!$locationFound)
                <x-solid-button
                    type="button"
                    @click="getLocation()"
                    x-bind:disabled="loading"
                    x-bind:class="{ 'opacity-60 cursor-not-allowed': loading }"
                >
                    <template x-if="!loading">
                        <span>
                            <i class="fa-solid fa-location-crosshairs mr-2"></i>
                            Get My Current Location
                        </span>
                    </template>

                    <template x-if="loading">
                        <span>
                            <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                            Detecting your location...
                        </span>
                    </template>
                </x-solid-button>
            @endif
        </div>

        {{-- MAP --}}
        <div
            wire:ignore
            id="map"
            class="mx-2 h-52 rounded-md overflow-hidden shadow z-0"
        ></div>

        {{-- LOCATION CARD --}}
        <div
            class="mx-4 -mt-8 relative rounded-md bg-white dark:bg-gray-500 p-3 md:p-5 shadow-lg z-50"
        >

            <div class="flex items-center justify-between">

                <div>
                    <div class="text-sm text-gray-500 dark:text-gray-200">
                        We found you in
                    </div>

                    <div class="mt-1 text-base font-bold">
                        {{ $displayName ?? 'Tap "Get My Current Location"' }}
                    </div>

                    @if(!$locationFound)
                        <div class="mt-2 text-sm text-red-600 dark:text-red-200">
                            <i class="fa-solid fa-exclamation-triangle pr-2"></i> Select your location
                        </div>
                    @else
                        <div class="mt-2 text-sm text-green-500 dark:text-green-200">
                            <i class="fa-solid fa-location-dot pr-2"></i> Location Confirmed
                        </div>
                    @endif
                </div>

                <div>
                    @if(!$locationFound)
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs text-red-700">
                            Not Live
                        </span>
                    @else
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                            Live
                        </span>
                    @endif
                    
                </div>
            </div>

        </div>

        
        {{-- ERROR --}}
        @if($error)
            <div class="mx-4 mt-4 rounded-xl bg-red-100 p-4 text-red-700">
                {{ $error }}
            </div>
        @endif

        {{-- BUTTONS --}}
        <div class="mx-4 mt-6 space-y-3">

            @if($locationFound)
                <x-outline-button
                    wire:click="continue"
                    wire:loading.attr="disabled"
                    wire:target="continue"
                    class="disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <span wire:loading.remove wire:target="continue">
                        <i class="fa-solid fa-location-dot pr-2"></i>
                        Use This Location
                    </span>

                    <span wire:loading wire:target="continue">
                        <i class="fa-solid fa-spinner fa-spin pr-2"></i>
                        Loading Feed...
                    </span>
                </x-outline-button>
            @endif

            <!-- <x-outline-button
                @click="getLocation()"
                
            >
                Refresh Location
            </x-outline-button> -->
        </div>

        {{-- WHY --}}
        <div class="mx-4 mt-6 rounded-sm bg-green-50 p-5">
            <div class="flex">
                <div class="mr-3 flex items-center justify-center">
                    <img src="/images/icons/shield.svg" alt="" class="size-12">
                </div>

                <div class="">
                    <h3 class="font-semibold text-green-700">
                        Why we need your location
                    </h3>

                    <p class="mt-2 text-[13px] text-gray-600">
                        Your location helps AREA show updates, traffic,
                        security alerts, events and marketplace posts
                        around you.
                    </p>
                </div>
            </div>
        </div>


        {{-- Privacy --}}
        <div class="mx-4 mt-8 rounded-md bg-gray-50 p-5 flex items-center space-x-3 dark:bg-gray-600">

            <h3 class="font-semibold">
                🔒
            </h3>

            <div class="">
                <p class="font-semibold">
                    Your privacy matters
                </p>

                <p class="mt-2 text-[13px] text-gray-500 dark:text-gray-200">
                    Your exact GPS location is never shared publicly.
                    Only nearby users can see posts based on distance.
                </p>
            </div>
        </div>

    </div>


</div>