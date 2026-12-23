/**
 * Chart.js Analytics Helpers
 * Vẽ Biểu đồ Radar 4 Kỹ năng (Học viên) & Biểu đồ Cột Tỷ lệ lỗi sai (Giáo viên)
 */

const ChartAnalytics = {
    /**
     * Biểu đồ Radar 4 Kỹ năng cho Học viên
     */
    renderRadarChart(canvasId, skillLabels, scoreData) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return;

        return new Chart(ctx, {
            type: 'radar',
            data: {
                labels: skillLabels,
                datasets: [{
                    label: 'Tỷ lệ chính xác (%)',
                    data: scoreData,
                    backgroundColor: 'rgba(86, 36, 208, 0.18)',
                    borderColor: '#5624d0',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#5624d0',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointHoverBackgroundColor: '#FFFFFF',
                    pointHoverBorderColor: '#5624d0',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    r: {
                        angleLines: { color: '#d1d7dc' },
                        grid: { color: '#e4e8eb' },
                        pointLabels: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 13, weight: '700' },
                            color: '#1c1d1f'
                        },
                        suggestedMin: 0,
                        suggestedMax: 100,
                        ticks: {
                            stepSize: 20,
                            backdropColor: 'transparent',
                            color: '#6a6f73',
                            font: { size: 10 }
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1c1d1f',
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                return ` Độ chính xác: ${context.raw}%`;
                            }
                        }
                    }
                }
            }
        });
    },

    /**
     * Biểu đồ Cột Thống kê Điểm yếu 4 Kỹ năng cho Giảng viên
     */
    renderSkillErrorBarChart(canvasId, labels, errorRates) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return;

        const backgroundColors = errorRates.map(rate => {
            if (rate >= 50) return 'rgba(225, 29, 72, 0.16)';
            if (rate >= 25) return 'rgba(229, 152, 25, 0.18)';
            return 'rgba(86, 36, 208, 0.14)';
        });

        const borderColors = errorRates.map(rate => {
            if (rate >= 50) return '#e11d48';
            if (rate >= 25) return '#b4690e';
            return '#5624d0';
        });

        return new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Tỷ lệ làm sai (%)',
                    data: errorRates,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 1.5,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            callback: function(value) { return value + '%'; },
                            color: '#6B7C96'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#223344',
                            font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600' }
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#223344',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return ` Tỷ lệ học sinh sai: ${context.raw}%`;
                            }
                        }
                    }
                }
            }
        });
    }
};
