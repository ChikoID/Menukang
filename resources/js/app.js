import "flowbite";
import L from "leaflet";
import "leaflet/dist/leaflet.css";
import markerIcon from "leaflet/dist/images/marker-icon.png";
import markerIcon2x from "leaflet/dist/images/marker-icon-2x.png";
import markerShadow from "leaflet/dist/images/marker-shadow.png";

// Leaflet looks for its marker images by URL; point it at the files Vite bundled.
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});

// Inline page scripts (e.g. the workers map) use the global.
window.L = L;

/** Pusat Kota Pekanbaru, dipakai saat belum ada titik yang dipilih. */
const PEKANBARU_CENTER = [0.5203804, 101.4479099];

/**
 * Pemilih lokasi untuk <x-location-picker>: klik peta atau geser marker untuk
 * mengisi input latitude/longitude, atau pakai lokasi perangkat.
 */
function initLocationPicker(container) {
    const mapElement = container.querySelector("[data-location-map]");
    const latitudeInput = container.querySelector("[data-location-latitude]");
    const longitudeInput = container.querySelector("[data-location-longitude]");
    const coordinatesText = container.querySelector("[data-location-text]");
    const statusText = container.querySelector("[data-location-status]");
    const useDeviceButton = container.querySelector("[data-location-device]");
    const clearButton = container.querySelector("[data-location-clear]");

    const hasPoint = () => latitudeInput.value !== "" && longitudeInput.value !== "";
    const startPoint = hasPoint()
        ? [Number(latitudeInput.value), Number(longitudeInput.value)]
        : PEKANBARU_CENTER;

    const map = L.map(mapElement).setView(startPoint, hasPoint() ? 15 : 12);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    let marker = null;

    function render() {
        coordinatesText.textContent = hasPoint()
            ? `${latitudeInput.value}, ${longitudeInput.value}`
            : "Belum dipilih";
        clearButton.classList.toggle("hidden", !hasPoint());
    }

    function setPoint(latitude, longitude, { pan = false } = {}) {
        latitudeInput.value = latitude.toFixed(7);
        longitudeInput.value = longitude.toFixed(7);

        if (marker) {
            marker.setLatLng([latitude, longitude]);
        } else {
            marker = L.marker([latitude, longitude], { draggable: true }).addTo(map);
            marker.on("dragend", () => {
                const position = marker.getLatLng();
                setPoint(position.lat, position.lng);
            });
        }

        if (pan) {
            map.setView([latitude, longitude], 16);
        }

        render();
    }

    if (hasPoint()) {
        setPoint(startPoint[0], startPoint[1]);
    }

    map.on("click", (event) => setPoint(event.latlng.lat, event.latlng.lng));

    useDeviceButton?.addEventListener("click", () => {
        if (!navigator.geolocation) {
            statusText.textContent = "Browser ini tidak mendukung lokasi perangkat.";
            return;
        }

        statusText.textContent = "Mengambil lokasi perangkat...";
        navigator.geolocation.getCurrentPosition(
            (position) => {
                setPoint(position.coords.latitude, position.coords.longitude, { pan: true });
                statusText.textContent = `Lokasi perangkat dipakai (akurasi ±${Math.round(position.coords.accuracy)} m).`;
            },
            () => {
                statusText.textContent = "Lokasi perangkat tidak bisa diambil. Klik titik di peta secara manual.";
            },
            { enableHighAccuracy: true, timeout: 10000 },
        );
    });

    clearButton?.addEventListener("click", () => {
        latitudeInput.value = "";
        longitudeInput.value = "";
        marker?.remove();
        marker = null;
        statusText.textContent = "";
        render();
    });

    render();

    // The map may start inside a hidden or resized container.
    window.setTimeout(() => map.invalidateSize(), 100);
}

document.querySelectorAll("[data-location-picker]").forEach(initLocationPicker);
