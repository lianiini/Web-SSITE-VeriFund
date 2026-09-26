@extends('layouts.app')
@section('title', 'Dashboard | VeriFund')
@section('content')

<div class="dashboard">
    <div class="remaining-card">
        <div class="card-title">
            Remaining Funds:
        </div>
        <div class="remaining-value">
            ₱ 40,000.00
        </div>
    </div>
    <div class="latest-transactions">
        <div class="section-title">
            Latest Transactions
        </div>
        <div class="latest-list">
            <div class="latest-item">
                <strong>Category 1</strong>
                <p>-- amount --</p>
            </div>
            <div class="latest-item">
                <strong>Category 2</strong>
                <p>-- amount --</p>
            </div>
            <div class="latest-item">
                <strong>Category 3</strong>
                <p>-- amount --</p>
            </div>
            <div class="latest-item">
                <strong>Category 4</strong>
                <p>-- amount --</p>
            </div>
            <div class="latest-item">
                <strong>Category 4</strong>
                <p>-- amount --</p>
            </div>
        </div>
    </div>
    <div class="pie-area">
        <div class="pie-chart"></div>
        <div class="pie-labels-format" style="flex-direction: column">
            <div class="pie-labels-format" style="flex-direction: row">
                <div class="pie-labels-block" style="background-color: var(--dark-teal-2);"></div>
                <div class="pie-labels-format" style="flex-direction: column; gap: 3px;">
                    <span class="pie-labels">Category 1</span>
                    <small class="text-muted">Amount</small>
                </div>
            </div>
            <div class="pie-labels-format" style="flex-direction: row">
                <div class="pie-labels-block" style="background-color: #5b9bd5;"></div>
                <div class="pie-labels-format" style="flex-direction: column; gap: 3px;">
                    <span class="pie-labels">Category 2</span>
                    <small class="text-muted">Amount</small>
                </div>
            </div>
            <div class="pie-labels-format" style="flex-direction: row">
                <div class="pie-labels-block" style="background-color: #1f4e79;"></div>
                <div class="pie-labels-format" style="flex-direction: column; gap: 3px;">
                    <span class="pie-labels">Category 3</span>
                    <small class="text-muted">Amount</small>
                </div>
            </div>
            <div class="pie-labels-format" style="flex-direction: row">
                <div class="pie-labels-block" style="background-color: #0f385f;"></div>
                <div class="pie-labels-format" style="flex-direction: column; gap: 3px;">
                    <span class="pie-labels">Category 4</span>
                    <small class="text-muted">Amount</small>
                </div>
            </div>
        </div>
    </div>
    <div></div>
    <div class="total-funds">
        <div class="card-title">
            Total Funds:
        </div>
        <div class="total-value">
            ₱ 60,000.00
        </div>
    </div>
</div>

@endsection