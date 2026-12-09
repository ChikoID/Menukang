/**
 * Kotak unggah foto untuk <x-photo-upload>: pratinjau, seret-lepas, dan pesan wajib diisi.
 *
 * Form lain (mis. stepper pesanan) bisa memicu event `photo-missing` pada input file
 * untuk menampilkan pesan wajib dan memfokuskan kotak unggah.
 */
export default () => ({
    previewUrl: null,
    filename: "",
    dragging: false,
    clientError: "",
    serverErrorVisible: true,

    pick(file) {
        if (!file) {
            return;
        }

        if (!file.type.startsWith("image/")) {
            this.$refs.input.value = "";
            this.clientError = "File harus berupa gambar.";
            return;
        }

        // Object URL lebih ringan daripada FileReader karena tidak menyalin isi file ke string base64.
        if (this.previewUrl) {
            URL.revokeObjectURL(this.previewUrl);
        }

        this.previewUrl = URL.createObjectURL(file);
        this.filename = file.name;
        this.clientError = "";
        this.serverErrorVisible = false;
    },

    drop(event) {
        this.dragging = false;

        if (event.dataTransfer.files.length) {
            this.$refs.input.files = event.dataTransfer.files;
            this.pick(event.dataTransfer.files[0]);
        }
    },

    showMissing() {
        this.clientError = "Foto ini wajib dipilih sebelum melanjutkan.";
        this.$refs.dropzone.focus();
    },

    destroy() {
        if (this.previewUrl) {
            URL.revokeObjectURL(this.previewUrl);
        }
    },
});
