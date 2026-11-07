@extends('layouts.app')
@section('title', 'Dashboard | VeriFund')
@section('content')
@php
    $categoryColors = [
        'Events' => 'rgba(28, 43, 72, 1)',
        'Supplies' => 'rgb(45, 61, 93)',
        'Equipment' => 'rgb(58, 81, 127)',
        'Transportation' => 'rgb(104, 150, 193)',
        'Print' => 'rgba(142, 177, 209, 1)',
        'Food' => 'rgba(166, 199, 230, 1)',
        'Others' => 'rgba(196, 216, 230, 1)'
    ];

    $categoryData = $categoryData->sortBy(function ($total, $category) use ($categoryColors) {
        return array_search($category, array_keys($categoryColors)) ?? 999;
        });
@endphp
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
            @foreach($transactions as $tx)
            <div class="latest-item">
                <div class="latest-item1">
                    <strong>{{ $tx->category }}</strong>
                    <div class="{{ strtolower($tx->type) === 'balance' ? 'balance' : 'expense' }}">
                        {{ strtolower($tx->type) === 'balance' ? '+ ₱' : '- ₱' }}{{ number_format($tx->amount, 2) }}
                    </div>
                </div>
                <div class="latest-itembox"></div>
            </div>
            @endforeach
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
                    <div class="pie-labels-block" style="background-color: {{ $categoryColors[$category] ?? '#9CA3AF' }};"></div>
                    <div class="pie-labels-format" style="flex-direction: column; gap: 3px;">
                        <span class="pie-labels">{{ $category }}</span>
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
            <span class="total-value">₱ {{ number_format($totalbalance, 2) }}</span>
            <span>Total Accumulated Inflows</span>
    </div>
</div>

<script>
    const ctx = document.getElementById('PieChart').getContext('2d');
    const myPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryData->keys()) !!},
            datasets: [{
                data: {!! json_encode($categoryData->values()) !!},
                backgroundColor: {!! json_encode(
                    $categoryData->keys()->map(
                        fn($category) => $categoryColors[$category] ?? '#9CA3AF'
                    )->values()
                ) !!},
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            radius: '101%',
            layout: {
                padding: 0
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        },

        // INNER BLACK BORDER
        plugins: [{
            id: 'innerBorder',
            afterDraw(chart) {
                const meta = chart.getDatasetMeta(0);

                if (!meta.data.length) return;

                const arc = meta.data[0];

                const ctx = chart.ctx;

                ctx.save();
                ctx.beginPath();

                ctx.arc(
                    arc.x,
                    arc.y,
                    arc.innerRadius,
                    0,
                    Math.PI * 2
                );

                ctx.lineWidth = 5;
                ctx.strokeStyle = '#000000';
                ctx.stroke();

                ctx.restore();
            }
        }]
    });

</script>

@endsection