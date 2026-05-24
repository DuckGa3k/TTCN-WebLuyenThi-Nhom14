document.addEventListener('DOMContentLoaded', function() {
    // 1. Xử lý đổ dữ liệu vào Modal Sửa
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const data = this.dataset;

            document.getElementById('editGiaoVienId').value = data.id;
            document.getElementById('editTenGiaoVien').value = data.hoten;
            document.getElementById('editEmail').value = data.email;
            document.getElementById('editSdt').value = data.sdt;
            document.getElementById('editGioiTinh').value = data.gioitinh;
            document.getElementById('editNgaySinh').value = data.ngaysinh;

            $('#editGiaoVienModal').modal('show');
        });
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

    // 2. Xử lý hiển thị Modal Thêm mới
    const addBtn = document.getElementById('addGiaoVienBtn');
    if (addBtn) {
        addBtn.addEventListener('click', function() {
            const addModal = document.getElementById('addGiaoVienModal');
            if (addModal) {
                $(addModal).find('form')[0].reset(); // Xóa trắng form trước khi nhập
                $(addModal).modal('show');
            }
        });
    }
    
    // 3. Tự động ẩn toàn bộ thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});