import { BRAND_COLOR, PEKANBARU_CENTER, loadLeaflet } from "../leaflet-loader";

/**
 * Pemilih titik lokasi untuk <x-location-picker>.
 *
 * Klik peta atau geser marker untuk mengisi latitude/longitude, atau pakai lokasi perangkat.
 * Dengan `bounds`, peta dikunci ke wilayah itu dan titik di luarnya ditolak.
 * Setiap titik baru memicu event `location-change` (detail: latitude, longitude, source).
 *
 * Leaflet dimuat saat komponen aktif. Objek Leaflet sengaja disimpan di closure, bukan di state
 * Alpine, karena proxy reaktif Alpine merusak objek Leaflet.
 *
 * @param {{ latitude: ?string, longitude: ?string, bounds: ?{south: number, west: number, north: number, east: number} }} config
 */
export default ({ latitude = null, longitude = null, bounds = null } = {}) => {
    let L = null;
    let map = null;
    let marker = null;
    let lastPoint = null;

    return {
        latitude: latitude ?? "",
        longitude: longitude ?? "",
        status: "",

        get hasPoint() {
            return this.latitude !== "" && this.longitude !== "";
        },

        get coordinatesText() {
            return this.hasPoint ? `${this.latitude}, ${this.longitude}` : "Belum dipilih";
        },

        async init() {
            const leaflet = await loadLeaflet();
            L = leaflet.default;

            const startPoint = this.hasPoint ? [Number(this.latitude), Number(this.longitude)] : PEKANBARU_CENTER;
            const allowedArea = bounds
                ? L.latLngBounds([bounds.south, bounds.west], [bounds.north, bounds.east])
                : null;

            map = L.map(this.$refs.map, allowedArea
                ? { maxBounds: allowedArea.pad(0.05), maxBoundsViscosity: 1, minZoom: 11 }
                : {}).setView(startPoint, this.hasPoint ? 15 : 12);
            leaflet.addOsmTiles(map);

            if (allowedArea) {
                L.rectangle(allowedArea, {
                    color: BRAND_COLOR,
                    weight: 1.5,
                    dashArray: "6 6",
                    fill: false,
                    interactive: false,
                }).addTo(map);
            }

            if (this.hasPoint) {
                lastPoint = L.latLng(startPoint);
                this.placeMarker(lastPoint);
            }

            map.on("click", (event) => this.setPoint(event.latlng.lat, event.latlng.lng));

            // Peta bisa berada di panel yang awalnya tersembunyi; gambar ulang saat ukurannya berubah.
            new ResizeObserver(() => map.invalidateSize()).observe(this.$refs.map);
        },

        isAllowed(lat, lng) {
            return !bounds || (lat >= bounds.south && lat <= bounds.north && lng >= bounds.west && lng <= bounds.east);
        },

        placeMarker(point) {
            if (!map) {
                return;
            }

            if (marker) {
                marker.setLatLng(point);
                return;
            }

            marker = L.marker(point, { draggable: true }).addTo(map);
            marker.on("dragend", () => {
                const position = marker.getLatLng();
                this.setPoint(position.lat, position.lng);
            });
        },

        setPoint(lat, lng, { pan = false, source = "map" } = {}) {
            if (!this.isAllowed(lat, lng)) {
                this.status = "Titik di luar wilayah layanan (Pekanbaru). Pilih titik di dalam garis putus-putus.";

                if (marker && lastPoint) {
                    marker.setLatLng(lastPoint);
                }

                return;
            }

            this.latitude = lat.toFixed(7);
            this.longitude = lng.toFixed(7);
            lastPoint = [lat, lng];
            this.placeMarker(lastPoint);

            if (pan) {
                map?.setView(lastPoint, 16);
            }

            if (source === "map") {
                this.status = "";
            }

            this.$dispatch("location-change", { latitude: lat, longitude: lng, source });
        },

        useDeviceLocation() {
            if (!navigator.geolocation) {
                this.status = "Browser ini tidak mendukung lokasi perangkat.";
                return;
            }

            this.status = "Mengambil lokasi perangkat...";
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const { latitude: lat, longitude: lng, accuracy } = position.coords;

                    if (!this.isAllowed(lat, lng)) {
                        this.status = "Lokasi perangkat di luar Pekanbaru. Klik titik tujuan di peta secara manual.";
                        return;
                    }

                    this.setPoint(lat, lng, { pan: true, source: "device" });
                    this.status = `Lokasi perangkat dipakai (akurasi ±${Math.round(accuracy)} m).`;
                },
                () => {
                    this.status = "Lokasi perangkat tidak bisa diambil. Klik titik di peta secara manual.";
                },
                { enableHighAccuracy: true, timeout: 10000 },
            );
        },

        clear() {
            this.latitude = "";
            this.longitude = "";
            this.status = "";
            marker?.remove();
            marker = null;
            lastPoint = null;
            this.$dispatch("location-change", { latitude: null, longitude: null, source: null });
        },
    };
};
