$(document).ready(function(){
    // Đổ dữ liệu vào Modal khi nhấn nút Sửa Học viên
    $('.edit-btn').on('click', function() {
        const btn = $(this);
        $('#editHocVienId').val(btn.data('id'));
        $('#editHoTen').val(btn.data('hoten'));
        $('#editEmail').val(btn.data('email'));
        $('#editSdt').val(btn.data('sdt'));
        $('#editGioiTinh').val(btn.data('gioitinh'));
        $('#editNgaySinh').val(btn.data('ngaysinh'));

        // Xử lý chọn các lớp học viên đang tham gia
        const classIds = String(btn.data('classes')).split(',');
        $('.edit-class-checkbox').prop('checked', false);
        classIds.forEach(id => {
            if(id.trim()) $(`#edit_lop_${id.trim()}`).prop('checked', true);
        });
    });
        //Ẩn thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});