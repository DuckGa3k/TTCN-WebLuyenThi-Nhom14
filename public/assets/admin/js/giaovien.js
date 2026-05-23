document.addEventListener('DOMContentLoaded', function() {
    // 1. Xử lý hiển thị dữ liệu lên Modal Sửa
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const hoten = this.dataset.hoten;
            const email = this.dataset.email;
            const sdt = this.dataset.sdt;
            const gioitinh = this.dataset.gioitinh;
            const ngaysinh = this.dataset.ngaysinh;

            document.getElementById('editGiaoVienId').value = id;
            document.getElementById('editTenGiaoVien').value = hoten;
            document.getElementById('editEmail').value = email;
            document.getElementById('editSdt').value = sdt;
            document.getElementById('editGioiTinh').value = gioitinh;
            document.getElementById('editNgaySinh').value = ngaysinh;

            const modal = new bootstrap.Modal(document.getElementById('editGiaoVienModal'));
            modal.show();
        });
    });

    // 2. Tự động ẩn toàn bộ thông báo sau 4 giây
    setTimeout(() => {
        $('.alert').fadeOut('slow');
    }, 4000);
});