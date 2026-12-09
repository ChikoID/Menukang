const rupiahFormatter = new Intl.NumberFormat("id-ID", { maximumFractionDigits: 0 });

/** Format angka menjadi "Rp 1.234.567". */
export const formatRupiah = (value) => `Rp ${rupiahFormatter.format(value)}`;

const positiveNumber = (value) => {
    const number = Number(value);
    return Number.isFinite(number) && number > 0 ? number : 0;
};

/**
 * Form penawaran tukang: baris rincian yang bisa ditambah/dihapus, subtotal, total, dan sisa setelah DP.
 *
 * Setiap baris punya `key` tetap untuk nama input `items[key][...]`. Key baru selalu lebih besar
 * dari yang sudah ada supaya nama input tidak bentrok dan pesan error server tetap di baris yang benar.
 *
 * @param {{ rows: Array<{key: number, description: string, quantity: number|string, unit_price: number|string, errors: Object<string, string>}>, maxRows: number, downPayment: number|string }} config
 */
export function offerBuilder({ rows = [], maxRows = 20, downPayment = 0 } = {}) {
    let nextKey = rows.reduce((max, row) => Math.max(max, row.key), -1) + 1;
    const blankRow = () => ({ key: nextKey++, description: "", quantity: 1, unit_price: "", errors: {} });

    return {
        rows: rows.length > 0 ? rows : [blankRow()],
        maxRows,
        downPayment,
        formatRupiah,

        subtotal(row) {
            return positiveNumber(row.quantity) * positiveNumber(row.unit_price);
        },

        get total() {
            return this.rows.reduce((sum, row) => sum + this.subtotal(row), 0);
        },

        get remaining() {
            return Math.max(0, this.total - Math.max(0, Number(this.downPayment) || 0));
        },

        get canAdd() {
            return this.rows.length < this.maxRows;
        },

        addRow() {
            if (!this.canAdd) {
                return;
            }

            this.rows.push(blankRow());
            this.$nextTick(() => {
                this.$root.querySelector("[data-row]:last-of-type input")?.focus();
            });
        },

        removeRow(key) {
            if (this.rows.length > 1) {
                this.rows = this.rows.filter((row) => row.key !== key);
            }
        },
    };
}

/**
 * Persetujuan penawaran yang dikunci saran teknis: tombol "Setujui" baru aktif setelah semua
 * saran yang belum dicentang ikut dicentang. Server (AcceptOfferRequest) memeriksa aturan yang sama.
 *
 * @param {{ acknowledged: number, total: number }} config
 */
export function offerAcceptance({ acknowledged = 0, total = 0 } = {}) {
    return {
        checked: 0,
        pending: 0,

        init() {
            this.recount();
        },

        recount() {
            const boxes = [...this.$root.querySelectorAll("[data-offer-note]")];
            this.pending = boxes.length;
            this.checked = boxes.filter((box) => box.checked).length;
        },

        get locked() {
            return this.checked < this.pending;
        },

        get progressText() {
            return total > 0
                ? `${acknowledged + this.checked}/${total} saran dicentang`
                : "Setelah disetujui, kesepakatan tidak bisa diubah.";
        },
    };
}
