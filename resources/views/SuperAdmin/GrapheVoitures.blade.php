<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réparations de Motos par Mois</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    
    <div style="width: 60%; margin: auto;">
        <canvas id="reparationsChart"></canvas>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            fetch('/chart-data')
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById('reparationsChart').getContext('2d');

                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Nombre de réparations',
                                data: data.values,
                                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                });
        });
    </script>
</body>
</html>
