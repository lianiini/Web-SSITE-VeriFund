@extends('layouts.app')
@section('title', 'Dashboard | VeriFund')
@section('content')
@php
    $categoryColors = [
        'Events' => 'rgba(28, 43, 72, 1)',
        'Supplies' => 'rgb(58, 81, 127)',
        'Transportation' => 'rgb(104, 150, 193)',
        'Food' => 'rgba(166, 199, 230, 1)',
        'Others' => 'rgba(196, 216, 230, 1)'
    ];

    $categoryData = $categoryData->sortBy(function ($total, $category) use ($categoryColors) {
        return array_search($category, array_keys($categoryColors)) ?? 999;
        });
@endphp

<div class="dashboard">
    <!-- left pane -->
    <div class="split-pane1 left-dash">
        <div class="remaining-card">
            <div class="card-title">
                Remaining Funds:
            </div>
            <div class="remaining-value">
                ₱ {{ number_format($remaining, 2) }}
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
                            <small class="text-muted">₱ {{ number_format($total, 2) }}</small>
                        </div>
                    </div>
                @endforeach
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
    <!-- right pane -->
    <div class="split-pane1 right-pane">
        <div class="latest-transactions">
            <div class="section-title">
                Latest Transactions
            </div>
            <div class="latest-list">
                @foreach($transactions as $tx)
                <div class="latest-item">
                    <div class="latest-item1">
                        <strong>{{ $tx->title }}</strong>
                        <p style="color: var(--gray);font-size:10px;">{{ $tx->category }}</p>
                        @if(strtolower($tx->type) === 'expense')
                            <div class="expense" style="color: var(--red); font-weight: 700;">
                                - ₱{{ number_format($tx->amount, 2) }}
                            </div>
                        @else
                            <div class="balance" style="font-weight: 700;">
                                + ₱{{ number_format($tx->amount, 2) }}
                            </div>
                        @endif
                    </div>
                    <div class="latest-itembox">
                        @switch($tx->category)
                            @case('Food')
                                <i class="fi fi-sr-hamburger-soda"></i>
                                @break
                            @case('Events')
                                <i class="fi fi-sr-calendar-star"></i>
                                @break
                            @case('Supplies')
                                <i class="fi fi-sr-box-open-full"></i>
                                @break
                            @case('Transportation')
                                <i class="fi fi-sr-bus-alt"></i>
                                @break
                            @case('Membership Fee')
                                <i class="fi fi-sr-coins"></i>
                                @break
                            @case('Event Profit')
                                <i class="fi fi-sr-piggy-bank"></i>
                                @break
                            @case('Donation')
                                <i class="fi fi-sr-hand-holding-heart"></i>
                                @break
                            @default
                                <i class="fi fi-sr-circle-ellipsis"></i>
                        @endswitch
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div style="height:47vh;margin: 0 7px 7px 0;">
            <div class="section-title" style="margin: 10px 0 10px 0;">
                <span>Activity Logs</span>
            </div>
            <div class="neo-table-wrapper">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Date</th>
                            <th>Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs ?? [] as $log)
                            @php
                                $badgeStyle = match(strtolower($log->action)) {
                                    'update' => 'background-color: var(--mediumblue); color: #fff;',
                                    'delete' => 'background-color: var(--red); color: #fff;',
                                    default  => '',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ $log->user->position }}: {{ str($log->user->name)->before(' ') }}</strong></td>
                                <td><span class="neo-badge" style="{{ $badgeStyle }}">{{ $log->action }}</span></td>
                                <td><strong>{{ $log->updated_at }}</strong></td>
                                <td><span>{{ $log->details }}</span></td>
                                
                                @if($log->transaction)
                                    <td><a href="{{ route('records.show', $log->transaction_id) }}" class="neo-btn">View</a></td>
                                @else
                                    <td><span class="neo-badge" style="background-color: var(--red); color: #fff;">deleted</span></td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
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