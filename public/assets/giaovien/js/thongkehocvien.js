const selectDeThi = document.getElementById('selectDeThi');
const bieuDoDuongXuHuongDiem = document.getElementById('line-chart-xu-huong-diem').getContext('2d');;
const maLopInput = document.getElementById('ma-lop');
const maHocVienInput = document.getElementById('ma-hoc-vien');
const maDeMacDinhInput = document.getElementById('ma-de-mac-dinh');
let xuHuongDiemChart; //dùng để hủy biểu đồ mỗi lần chuyển đề thi
if(selectDeThi){
    selectDeThi.addEventListener('change', function(){
        const maDeThi = selectDeThi.value;
        const maHocVien = maHocVienInput.value
        fetch(WEB_ROOT + "/giaovien/lophoc/layXuHuongDiemTheoThoiGian/" + maHocVien + "/" + maDeThi)
        .then(response=>response.json())
        .then(data=>{
            // console.log(data);
            if(data.status){
                if (xuHuongDiemChart) {
                    // Thay đổi trục X (Các lần làm bài)
                    xuHuongDiemChart.data.labels = data.lables_thoi_gian_nop; 
                    // Thay đổi trục Y (Mảng điểm số mới)
                    xuHuongDiemChart.data.datasets[0].data = data.labels_tong_diem; 
                    // Gọi lệnh update để kích hoạt hiệu ứng chuyển cảnh mượt mà
                    xuHuongDiemChart.update();
                }
            }
        });
    });
}
if(maDeMacDinhInput && maHocVienInput){
    fetch(WEB_ROOT + "/giaovien/lophoc/layXuHuongDiemTheoThoiGian/" + maHocVienInput.value + "/" + maDeMacDinhInput.value)
    .then(response=>response.json())
    .then(data=>{
        // console.log(data);
        if(data.status){
            taoBieuDoXuHuongDiem(data);
        }
    });
    
}
function taoBieuDoXuHuongDiem(data){
    const gradient = bieuDoDuongXuHuongDiem.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(13, 110, 253, 0.25)');  // Đậm ở trên cùng
    gradient.addColorStop(1, 'rgba(13, 110, 253, 0.00)');  // Mờ dần về 0 khi xuống đáy
    xuHuongDiemChart = new Chart(bieuDoDuongXuHuongDiem, {
        type: 'line', 
        data: {
            labels: data.lables_thoi_gian_nop, 
            datasets: [{
                label: 'Điểm thi',
                data: data.labels_tong_diem, 
                
                // --- Tối ưu hóa đường Line ---
                borderColor: '#0d6efd',         // Màu xanh chủ đạo tôn dáng
                borderWidth: 3,                 // Độ dày vừa phải để tạo nét cao cấp
                fill: true,                     // Cho phép đổ màu vùng miền
                backgroundColor: gradient,      // Áp dụng biến Gradient mượt mà vừa tạo ở trên
                tension: 0.35,                  // Độ uốn lượn vừa vặn, không quá gãy, không quá cong
                
                // --- Cấu hình các nút chấm điểm (Points) ---
                pointBackgroundColor: '#ffffff', // Ruột chấm màu trắng tạo điểm nhấn tương phản
                pointBorderColor: '#0d6efd',     // Viền chấm trùng màu đường kẻ
                pointBorderWidth: 2.5,
                pointRadius: 4,                  // Trạng thái bình thường nhỏ gọn
                pointHoverRadius: 7,             // Phóng to lên khi di chuột vào (Hover)
                pointHoverBackgroundColor: '#0d6efd',
                pointHoverBorderColor: '#ffffff',
                pointHoverBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            
            // --- Hiệu ứng tương tác mượt mà ---
            interaction: {
                intersect: false,
                mode: 'index',
            },
            
            scales: {
                y: {
                    min: 0,
                    max: 10, 
                    ticks: {
                        stepSize: 2,             // Giảm bớt số lượng nhãn hiển thị (0, 2, 4, 6, 8, 10) để đỡ rối
                        color: '#6c757d',        // Màu chữ xám nhẹ hiện đại thay vì đen xì
                        font: {
                            family: "'Inter', 'Segoe UI', sans-serif", // Font chữ hiện đại
                            size: 14
                        }
                    },
                    grid: {
                        color: '#f1f3f5',        // Đường lưới ngang mờ tối đa để tôn đường kẻ chính
                        drawBorder: false        // Bỏ đường biên dọc thô cứng ngoài cùng bên trái
                    },
                    title: {
                        display: true,
                        text: 'Thang điểm',
                        color: '#495057',
                        font: {
                            family: "'Inter', 'Segoe UI', sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                x: {
                    ticks: {
                        color: '#353e45',
                        font: {
                            family: "'Inter', 'Segoe UI', sans-serif",
                            size: 14,
                        }
                    },
                    grid: {
                        display: false          // Ẩn hoàn toàn các đường lưới dọc (Bí quyết giúp chart chuẩn UI/UX)
                    },
                    title: {
                        display: true,
                        text: 'Thời gian',
                        color: '#495057',
                        font: {
                            family: "'Inter', 'Segoe UI', sans-serif",
                            size: 16,
                            weight: '600'
                        }
                    }
                }
            },
            
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',               // Đẩy chú thích về góc phải màn hình nhìn sang xịn mịn hơn
                    labels: {
                        boxWidth: 12,           // Thu nhỏ icon chú thích thành ô vuông nhỏ xinh
                        boxHeight: 12,
                        useBorderRadius: true,
                        borderRadius: 3,
                        color: '#495057',
                        font: {
                            family: "'Inter', 'Segoe UI', sans-serif",
                            size: 12,
                            weight: '500'
                        }
                    }
                },
                tooltip: {
                    // --- Thay đổi giao diện hộp thông tin khi di chuột vào ---
                    backgroundColor: '#1e293b', // Màu nền tối (Dark mode) thời thượng cho tooltip
                    titleColor: '#ffffff',
                    bodyColor: '#cbd5e1',
                    padding: 12,
                    borderRadius: 8,            // Bo góc tròn cho hộp thông tin
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    font: {
                        family: "'Inter', 'Segoe UI', sans-serif"
                    },
                    boxPadding: 6
                }
            }
        }
    });
}
