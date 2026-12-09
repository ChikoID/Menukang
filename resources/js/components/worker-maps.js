import { BRAND_COLOR, PEKANBARU_CENTER, loadLeaflet } from "../leaflet-loader";

/**
 * Popup penanda tukang. Dibangun dengan textContent supaya nama tukang tidak bisa menyisipkan HTML.
 *
 * @param {{ name: string, verified: boolean, type: string, districts: string, distance: ?string, approximate: boolean, url: string }} worker
 */
function workerPopup(worker) {
    const popup = document.createElement("div");
    const title = document.createElement("strong");
    const type = document.createElement("p");
    const details = document.createElement("p");
    const link = document.createElement("a");

    title.textContent = worker.verified ? `${worker.name} ✓` : worker.name;
    type.textContent = worker.type;
    type.style.margin = "2px 0";
    details.textContent = [
        worker.districts,
        worker.distance ? `${worker.distance} dari lokasi pekerjaan` : null,
        worker.approximate ? "lokasi perkiraan" : null,
    ].filter(Boolean).join(" · ");
    details.style.margin = "0 0 6px";
    link.href = worker.url;
    link.textContent = "Lihat profil →";

    popup.append(title, type, details, link);

    return popup;
}

/**
 * Peta semua tukang hasil filter di halaman cari tukang.
 *
 * @param {HTMLElement} element
 * @param {{ workers: Array<object>, origin: ?{latitude: number, longitude: number} }} data
 * @returns {Promise<import("leaflet").Map>}
 */
export async function renderWorkersMap(element, { workers, origin }) {
    const { default: L, addOsmTiles } = await loadLeaflet();
    const map = L.map(element).setView(PEKANBARU_CENTER, 12);
    addOsmTiles(map);

    const bounds = [];

    workers.forEach((worker) => {
        const coordinates = [worker.latitude, worker.longitude];
        bounds.push(coordinates);

        L.marker(coordinates, {
            title: worker.name,
            opacity: worker.approximate ? 0.75 : 1,
        }).addTo(map).bindPopup(workerPopup(worker));
    });

    if (origin) {
        const originPoint = [origin.latitude, origin.longitude];
        bounds.push(originPoint);

        L.circleMarker(originPoint, {
            radius: 9,
            color: "#ffffff",
            weight: 3,
            fillColor: BRAND_COLOR,
            fillOpacity: 1,
        }).addTo(map).bindTooltip("Lokasi pekerjaan", { permanent: true, direction: "top", offset: [0, -10] });
    }

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [24, 24] });
    } else if (bounds.length === 1) {
        map.setView(bounds[0], 15);
    }

    return map;
}

/**
 * Peta area layanan di profil tukang: satu lingkaran per kecamatan layanan dan titik lokasi tukang.
 *
 * @param {{ serviceAreas: Array<{name: string, latitude: number, longitude: number, radius_km: ?number}>, workerPoint: ?{latitude: number, longitude: number}, workerName: string }} config
 */
export function serviceAreaMap({ serviceAreas = [], workerPoint = null, workerName = "" } = {}) {
    return {
        async init() {
            const { default: L, addOsmTiles } = await loadLeaflet();
            const map = L.map(this.$el, { scrollWheelZoom: false }).setView(PEKANBARU_CENTER, 12);
            addOsmTiles(map);

            const layers = serviceAreas.map((area) => {
                const center = [area.latitude, area.longitude];

                if (area.radius_km) {
                    return L.circle(center, {
                        radius: area.radius_km * 1000,
                        color: BRAND_COLOR,
                        fillColor: BRAND_COLOR,
                        fillOpacity: 0.12,
                        weight: 2,
                    }).addTo(map).bindTooltip(`${area.name} · radius ${area.radius_km} km`);
                }

                return L.circleMarker(center, {
                    radius: 7,
                    color: BRAND_COLOR,
                    weight: 2,
                    dashArray: "4 4",
                    fillOpacity: 0,
                }).addTo(map).bindTooltip(`${area.name} · radius belum ditentukan`);
            });

            if (workerPoint) {
                layers.push(L.marker([workerPoint.latitude, workerPoint.longitude], { title: workerName })
                    .addTo(map)
                    .bindTooltip(workerName));
            }

            if (layers.length > 0) {
                map.fitBounds(L.featureGroup(layers).getBounds(), { padding: [20, 20], maxZoom: 14 });
            }
        },
    };
}
