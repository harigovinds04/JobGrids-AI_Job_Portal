@extends('layouts.AdminMaster')

@section('content')
<div class="container py-4">
    

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h5 class="fw-semibold text-dark mb-1">Applications Count</h5>
                    <p class="text-muted small mb-0">Overview of applications by current status</p>
                </div>
                <div style="height: 380px;">
                    <canvas id="applicationBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('applicationBarChart').getContext('2d');
    
    // PHP keys passed from controller
    const rawLabels = {!! json_encode($applicationsByStatus->keys()) !!};
    
    // Define exact color mappings for each expected status
    const statusColorMap = {
        'pending': {
            bg: 'rgba(255, 193, 7, 0.7)',   // Warning Yellow
            border: 'rgb(255, 193, 7)'
        },
        'review': {
            bg: 'rgba(13, 202, 240, 0.7)',  // Info Cyan
            border: 'rgb(13, 202, 240)'
        },
        'reviewed': {
            bg: 'rgba(13, 202, 240, 0.7)',  // Fallback for 'reviewed'
            border: 'rgb(13, 202, 240)'
        },
        'interview': {
            bg: 'rgba(13, 110, 253, 0.7)', // Primary Blue
            border: 'rgb(13, 110, 253)'
        },
        'accepted': {
            bg: 'rgba(25, 135, 84, 0.7)',   // Success Green
            border: 'rgb(25, 135, 84)'
        },
        'rejected': {
            bg: 'rgba(220, 53, 69, 0.7)',   // Danger Red
            border: 'rgb(220, 53, 69)'
        }
    };

    // Human-friendly label mapping for ATS stages
    const stageLabelMap = {
        'pending': 'Application Received',
        'reviewed': 'Under Review',
        'review': 'Under Review',
        'interview': 'Interview Scheduled',
        'accepted': 'Offer Extended',
        'rejected': 'Not Selected'
    };

    // Format keys for cleaner professional labels
    const formattedLabels = rawLabels.map(label => {
        const key = label.toLowerCase();
        return stageLabelMap[key] || (label.charAt(0).toUpperCase() + label.slice(1).replace('_', ' '));
    });

    // Map background and border colors dynamically to ensure correct status-color matching
    const backgroundColors = rawLabels.map(label => {
        const key = label.toLowerCase();
        return statusColorMap[key] ? statusColorMap[key].bg : 'rgba(108, 117, 125, 0.7)'; // Default Secondary Gray
    });

    const borderColors = rawLabels.map(label => {
        const key = label.toLowerCase();
        return statusColorMap[key] ? statusColorMap[key].border : 'rgb(108, 117, 125)'; // Default Secondary Gray
    });

    const applicationBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: formattedLabels,
            datasets: [{
                label: 'Total Applications',
                data: {!! json_encode($applicationsByStatus->values()) !!},
                backgroundColor: backgroundColors,
                borderColor: borderColors,
                borderWidth: 2,
                borderRadius: 8,
                hoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: false // Set to false for single dataset bar charts where bar colors represent X-axis categories
                },
                tooltip: {
                    padding: 12,
                    titleFont: {
                        size: 13
                    },
                    bodyFont: {
                        size: 13
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#6c757d',
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.06)'
                    },
                    ticks: {
                        stepSize: 1,
                        color: '#6c757d',
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });
</script>
@endsection