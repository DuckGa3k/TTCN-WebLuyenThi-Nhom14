/* =========================
LINE CHART
========================= */

new Chart(
    document.getElementById('lineChart'),
    {

        type: 'line',

        data: {

            labels: lineLabels,

            datasets: [{

                label: 'Điểm số',

                data: lineData,

                borderColor: '#38bdf8',

                backgroundColor:
                    'rgba(56,189,248,0.2)',

                pointBackgroundColor:
                    '#38bdf8',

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

                        color:
                        'rgba(255,255,255,0.05)'
                    }
                },

                y: {

                    beginAtZero: true,

                    max: 10,

                    ticks: {

                        color: '#cbd5e1'
                    },

                    grid: {

                        color:
                        'rgba(255,255,255,0.05)'
                    }
                }
            }
        }
    }
);

/* =========================
RADAR CHART
========================= */

new Chart(
    document.getElementById('radarChart'),
    {

        type: 'radar',

        data: {

            labels: radarLabels,

            datasets: [{

                label: 'Điểm trung bình',

                data: radarData,

                borderColor: '#22c55e',

                backgroundColor:
                    'rgba(34,197,94,0.2)',

                pointBackgroundColor:
                    '#22c55e',

                borderWidth: 2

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

                r: {

                    beginAtZero: true,

                    max: 10,

                    ticks: {

                        color: '#cbd5e1',

                        backdropColor: 'transparent'
                    },

                    grid: {

                        color:
                        'rgba(255,255,255,0.08)'
                    },

                    angleLines: {

                        color:
                        'rgba(255,255,255,0.08)'
                    },

                    pointLabels: {

                        color: '#fff',

                        font: {

                            size: 14
                        }
                    }
                }
            }
        }
    }
);