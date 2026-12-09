/**
 * Form pendaftaran dua langkah: 1) data akun, 2) informasi profil.
 * Bidang data tukang hanya tampil saat peran "tukang" dipilih.
 *
 * @param {{ initialStep: number, role: string }} config
 */
export default ({ initialStep = 1, role = "pelanggan" } = {}) => ({
    step: initialStep,
    role,

    get progressLabel() {
        return `Langkah ${this.step} dari 2`;
    },

    goTo(step) {
        this.step = step;
        this.$nextTick(() => this.$refs[`step${step}Title`]?.focus());
    },

    next() {
        const invalidField = this.$refs.accountStep.querySelector(":invalid");

        if (invalidField) {
            invalidField.reportValidity();
            return;
        }

        this.goTo(2);
    },

    /** Enter di langkah 1 tidak langsung mengirim form, tapi pindah ke langkah 2. */
    submit(event) {
        if (this.step === 1) {
            event.preventDefault();
            this.next();
        }
    },
});
