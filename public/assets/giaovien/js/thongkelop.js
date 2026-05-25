const maLopInput = document.getElementById('ma-lop');
if(maLopInput){
    const maLop = maLopInput.value;
    const bieuDoDiemTB = document.getElementById('line-chart-diem-trung-binh').getContext('2d');
    if(bieuDoDiemTB){
        fetch(WEB_ROOT + "/giaovien/lophoc/layDiemTrungBinhQuaCacLanLamDe/" + maLop)
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                // Khởi tạo biểu đồ đường
                const gradient = bieuDoDiemTB.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(13, 110, 253, 0.25)');  // Đậm ở trên cùng
                gradient.addColorStop(1, 'rgba(13, 110, 253, 0.00)');  // Mờ dần về 0 khi xuống đáy

                new Chart(bieuDoDiemTB, {
                    type: 'line', 
                    data: {
                        labels: data.labels_de_thi, 
                        datasets: [{
                            label: 'Điểm trung bình lớp (Lần làm đầu tiên)',
                            data: data.labels_diem_tb, 
                            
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
                                    text: 'Danh sách bài kiểm tra',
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
            }else{

            }
        });
    }

    const bieuDoDuongDiemTBHocVien = document.getElementById('bar-chart-diem-trung-binh-hoc-vien').getContext('2d');
    if(bieuDoDuongDiemTBHocVien){
        fetch(WEB_ROOT + "/giaovien/lophoc/layDiemTrungBinhCacLanLamDeCuaHocVien/" + maLop)
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                new Chart(bieuDoDuongDiemTBHocVien, {
                    type: 'bar', 
                    data: {
                        labels: data.labels_hoc_vien, // Trục Y bây giờ sẽ hiển thị Tên Học Viên (Đã xếp giảm dần)
                        datasets: [{
                            label: 'Điểm trung bình tích lũy',
                            data: data.labels_diem_tb, // Chiều dài cột thể hiện Điểm số
                            
                            // --- Phối màu Gradient/Hiện đại ---
                            backgroundColor: 'rgba(255, 195, 91, 0.85)', // 
                            hoverBackgroundColor: '#ffa200',
                            
                            // --- Tinh chỉnh hình dáng cột ---
                            borderRadius: 6,           // Bo góc tròn ở đầu thanh biểu đồ
                            borderSkipped: false,
                            barThickness: 18,          // Độ dày vừa vặn của thanh, không bị béo thô
                        }]
                    },
                    options: {
                        indexAxis: 'y',               // CHÌA KHÓA: Chuyển biểu đồ thành cột NGANG
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {                      // Lúc này trục X là trục chứa thang điểm (0 -> 10)
                                min: 0,
                                max: 10,
                                ticks: {
                                    stepSize: 2,
                                    color: '#6c757d',
                                    font: { family: "'Inter', 'Segoe UI', sans-serif", size: 11 }
                                },
                                grid: {
                                    color: '#f1f3f5', // Đường lưới dọc mờ nhẹ để căn điểm
                                    drawBorder: false
                                }
                            },
                            y: {                      // Trục Y là trục chứa danh sách tên học viên
                                grid: {
                                    display: false    // Ẩn hoàn toàn các đường lưới ngang để biểu đồ thông thoáng
                                },
                                ticks: {
                                    color: '#343a40', // Màu chữ tên học viên rõ ràng, đậm nét hơn
                                    font: { 
                                        family: "'Inter', 'Segoe UI', sans-serif", 
                                        size: 12,
                                        weight: '500' // Chữ hơi đậm tạo cảm giác giống một bảng xếp hạng danh dự
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false        // Không cần hiện chú thích rườm rà vì tiêu đề đã rõ ràng
                            },
                            tooltip: {
                                backgroundColor: '#1e293b', // Tooltip phong cách Dark mode cao cấp
                                padding: 10,
                                borderRadius: 8,
                                titleFont: { family: "'Inter', sans-serif", size: 13 },
                                bodyFont: { family: "'Inter', sans-serif", size: 12 },
                                callbacks: {
                                    label: function(context) {
                                        // Làm tròn hiển thị điểm về 2 chữ số thập phân khi hover chuột (ví dụ: 6.52)
                                        return ` Điểm tích lũy: ${context.parsed.x.toFixed(2)} / 10`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        })

    }
    const bieuDoRadarTyLeDungChuyenDe = document.getElementById('radar-chart-chuyen-de').getContext('2d');
    if(bieuDoRadarTyLeDungChuyenDe){
        fetch(WEB_ROOT + "/giaovien/lophoc/layTyLeDungChuyenDe/" + maLop)
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                new Chart(bieuDoRadarTyLeDungChuyenDe, {
                    type: 'radar',
                    data:{
                        labels: data.labels_chuyen_de,
                        datasets: [{
                            label: 'Tỷ lệ đúng các chuyên đề',
                            data: data.labels_ty_le_dung,
                            // --- Thiết kế đường viền & Màu nền mạng nhện ---
                            borderColor: '#06b6d4',          // Màu xanh Cyan thời thượng, tạo cảm giác công nghệ
                            backgroundColor: 'rgba(6, 182, 212, 0.15)', // Màu phủ bên trong trong suốt nhẹ nhàng
                            borderWidth: 2.5,
                            tension: 0.1,                    // Độ uốn nhẹ ở các góc nối
                            
                            // --- Cấu hình điểm nút ---
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#06b6d4',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    }, 
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            r: { // 'r' là trục vòng tròn (Radial/Radar Scale)
                                min: 0,
                                max: 100, // Khóa cứng tỷ lệ từ 0 đến 100
                                ticks: {
                                    stepSize: 20,
                                    display: true,       // Hiển thị các vòng điểm 2, 4, 6, 8, 10
                                    color: '#94a3b8',    // Màu số điểm mờ gọn gàng
                                    font: { size: 10 },
                                    backdropColor: 'transparent' // Ẩn cái hộp nền trắng bọc quanh số điểm
                                },
                                grid: {
                                    color: '#e2e8f0'     // Các đường lưới vòng nhện màu xám rất nhạt
                                },
                                angleLines: {
                                    color: '#e2e8f0'     // Các đường trục chéo xuất phát từ tâm ra các góc
                                },
                                pointLabels: {           // Cấu hình nhãn chữ tên Chuyên đề ở các góc
                                    color: '#1e293b',    // Màu chữ đậm đà, rõ ràng
                                    font: {
                                        family: "'Inter', 'Segoe UI', sans-serif",
                                        size: 12,
                                        weight: '600'    // Chữ hơi đậm để dễ đọc
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    boxWidth: 12,
                                    boxHeight: 12,
                                    useBorderRadius: true,
                                    borderRadius: 6
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                padding: 12,
                                borderRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        return ` Tỷ lệ đúng: ${context.formattedValue}%`;
                                    }
                                }
                            }
                        }
                    }
                });
                
            }
        })

    }
}
