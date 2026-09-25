@extends('layouts.app')

@section('title', 'Dashboard | VeriFund')

@section('content')

<div class="dashboard">

    <div class="remaining-card">

        <div class="card-title">
            Remaining Funds
        </div>

        <div class="fund-line"></div>

        <div class="remaining-value">
            ₱24,580.00
        </div>

    </div>


    <div class="latest-transactions">

        <div class="section-title">
            Latest Transactions
        </div>

        <div class="latest-list">

            <div class="latest-item">

                <span></span>

                <strong>
                    ₱2,000
                </strong>

            </div>


            <div class="latest-item">

                <span></span>

                <strong>
                    ₱850
                </strong>

            </div>


            <div class="latest-item">

                <span></span>

                <strong>
                    ₱1,500
                </strong>

            </div>

        </div>

    </div>


    <div class="pie-area">

        <div class="pie-chart">

            <div class="pie-center">
                PIE CHART
            </div>

        </div>

    </div>


    <div class="transaction-records">

        <div class="section-title">
            Transaction Records
        </div>

        <div class="records-box">

            <div class="record-header">

                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>

            </div>


            <div class="record-lines">

                @for ($i = 0; $i < 6; $i++)

                    <div class="record-row">

                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>

                    </div>

                @endfor

            </div>

        </div>

    </div>


    <div class="total-funds">

        <div class="card-title">
            Total Funds
        </div>

        <div class="fund-line"></div>

        <div class="total-value">
            ₱35,000.00
        </div>

    </div>

</div>

@endsection