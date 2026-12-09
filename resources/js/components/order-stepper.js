const PHOTO_FIELDS = ["photo_object", "photo_surroundings"];

const dateFormatter = new Intl.DateTimeFormat("id-ID", { dateStyle: "long", timeZone: "UTC" });

/** Teks opsi yang dipilih pada <select>, atau string kosong. */
const selectedText = (select) => (select?.value ? select.selectedOptions[0].textContent.trim() : "");

/**
 * Form pengajuan pesanan bertahap (4 langkah) di halaman orders/create.
 *
 * Setiap langkah divalidasi dengan validasi bawaan browser sebelum lanjut. Langkah terakhir
 * menampilkan ringkasan isian (`review`) yang dibangun ulang setiap kali langkah 4 dibuka.
 *
 * @param {{ initialStep: number, totalSteps: number, forOthers: boolean }} config
 */
export default ({ initialStep = 1, totalSteps = 4, forOthers = false } = {}) => {
    const photoUrls = new Map();

    return {
        step: initialStep,
        totalSteps,
        forOthers,
        review: { details: {}, photos: {} },

        init() {
            this.$watch("forOthers", (enabled) => {
                if (!enabled) {
                    this.$refs.contactFields.querySelectorAll("input").forEach((input) => {
                        input.value = "";
                    });
                }
            });

            if (this.step === this.totalSteps) {
                this.buildReview();
            }
        },

        isDone(step) {
            return step <= this.step;
        },

        panel(step) {
            return this.$root.querySelector(`[data-order-step="${step}"]`);
        },

        invalidControl(panel) {
            return [...panel.querySelectorAll("input, select, textarea")]
                .find((control) => !control.disabled && !control.checkValidity());
        },

        focusInvalid(control) {
            if (control.type === "file") {
                control.dispatchEvent(new CustomEvent("photo-missing", { bubbles: true }));
                return;
            }

            control.reportValidity();
        },

        goTo(step) {
            this.step = step;

            if (step === this.totalSteps) {
                this.buildReview();
            }

            this.$refs.form.scrollIntoView({ behavior: "smooth", block: "start" });
        },

        next() {
            const invalid = this.invalidControl(this.panel(this.step));

            if (invalid) {
                this.focusInvalid(invalid);
                return;
            }

            this.goTo(Math.min(this.step + 1, this.totalSteps));
        },

        back() {
            this.goTo(Math.max(this.step - 1, 1));
        },

        /** Jangan kirim form bila masih ada isian tidak valid; buka langkah yang bermasalah. */
        submit(event) {
            for (let step = 1; step <= this.totalSteps; step++) {
                const invalid = this.invalidControl(this.panel(step));

                if (invalid) {
                    event.preventDefault();
                    this.goTo(step);
                    this.$nextTick(() => this.focusInvalid(invalid));
                    return;
                }
            }
        },

        buildReview() {
            const fields = this.$refs.form.elements;
            const date = fields.scheduled_date.value;
            const contactName = fields.contact_name?.value.trim() ?? "";
            const contactPhone = fields.contact_phone?.value.trim() ?? "";

            const details = {};
            this.$root.querySelectorAll("[data-review-detail]").forEach((row) => {
                const key = row.dataset.reviewDetail;
                const input = this.$root.querySelector(`[name="details[${key}]"]:not([type="hidden"])`);
                let value = "";

                if (input?.type === "checkbox") {
                    value = input.checked ? "Ya" : "Tidak";
                } else if (input?.tagName === "SELECT") {
                    value = selectedText(input);
                } else if (input?.value) {
                    value = row.dataset.unit ? `${input.value} ${row.dataset.unit}` : input.value;
                }

                details[key] = value || "Belum diisi";
            });

            const photos = {};
            PHOTO_FIELDS.forEach((name) => {
                if (photoUrls.has(name)) {
                    URL.revokeObjectURL(photoUrls.get(name));
                    photoUrls.delete(name);
                }

                const file = fields[name]?.files?.[0];

                if (file) {
                    photoUrls.set(name, URL.createObjectURL(file));
                }

                photos[name] = photoUrls.get(name) ?? null;
            });

            this.review = {
                title: fields.title.value.trim() || "Judul pekerjaan",
                description: fields.description.value.trim() || "-",
                address: fields.address.value.trim() || "-",
                district: selectedText(fields.district_id) || "Belum dipilih",
                date: date ? dateFormatter.format(new Date(`${date}T00:00:00Z`)) : "Belum ditentukan",
                price: selectedText(fields.price_reference_id) || "Belum dipilih",
                contact: contactName ? `${contactName}${contactPhone ? ` · ${contactPhone}` : ""}` : "",
                details,
                photos,
            };
        },

        destroy() {
            photoUrls.forEach((url) => URL.revokeObjectURL(url));
        },
    };
};
