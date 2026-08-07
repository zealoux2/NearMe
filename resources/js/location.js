import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

window.locationMap = ($wire) => ({
    map: null,
    marker: null,
    accuracyCircle: null,
    loading: false,

    init() {
        if (this.map) return;

        this.map = L.map('map').setView([10, 8], 5);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 14,
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(this.map);
    },

    getLocation() {

        this.loading = true;

        navigator.geolocation.getCurrentPosition(

            (position) => {

                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const accuracy = position.coords.accuracy;

                if (this.marker) {
                    this.map.removeLayer(this.marker);
                }

                if (this.accuracyCircle) {
                    this.map.removeLayer(this.accuracyCircle);
                }

                this.marker = L.marker([lat, lng]).addTo(this.map);

                this.accuracyCircle = L.circle([lat, lng], {
                    radius: accuracy,
                    color: '#2563eb',
                    fillColor: '#3b82f6',
                    fillOpacity: 0.15,
                }).addTo(this.map);

                this.map.setView([lat, lng], 16);

                setTimeout(() => {

                    $wire.saveLocation(
                        lat,
                        lng,
                        accuracy
                    );


                }, 200);

            },

            (error) => {

                this.loading = false;
                alert(error.message);

            },

            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0,
            }

        );

    }

});