<!-- =========================
DASHBOARD
========================= -->

<section class="dashboard-page">

    <div class="container">

        <!-- TITLE -->

        <div class="dashboard-header">

            <h1>
                Dashboard học tập
            </h1>

            <p>
                Theo dõi tiến độ và kết quả luyện thi của bạn
            </p>

        </div>

        <!-- CARD -->

        <div class="dashboard-cards">

            <!-- CARD -->

            <div class="dashboard-card">

                <div class="card-icon blue">

                    <i class="fa-solid fa-file-lines"></i>

                </div>

                <div class="card-content">

                    <h3>
                        <?= $tongDeDaLam['TongDe'] ?? 0 ?>
                    </h3>

                    <span>
                        Đề đã làm
                    </span>

                </div>

            </div>

            <!-- CARD -->

            <div class="dashboard-card">

                <div class="card-icon green">

                    <i class="fa-solid fa-chart-line"></i>

                </div>

                <div class="card-content">

                    <h3>
                        <?= $diemTrungBinh['DiemTB'] ?? 0 ?>
                    </h3>

                    <span>
                        Điểm trung bình
                    </span>

                </div>

            </div>

            <!-- CARD -->

            <div class="dashboard-card">

                <div class="card-icon yellow">

                    <i class="fa-solid fa-trophy"></i>

                </div>

                <div class="card-content">

                    <h3>
                        <?= $diemCaoNhat['DiemCaoNhat'] ?? 0 ?>
                    </h3>

                    <span>
                        Điểm cao nhất
                    </span>

                </div>

            </div>

        </div>

        <!-- CHART -->

        <div class="dashboard-chart-grid">

            <!-- LINE -->

            <div class="chart-card">

                <h3>
                    Biểu đồ tiến độ điểm số
                </h3>

                <canvas id="lineChart"></canvas>

            </div>

            <!-- BAR CHART -->

            <div class="chart-card">

                <h3>
                    Điểm trung bình theo môn
                </h3>

                <canvas id="barChart"></canvas>

            </div>

            <!-- DOUGHNUT -->

            <div class="chart-card">

                <h3>
                    Tỉ lệ đúng / sai
                </h3>

                <canvas id="doughnutChart"></canvas>

            </div>

        </div>

    </div>

</section>



























































<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    /* =========================
DATA
========================= */

    const lineLabels = [

        <?php foreach ($lanThiGanNhat as $item): ?>

            "<?= $item['NgayThi'] ?>",

        <?php endforeach; ?>

    ];

    const lineData = [

        <?php foreach ($lanThiGanNhat as $item): ?>

            <?= $item['Tongdiem'] ?>,

        <?php endforeach; ?>

    ];

    const radarLabels = [

        <?php foreach ($thongKeTheoMonHoc as $item): ?>

            "<?= $item['Tenmonhoc'] ?>",

        <?php endforeach; ?>

    ];

    const radarData = [

        <?php foreach ($thongKeTheoMonHoc as $item): ?>

            <?= $item['DiemTB'] ?>,

        <?php endforeach; ?>

    ];

    const dungSaiData = {

        dung: <?= $tongCauDung ?? 0 ?>,

        sai: <?= $tongCauSai ?? 0 ?>

    };
    /* =========================
    LINE CHART
    ========================= */

    new Chart(
        document.getElementById('lineChart'), {

            type: 'line',

            data: {

                labels: lineLabels,

                datasets: [{

                    label: 'Điểm số',

                    data: lineData,

                    borderColor: '#38bdf8',

                    backgroundColor: 'rgba(56,189,248,0.2)',

                    pointBackgroundColor: '#38bdf8',

                    pointRadius: 5,

                    borderWidth: 3,

                    tension: 0.4,

                    fill: true

                }]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        labels: {

                            color: '#fff'
                        }
                    }
                },

                scales: {

                    x: {

                        ticks: {

                            color: '#cbd5e1'
                        },

                        grid: {

                            color: 'rgba(255,255,255,0.05)'
                        }
                    },

                    y: {

                        beginAtZero: true,

                        max: 10,

                        ticks: {

                            color: '#cbd5e1'
                        },

                        grid: {

                            color: 'rgba(255,255,255,0.05)'
                        }
                    }
                }
            }
        }
    );

    /* =========================
    BAR CHART
    ========================= */

    new Chart(
        document.getElementById('barChart'), {

            type: 'bar',

            data: {

                labels: radarLabels,

                datasets: [{

                    label: 'Điểm trung bình',

                    data: radarData,

                    backgroundColor: [

                        '#38bdf8',
                        '#22c55e',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6'
                    ],

                    borderRadius: 12
                }]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        labels: {

                            color: '#fff'
                        }
                    }
                },

                scales: {

                    x: {

                        ticks: {

                            color: '#fff'
                        },

                        grid: {

                            color: 'rgba(255,255,255,0.05)'
                        }
                    },

                    y: {

                        beginAtZero: true,

                        max: 10,

                        ticks: {

                            color: '#fff'
                        },

                        grid: {

                            color: 'rgba(255,255,255,0.05)'
                        }
                    }
                }
            }
        }
    );

    /* =========================
    DOUGHNUT CHART
    ========================= */

    new Chart(
        document.getElementById('doughnutChart'), {

            type: 'doughnut',

            data: {

                labels: [

                    'Đúng',
                    'Sai'
                ],

                datasets: [{

                    data: [

                        dungSaiData.dung,
                        dungSaiData.sai
                    ],

                    backgroundColor: [

                        '#22c55e',
                        '#ef4444'
                    ],

                    borderWidth: 0
                }]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        labels: {

                            color: '#fff'
                        }
                    }
                }
            }
        }
    );
</script>