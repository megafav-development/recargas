require('./bootstrap');

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import toastr from 'toastr';

window.Alpine = Alpine;
window.toastr = toastr
window.swal = Swal;

Alpine.start();
