/** Pusat Kota Pekanbaru, dipakai saat belum ada titik yang dipilih. */
export const PEKANBARU_CENTER = [0.5203804, 101.4479099];

/** Warna brand Menukang untuk garis dan penanda di peta. */
export const BRAND_COLOR = "#174c3c";

let leafletPromise = null;

/**
 * Muat Leaflet (JS + CSS) hanya saat halaman benar-benar menampilkan peta.
 * Vite memecahnya menjadi file terpisah, jadi halaman tanpa peta tidak ikut mengunduhnya.
 *
 * @returns {Promise<typeof import("./leaflet")>}
 */
export function loadLeaflet() {
    leafletPromise ??= import("./leaflet");

    return leafletPromise;
}
