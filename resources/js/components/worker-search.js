import { renderWorkersMap } from "./worker-maps";

/**
 * Halaman cari tukang: tab Daftar/Peta, panel titik lokasi pekerjaan, dan peta tukang.
 *
 * Peta baru dibuat saat tab Peta pertama kali dibuka, supaya halaman daftar tetap ringan.
 *
 * @param {{ tab: 'list'|'map', pickerOpen: boolean, source: string, reach: boolean, workers: Array<object>, origin: ?object }} config
 */
export default ({ tab = "list", pickerOpen = false, source = "", reach = false, workers = [], origin = null } = {}) => {
    let map = null;

    return {
        tab,
        pickerOpen,
        source,
        reach,

        init() {
            if (this.tab === "map") {
                this.$nextTick(() => this.showMap());
            }
        },

        selectTab(tab) {
            this.tab = tab;
            this.syncTabInUrl();

            if (tab === "map") {
                this.$nextTick(() => this.showMap());
            }
        },

        /** Simpan tab aktif di URL dan tautan pagination agar tetap terbuka setelah pindah halaman. */
        syncTabInUrl() {
            const url = new URL(window.location.href);
            url.searchParams.set("tab", this.tab);
            window.history.replaceState({}, "", url);

            this.$root.querySelectorAll('nav[aria-label="Navigasi halaman"] a').forEach((link) => {
                const pageUrl = new URL(link.href);
                pageUrl.searchParams.set("tab", this.tab);
                link.href = pageUrl.toString();
            });
        },

        async showMap() {
            if (!this.$refs.workersMap || workers.length === 0) {
                return;
            }

            map ??= renderWorkersMap(this.$refs.workersMap, { workers, origin });
            (await map).invalidateSize();
        },

        /** Pemilih titik memberi tahu asal titik (klik peta atau GPS); filter jangkauan ikut aktif. */
        locationChanged(detail) {
            this.source = detail.source ?? "";
            this.reach = detail.latitude !== null && detail.longitude !== null;
        },
    };
};
