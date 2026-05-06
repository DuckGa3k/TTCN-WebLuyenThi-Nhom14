<?php
class TaiKhoanModel extends Model {
    private $table = "nguoidung";

    public function kiemTraDangNhap($email, $matkhau) {
        // Lấy thông tin người dùng theo email và trạng thái hoạt động
        $sql = "SELECT * FROM {$this->table} WHERE Email = :email AND Trangthai = 'Đang hoạt động'";
        $user = $this->query($sql, [':email' => $email], true)->fetch();

        if ($user) {
            // Kiểm tra mật khẩu: nếu database dùng password_hash thì dùng password_verify
            if (password_verify($matkhau, $user['Matkhau'])) {
                return $user;
            }
            // Nếu chưa mã hóa thì so sánh thẳng (legacy support)
            if ($matkhau === $user['Matkhau']) {
                return $user;
            }
        }
        return false;
    }

    public function checkLogin($email, $password) {
        return $this->kiemTraDangNhap($email, $password);
    }
}