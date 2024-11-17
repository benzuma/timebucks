<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class=" min-h-screen bg-green-500">

    <div x-data="{
        data: @js($data),
        selectedClearanceSpeed: {},
        countdown: 0,
        stages: @js($data['user']->withdrawTracking->stages_data),
        diskUsage: 0,
        chart: null,
        init() {
            this.countdown = parseInt(this.data.countdownSeconds); // Corrected reference
            this.diskUsage = ((this.data.totalExpectedTime - this.countdown) * 100) / this.data.totalExpectedTime // Format to 2 decimals
            this.initChart();
            this.startCountdown();
            this.startStagesCountdown();
        },
    
        startStagesCountdown() {
            let activeStageIndex = null;
    
            // Find the first stage that is not completed
            for (let x = 0; x < this.stages.length; x++) {
                if (this.stages[x].remainingSeconds > 0) {
                    activeStageIndex = x;
                    break;
                }
            }
    
            if (activeStageIndex !== null) {
                const countdownInterval = setInterval(() => {
                    if (this.stages[activeStageIndex].remainingSeconds > 0) {
                        // Decrease remaining seconds for the current active stage
                        this.stages[activeStageIndex].remainingSeconds--;
    
                        // Update percentage based on the remaining time
                        const stage = this.stages[activeStageIndex];
                        stage.percentage = ((stage.totalSeconds - stage.remainingSeconds) / stage.totalSeconds) * 100;
                        stage.percentage = parseFloat(stage.percentage).toFixed(2); // Limit to 2 decimal places
                    } else {
                        // Stage completed, move to the next stage
                        this.stages[activeStageIndex].completed = true;
    
                        // Check if there are more stages to process
                        const nextStageIndex = this.stages.findIndex((stage, index) => !stage.completed && stage.remainingSeconds > 0);
    
                        if (nextStageIndex !== -1) {
                            // Start countdown for the next stage
                            activeStageIndex = nextStageIndex;
                        } else {
                            // All stages completed, clear the interval
                            clearInterval(countdownInterval);
                        }
                    }
                }, 1000); // Update every second
            }
        },
        startCountdown() {
            const countdownInterval = setInterval(() => {
                if (this.countdown > 0) {
                    this.countdown--; // Decrease countdown by 1 every second
                    // Update disk usage and ensure it is formatted to 2 decimals
                    this.diskUsage = ((this.data.totalExpectedTime - this.countdown) * 100) / this.data.totalExpectedTime // Format to 2 decimals
    
                    this.diskUsage = parseFloat(this.diskUsage).toFixed(2); // Format to 2 decimals
                    this.updateChart(); // Update the chart with new disk usage
                } else {
                    clearInterval(countdownInterval); // Stop the countdown when it reaches 0
                }
            }, 1000);
        },
        initChart() {
            var options = {
                series: [
                    0,
                    100, // Cleared errors
                ],
                chart: {
                    type: 'pie',
                },
                stroke: {
                    colors: ['#fff'] // Border color for the segments (white)
                },
                fill: {
                    opacity: 0.9 // Fill opacity of the segments
                },
                colors: ['#33FF57', '#fa2314'], // Custom colors for the pie chart segments
                labels: ['Remaining disk', 'Used disk space'], // Labels for each section
                responsive: [{
                    options: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }],
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return parseFloat(val).toFixed(2); // Format tooltip values to 2 decimals
                        }
                    }
                }
            };
            this.chart = new ApexCharts(document.querySelector('#chart'), options);
            this.chart.render();
        },
    
        updateChart() {
            if (this.chart) {
                this.chart.updateOptions({
                    series: [
                        this.data.totalExpectedTime ? 100 - parseFloat(this.diskUsage) : 0,
                        this.data.totalExpectedTime ? parseFloat(this.diskUsage) : 100,
                    ]
                });
            }
        }
    }">
        <!-- Countdown Display -->

        <!-- Pie Chart -->
        <div id="chart"></div>
    </div>



</body>
<script src="{{ asset('js/apexcharts.js') }}"></script>


</html>
