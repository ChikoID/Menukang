import Alpine from "alpinejs";
import locationPicker from "./components/location-picker";
import { offerAcceptance, offerBuilder } from "./components/offer";
import orderStepper from "./components/order-stepper";
import photoUpload from "./components/photo-upload";
import registrationForm from "./components/registration-form";
import { serviceAreaMap } from "./components/worker-maps";
import workerSearch from "./components/worker-search";

/*
 * Semua interaksi tampilan memakai Alpine.js.
 * Komponen yang punya logika didaftarkan di sini dan dipakai di Blade lewat x-data,
 * misalnya <div x-data="photoUpload()">. Interaksi sederhana (dropdown, modal, tutup notifikasi)
 * cukup ditulis langsung di Blade, misalnya x-data="{ open: false }".
 */
Alpine.data("locationPicker", locationPicker);
Alpine.data("offerAcceptance", offerAcceptance);
Alpine.data("offerBuilder", offerBuilder);
Alpine.data("orderStepper", orderStepper);
Alpine.data("photoUpload", photoUpload);
Alpine.data("registrationForm", registrationForm);
Alpine.data("serviceAreaMap", serviceAreaMap);
Alpine.data("workerSearch", workerSearch);

window.Alpine = Alpine;
Alpine.start();
