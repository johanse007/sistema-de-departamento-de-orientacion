let miGraficaLineal; 

window.onload = function() {
    // --- GRÁFICA 1: TORTA --- // 
const ctx = document.getElementById('myChart');
if (ctx) {
    const datosTorta = [40, 15, 52, 8];
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Orientadores', 'Cordinadores', 'Especialistas', 'Estudiantes ND'],
            datasets: [{
                data: datosTorta,
                backgroundColor: ['#738af1', '#5351d6', '#3f2cae', '#3b1280'],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 25,
                borderRadius: 8,
                spacing: 2
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20,
                        font: { size: 14 }
                    }
                },
                tooltip: {
                    backgroundColor: '#000000',
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: true
                }
            },
            // Animación de entrada estilo: giro
            animation: {
                animateRotate: true,
                animateScale: true
            }
        }
    });
}

    // GRÁFICA 2: LÍNEA //
    const ctx2 = document.getElementById('chartTiempo');
    if (ctx2) {
        const canvasContext = ctx2.getContext('2d');
        
        const gradDocente = canvasContext.createLinearGradient(0, 0, 0, 400);
        gradDocente.addColorStop(0, '#841aab7b');
        gradDocente.addColorStop(1, '#00000000');

        const gradUsuario = canvasContext.createLinearGradient(0, 0, 0, 400);
        gradUsuario.addColorStop(0, '#3048b290');
        gradUsuario.addColorStop(1, '#00000000');

        miGraficaLineal = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Oct', 'Nov', 'Dic'],
                datasets: [
                    {
                        label: 'cordinadores(admin)',
                        data: [50, 80, 60, 120, 300, 400, 40, 30, 120, 40, 300],
                        borderColor: '#b82deb',
                        backgroundColor: gradDocente,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#fff',
                        pointBorderWidth: 2
                    },
                    {
                        label: 'Usuarios',
                        data: [100, 200, 150, 300, 250, 500, 120, 300, 80, 50, 400],
                        borderColor: '#5171ff',
                        backgroundColor: gradUsuario,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#fff',
                        pointBorderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    title: { display: true, text: 'Uso del Sistema (Vista Anual)' },
                    legend: {
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' } 
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
};

function actualizarEscala(escala, elemento) {
    if (!miGraficaLineal) return;

    if (elemento) {
        document.querySelectorAll('.btn-filtro').forEach(btn => btn.classList.remove('active'));
        elemento.classList.add('active');
    }

    if (escala === 'año') {
        miGraficaLineal.data.labels = ['2023', '2024', '2025', '2026'];
        miGraficaLineal.data.datasets[0].data = [1000, 2500, 4000, 5200];
        miGraficaLineal.data.datasets[1].data = [1500, 3000, 4500, 6000];
        miGraficaLineal.options.plugins.title.text = 'Uso del Sistema (Vista Anual Histórica)';

    }else if (escala === 'año_completo') {
        miGraficaLineal.data.labels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        miGraficaLineal.data.datasets[0].data = [50, 80, 60, 120, 300, 400, 450, 380, 420, 350, 480, 500];
        miGraficaLineal.data.datasets[1].data = [100, 200, 150, 300, 250, 500, 550, 480, 520, 450, 580, 600];
        miGraficaLineal.options.plugins.title.text = 'Uso del Sistema (vista mensuales)';
        


    } else if (escala === 'mes') {
        miGraficaLineal.data.labels = ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'];
        miGraficaLineal.data.datasets[0].data = [100, 150, 120, 200];
        miGraficaLineal.data.datasets[1].data = [200, 250, 180, 300];
        miGraficaLineal.options.plugins.title.text = 'Uso del Sistema (Vista Mensual)';

    } else if (escala === 'semana') {
        miGraficaLineal.data.labels = ['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'];
        miGraficaLineal.data.datasets[0].data = [10, 25, 15, 30, 45, 12, 5];
        miGraficaLineal.data.datasets[1].data = [20, 40, 25, 50, 70, 20, 10];
        miGraficaLineal.options.plugins.title.text = 'Uso del Sistema (Vista Semanal)';
    }

    miGraficaLineal.update();
}