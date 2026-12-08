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
 *
 * Dengan data-location-bounds, peta dikunci ke wilayah itu dan titik di luarnya ditolak.
 * Setiap titik baru memicu event "location-picker:change" (detail: latitude, longitude, source).
 */
function initLocationPicker(container) {
    const mapElement = container.querySelector("[data-location-map]");
    const latitudeInput = container.querySelector("[data-location-latitude]");
    const longitudeInput = container.querySelector("[data-location-longitude]");
    const coordinatesText = container.querySelector("[data-location-text]");
    const statusText = container.querySelector("[data-location-status]");
    const useDeviceButton = container.querySelector("[data-location-device]");
    const clearButton = container.querySelector("[data-location-clear]");

    const boundsData = container.dataset.locationBounds ? JSON.parse(container.dataset.locationBounds) : null;
    const allowedArea = boundsData
        ? L.latLngBounds([boundsData.south, boundsData.west], [boundsData.north, boundsData.east])
        : null;

    const hasPoint = () => latitudeInput.value !== "" && longitudeInput.value !== "";
    const startPoint = hasPoint()
        ? [Number(latitudeInput.value), Number(longitudeInput.value)]
        : PEKANBARU_CENTER;

    const map = L.map(mapElement, allowedArea
        ? { maxBounds: allowedArea.pad(0.05), maxBoundsViscosity: 1, minZoom: 11 }
        : {}).setView(startPoint, hasPoint() ? 15 : 12);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    if (allowedArea) {
        L.rectangle(allowedArea, {
            color: "#174c3c",
            weight: 1.5,
            dashArray: "6 6",
            fill: false,
            interactive: false,
        }).addTo(map);
    }

    let marker = null;
    let lastPoint = hasPoint() ? L.latLng(startPoint) : null;

    function isAllowed(latitude, longitude) {
        return !allowedArea || allowedArea.contains([latitude, longitude]);
    }

    function render() {
        coordinatesText.textContent = hasPoint()
            ? `${latitudeInput.value}, ${longitudeInput.value}`
            : "Belum dipilih";
        clearButton.classList.toggle("hidden", !hasPoint());
    }

    function setPoint(latitude, longitude, { pan = false, source = "map" } = {}) {
        if (!isAllowed(latitude, longitude)) {
            statusText.textContent = "Titik di luar wilayah layanan (Pekanbaru). Pilih titik di dalam garis putus-putus.";

            if (marker && lastPoint) {
                marker.setLatLng(lastPoint);
            }

            return;
        }

        latitudeInput.value = latitude.toFixed(7);
        longitudeInput.value = longitude.toFixed(7);
        lastPoint = L.latLng(latitude, longitude);

        if (marker) {
            marker.setLatLng(lastPoint);
        } else {
            marker = L.marker(lastPoint, { draggable: true }).addTo(map);
            marker.on("dragend", () => {
                const position = marker.getLatLng();
                setPoint(position.lat, position.lng);
            });
        }

        if (pan) {
            map.setView(lastPoint, 16);
        }

        if (source === "map") {
            statusText.textContent = "";
        }

        render();
        container.dispatchEvent(new CustomEvent("location-picker:change", {
            bubbles: true,
            detail: { latitude, longitude, source },
        }));
    }

    if (hasPoint()) {
        marker = L.marker(lastPoint, { draggable: true }).addTo(map);
        marker.on("dragend", () => {
            const position = marker.getLatLng();
            setPoint(position.lat, position.lng);
        });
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
                const { latitude, longitude, accuracy } = position.coords;

                if (!isAllowed(latitude, longitude)) {
                    statusText.textContent = "Lokasi perangkat Anda di luar Pekanbaru. Klik titik tujuan di peta secara manual.";
                    return;
                }

                setPoint(latitude, longitude, { pan: true, source: "device" });
                statusText.textContent = `Lokasi perangkat dipakai (akurasi ±${Math.round(accuracy)} m).`;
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
        lastPoint = null;
        statusText.textContent = "";
        render();
        container.dispatchEvent(new CustomEvent("location-picker:change", {
            bubbles: true,
            detail: { latitude: null, longitude: null, source: null },
        }));
    });

    render();

    // The map may start inside a hidden panel; redraw whenever its size changes.
    new ResizeObserver(() => map.invalidateSize()).observe(mapElement);
}

document.querySelectorAll("[data-location-picker]").forEach(initLocationPicker);

document.querySelectorAll("[data-dropdown-toggle][aria-expanded]").forEach((trigger) => {
    const dropdown = document.getElementById(trigger.getAttribute("data-dropdown-toggle"));

    if (!dropdown) {
        return;
    }

    const syncExpandedState = () => {
        trigger.setAttribute("aria-expanded", String(!dropdown.classList.contains("hidden")));
    };

    new MutationObserver(syncExpandedState).observe(dropdown, {
        attributes: true,
        attributeFilter: ["class"],
    });
    syncExpandedState();
});
