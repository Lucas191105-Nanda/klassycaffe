<!-- plugins:js -->
<script src="admin/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="admin/assets/vendors/chart.js/Chart.min.js"></script>
    <script src="admin/assets/vendors/progressbar.js/progressbar.min.js"></script>
    <script src="admin/assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
    <script src="admin/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="admin/assets/vendors/owl-carousel-2/owl.carousel.min.js"></script>
    <script src="admin/assets/js/jquery.cookie.js" type="text/javascript"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="admin/assets/js/off-canvas.js"></script>
    <script src="admin/assets/js/hoverable-collapse.js"></script>
    <script src="admin/assets/js/misc.js"></script>
    <script src="admin/assets/js/settings.js"></script>
    <script src="admin/assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="admin/assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById('firstimg');
            const fileList = document.getElementById('fileList');
            const displayImage = document.getElementById('display-image');

            document.addEventListener('dragover', (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
            
            document.addEventListener('dragenter', (e) => {
                e.preventDefault();
                e.stopPropagation();
                fileList.classList.add('dragover');
            });

            document.addEventListener('drop', (e) => {
                e.preventDefault();
                e.stopPropagation();
                fileList.classList.remove('dragover');

                const files = e.dataTransfer.files;
                fileInput.files = files;

                displayFiles(files);
            });

            fileInput.addEventListener('change', (e) => {
                const files = e.target.files;
                displayFiles(files);
            });

            function displayFiles(files) {
                displayImage.innerHTML = '';
                for (let i = 0; i < files.length; i++) {
                    displayImage.innerHTML += `<p>${files[i].name}</p>`;
                }
            }

        });
    </script>