import './bootstrap';

import Alpine from 'alpinejs';

import $ from 'jquery';
window.$ = window.jQuery = $;

// 2. Import Toastr & CSS-nya
import toastr from 'toastr';
import 'toastr/build/toastr.min.css';
window.toastr = toastr;

// Konfigurasi Opsional Toastr agar lebih cantik
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000",
};

// 3. Import SweetAlert2
import Swal from 'sweetalert2';
window.Swal = Swal;

window.Alpine = Alpine;

Alpine.start();
