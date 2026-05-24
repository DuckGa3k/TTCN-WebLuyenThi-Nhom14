$(document).ready(function() {
    $('.edit-btn').click(function() {
        const id = $(this).data('id');
        const ten = $(this).data('ten');

        $('#editMonHocId').val(id);
        $('#editTenMonHoc').val(ten);
        $('#editMonHocModal').modal('show');
    });
    // Tự động ẩn toàn bộ thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});