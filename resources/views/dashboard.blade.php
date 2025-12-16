<!DOCTYPE html>
<html>

<head>
    <title>Cloud Capacity Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .success {
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }

        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Cloud Capacity Dashboard</h2>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <canvas id="capacityChart" width="600" height="300"></canvas>

        <br>
        <a href="{{ route('download.excel') }}">
            <button>Download Excel & Send Email</button>
        </a>
    </div>

    <script>
        const data = @json($data);

        const labels = data.map(item => item.cluster_name);
        const cpuData = data.map(item => item.total_cpu);
        const memData = data.map(item => item.total_mem);

        new Chart(document.getElementById('capacityChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'CPU (Cores)', data: cpuData, backgroundColor: 'rgba(54, 162, 235, 0.5)' },
                    { label: 'Memory (GB)', data: memData, backgroundColor: 'rgba(255, 99, 132, 0.5)' }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>

</html>