@extends('layouts.app')
@section('title', 'Dashboard | VeriFund')
@section('content')

<div class="dashboard">
    <div class="remaining-card">
        <div class="card-title">
            Remaining Funds:
        </div>
        <div class="remaining-value">
            ₱ {{ number_format($remaining, 2) }}
        </div>
    </div>
    <div class="latest-transactions">
        <div class="section-title">
            Latest Transactions
        </div>
        <div class="latest-list">
            <div class="latest-item">
                <div class="latest-item1">
                    <strong>Category 1</strong>
                    <p>-- amount --</p>
                </div>
                <div class="latest-itembox"></div>
            </div>
        </div>
    </div>
    <div class="pie-area">
        <div class="pie-chart">
            @if($categoryData->isEmpty())
                <p>No expense transactions found.</p>
            @else
                <canvas id="PieChart"></canvas>
            @endif
        </div>
        <div class="pie-labels-format" style="flex-direction: column">
            @foreach($categoryData as $category => $total)
                <div class="pie-labels-format" style="flex-direction: row">
                    <div class="pie-labels-block" style="background-color: var(--darkblue);"></div>
                    <div class="pie-labels-format" style="flex-direction: column; gap: 3px;">
                        <span class="pie-labels">{{ $category }}/span>
                        <small class="text-muted">{{ number_format($total, 2) }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div>
        <div class="section-title">
            <span>Activity Logs</span>
        </div>
        <div>
            
        </div>
    </div>
    <div class="total-funds">
        <div class="card-title">
            Total Funds:
        </div>
        <div class="total-value">
            ₱ {{ number_format($totalbalance, 2) }}
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('myPieChart').getContext('2d');
    
    const myPieChart = new Chart(ctx, {
        type: 'doughnut', // You can also change this to 'doughnut'
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                data: {!! json_encode($data) !!},
                backgroundColor: [
                    '#3b82f6', // Blue
                    '#ef4444', // Red
                    '#10b981', // Green
                    '#f59e0b', // Amber
                    '#8b5cf6', // Purple
                    '#ec4899'  // Pink
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>

@endsection