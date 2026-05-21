const maDeThiInput = document.getElementById('ma-de-thi');
if(maDeThiInput){
    const maDeThi = maDeThiInput.value;
    const bieuDoChuyenDe = document.getElementById('stat-chuyen-de').getContext('2d');
    if(bieuDoChuyenDe){
        fetch(WEB_ROOT + "/giaovien/dethi/thongkechuyende/" + maDeThi)
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                const chartThongKeChuyenDe = new Chart(bieuDoChuyenDe, {
                    type: 'bar', // Loại biểu đồ: 'bar' (cột), 'line' (đường), 'pie' (tròn)...
                    data: {
                        labels: data.labels, // Trục hoành (X)
                        datasets: [{
                            label: 'Số câu', // Nhãn của chuỗi dữ liệu
                            data: data.count, // Dữ liệu tương ứng với từng tháng
                            backgroundColor: 'rgba(144, 238, 144, 0.4)',
                            borderColor: 'rgba(46, 139, 87, 1)',
                            borderWidth: 1 // Độ dày đường viền cột
                        }]
                    },
                    options: {
                        responsive: true, //thay đổi kích thước phù hợp
                        indexAxis: 'y', //hiển thị thành biểu đồ ngang
                        elements: {
                            bar: {
                                borderRadius: 8, // Bo tròn góc cột (đặc trưng của thiết kế hiện đại)
                                borderSkipped: false
                            }
                        },
                        plugins: {
                            legend: {
                                display: false // Ẩn chú thích nếu chỉ có 1 bộ dữ liệu
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                grid: {
                                    display: false // Ẩn đường lưới dọc
                                },
                                ticks: {
                                    display: false // Ẩn các số chỉ số ở trục X cho gọn
                                }
                            },
                            y: {
                                ticks: {
                                    font: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    color: '#333'
                                }
                            }
                        }
                    }
                });
            }
        })
    }
    const bieuDoDoKho = document.getElementById('stat-do-kho').getContext('2d');
    if(bieuDoDoKho){
        fetch(WEB_ROOT + "/giaovien/dethi/thongkedokho/" + maDeThi)
        .then(response=>response.json())
        .then(data=>{
            console.log(data);
            if(data.status){
                const chartThongKeChuyenDe = new Chart(bieuDoDoKho, {
                    type: 'bar', // Loại biểu đồ: 'bar' (cột), 'line' (đường), 'pie' (tròn)...
                    data: {
                        labels: data.labels, // Trục hoành (X)
                        datasets: [{
                            label: 'Số câu', // Nhãn của chuỗi dữ liệu
                            data: data.count, // Dữ liệu tương ứng với từng tháng
                            backgroundColor: [
                            'rgba(54, 162, 235, 0.4)',
                            'rgba(75, 192, 192, 0.4)',
                            'rgba(255, 206, 86, 0.4)',
                            'rgba(255, 99, 132, 0.4)',
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(255, 99, 132, 1)',
                        ],
                            borderWidth: 1 // Độ dày đường viền cột
                        }]
                    },
                    options: {
                        responsive: true, //thay đổi kích thước phù hợp
                        elements: {
                            bar: {
                                borderRadius: 8, // Bo tròn góc cột (đặc trưng của thiết kế hiện đại)
                                borderSkipped: false
                            }
                        },
                        plugins: {
                            legend: {
                                display: false // Ẩn chú thích nếu chỉ có 1 bộ dữ liệu
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    font: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    color: '#333'
                                }
                                
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    display: false // Ẩn đường lưới dọc
                                },
                                ticks: {
                                    display: false // Ẩn các số chỉ số ở trục X cho gọn
                                }
                            }
                        }
                    }
                });
            }
        })
    }
}
