<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet"
 href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.21.0/full-all/ckeditor.js"></script>

<script>
CKEDITOR.replace('alamat', {
    filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
    filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
   height: '400px'
});
</script>



<script>
$(document).ready(function () {
    $('#tableBarang').DataTable();
    
    // Sembunyikan preloader ketika halaman sudah selesai loading
    setTimeout(function() {
        $('.preloader').fadeOut();
    }, 500);
});
</script>

<!-- Tutup wrapper -->
</div>
<!-- ./wrapper -->

</body>

</html>
