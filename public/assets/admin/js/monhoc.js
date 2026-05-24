$(document).ready(function() {
    $('.edit-btn').click(function() {
        const id = $(this).data('id');
        const ten = $(this).data('ten');

        $('#editMaMonHoc').val(id);
        $('#editTenMonHoc').val(ten);
        $('#editMonHocModal').modal('show');
    });
      //Phân trang
    $('#perPageSelect').change(function() {
        const perPage = $(this).val();
        const page = 1;
        const url = new URL(window.location.href);
        url.searchParams.set('perPage', perPage);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    });
    // Tự động ẩn toàn bộ thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});