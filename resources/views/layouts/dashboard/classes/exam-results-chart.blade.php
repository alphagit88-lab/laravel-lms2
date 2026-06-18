@if(Auth::user()->isStudent)

<div class="container">
    <h2 class="text-center">Exam Results</h2>
    
    <canvas id="examResultsChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let examResults = @json($examResults);

        let labels = examResults.map(result => `Term ${result.term} (${result.year})`);
        let data = examResults.map(result => result.marks);

        let ctx = document.getElementById('examResultsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Exam Marks',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    });
</script>

@endif