<?php
    class CauHoiModel extends Model{
        private $table = "cauhoi";
        private $data;
        public function layDSCauHoi($ma_giao_vien, $so_ban_ghi_moi_trang = 10, $trang = 1, $search_condition = []){
            $params = [":ma_giao_vien"=>$ma_giao_vien];
            $sql = "SELECT ch.*, cd.Tenchuyende as Chuyende, mh.Mamonhoc, mh.Tenmonhoc as Monhoc, 
            nd.Hoten as Giaovienbiensoan FROM {$this->table} ch 
            LEFT JOIN Nguoidung nd ON ch.Magiaovien = nd.Manguoidung 
            LEFT JOIN Chuyende cd ON cd.Machuyende = ch.Machuyende 
            LEFT JOIN Monhoc mh ON cd.Mamonhoc = mh.Mamonhoc 
            WHERE ch.Magiaovien = :ma_giao_vien   
            LIMIT {$so_ban_ghi_moi_trang} OFFSET " . $so_ban_ghi_moi_trang*($trang-1) . ";";
            $this->data = $this->query($sql, $params, true)->fetchAll();
            return $this->data;
        }
        public function laySoBanGhi($search_condition = []){
            $sql = "SELECT COUNT(ch.Macauhoi) as soluong FROM {$this->table} ch 
            LEFT JOIN Nguoidung nd ON ch.Magiaovien = nd.Manguoidung WHERE 1=1";
            $this->data = $this->query($sql, [], true)->fetch();
            return $this->data['soluong'];
        }
    }
