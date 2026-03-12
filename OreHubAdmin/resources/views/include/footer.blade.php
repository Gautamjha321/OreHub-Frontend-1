 {{-- This scripts from the login page --}}
 <script src="{{ url('/') }}/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/feather-icons/dist/feather.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/simplebar/dist/simplebar.min.js"></script>
 <script src="{{ url('/') }}/assets/js/theme.min.js"></script>
 <script src="{{ url('/') }}/assets/js/vendors/color-modes.js"></script>
 {{-- This scripts from the dashboard page --}}
 <script src="{{ url('/') }}/assets/libs/jsvectormap/dist/js/jsvectormap.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/jsvectormap/dist/maps/world.js"></script>
 <script src="{{ url('/') }}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
 <script src="{{ url('/') }}/assets/js/vendors/chart.js"></script>
 {{-- This scripts from the dashboard page --}}
 <script src="{{ url('/') }}/assets/libs/%40popperjs/core/dist/umd/popper.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/tippy.js/dist/tippy-bundle.umd.min.js"></script>
 <script src="{{ url('/') }}/assets/js/vendors/tooltip.js"></script>
 <script src="{{ url('/') }}/assets/libs/flatpickr/dist/flatpickr.min.js"></script>
 <!-- Other Scripts -->
 <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 {{-- This scripts from the add Product page --}}
 <script src="{{ url('/') }}/assets/libs/dropzone/dist/min/dropzone.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/quill/dist/quill.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/%40yaireo/tagify/dist/tagify.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
 {{-- This scripts from the add Product list page --}}
 <script src="{{ url('/') }}/assets/libs/datatables/media/js/jquery.dataTables.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
 <script src="{{ url('/') }}/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js">
 </script>
 <script src="{{ url('/') }}/assets/js/vendors/datatable.js"></script>
 <script src="{{ url('/') }}/assets/libs/inputmask/dist/jquery.inputmask.min.js"></script>
 <script src="{{ url('/') }}/assets/js/vendors/inputmask.js"></script>
 <script src="{{ url('/') }}/assets/libs/bs-stepper/dist/js/bs-stepper.min.js"></script>
 <script src="{{ url('/') }}/assets/js/vendors/beStepper.js"></script>
 <script src="{{ url('/') }}/assets/js/vendors/increment-value.js"></script>

 <script>
     function checkAuthStatus() {
         fetch('{{ url('/') }}/check-auth', {
                 headers: {
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': '{{ csrf_token() }}'
                 }
             })
             .then(response => {
                 if (response.status === 401) {
                     window.location.reload();
                 }
             })
             .catch(error => {
                 console.error('Error checking auth status:', error);
             });
     }
     setInterval(checkAuthStatus, 30000);
     document.addEventListener('DOMContentLoaded', checkAuthStatus);
 </script>
