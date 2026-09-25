@extends('layouts.app')

@section('title', 'Add Balance | VeriFund')

@section('content')


<div class="page-heading">

    <div>

        <h1>
            Add Balance
        </h1>

        <p>
            Record a new payment or incoming fund.
        </p>

    </div>


    <div class="heading-actions">

        <a
            href="{{ route('dashboard') }}"
            class="btn btn-light"
        >
            Back
        </a>

    </div>

</div>



<div class="form-layout">

    <div class="card form-card">


        <form
            action="#"
            method="POST"
            onsubmit="event.preventDefault(); alert('UI only — balance was not saved to a database.');"
        >

            @csrf


            {{-- PAYMENT INFORMATION --}}

            <div class="form-section">

                <div class="form-section-title">
                    Payment Information
                </div>


                <div class="form-grid">


                    {{-- AMOUNT --}}

                    <div class="form-group">

                        <label class="form-label">
                            Amount
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            id="amount"
                            placeholder="0.00"
                        >

                    </div>


                    <div class="form-group">

                        <label class="form-label">
                            Date
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                        >

                    </div>


                    <div class="form-group">

                        <label class="form-label">
                            Student / Member Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Enter full name"
                        >

                    </div>


                    <div class="form-group">

                        <label class="form-label">
                            Student / Member ID
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="e.g. 2025-00123"
                        >

                    </div>


                    <div class="form-group">

                        <label class="form-label">
                            Payment Type
                        </label>

                        <select class="form-control">

                            <option value="">
                                Select payment type
                            </option>

                            <option>
                                Membership
                            </option>

                            <option>
                                Registration
                            </option>

                            <option>
                                Event
                            </option>

                            <option>
                                Donation
                            </option>

                            <option>
                                Other
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label class="form-label">
                            Payment Method
                        </label>

                        <select class="form-control">

                            <option value="">
                                Select payment method
                            </option>

                            <option>
                                Cash
                            </option>

                            <option>
                                GCash
                            </option>

                            <option>
                                Bank Transfer
                            </option>

                            <option>
                                Other
                            </option>

                        </select>

                    </div>


                </div>

            </div>


            <div class="form-section">

                <div class="form-section-title">
                    Additional Information
                </div>


                <div class="form-group">

                    <label class="form-label">
                        Notes
                    </label>

                    <textarea
                        class="form-control"
                        placeholder="Add any additional information about this payment..."
                    ></textarea>

                    <span class="form-help">
                        Optional notes for the transaction.
                    </span>

                </div>

            </div>


            <div class="form-actions">

                <a
                    href="{{ route('dashboard') }}"
                    class="btn btn-light"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    + Add Balance
                </button>

            </div>


        </form>


    </div>



    <div class="card preview-card">


        <div class="preview-title">
            Balance Preview
        </div>


        <div class="balance-preview">

            <div class="balance-preview-label">
                Current Remaining Funds
            </div>

            <div class="balance-preview-value">
                ₱24,580.00
            </div>

        </div>


        <div class="preview-list">


            <div class="preview-row">

                <span>
                    Current Balance
                </span>

                <span>
                    ₱24,580.00
                </span>

            </div>


            <div class="preview-row">

                <span>
                    New Payment
                </span>

                <span id="previewAmount">
                    ₱0.00
                </span>

            </div>


            <div class="preview-row">

                <span>
                    Projected Balance
                </span>

                <span id="projectedBalance">
                    ₱24,580.00
                </span>

            </div>


        </div>


    </div>


</div>


<script>

const amountInput =
    document.getElementById('amount');

const previewAmount =
    document.getElementById('previewAmount');

const projectedBalance =
    document.getElementById('projectedBalance');


if (amountInput) {

    amountInput.addEventListener('input', function () {

        const amount =
            parseFloat(this.value) || 0;

        const currentBalance =
            24580;

        const projected =
            currentBalance + amount;


        previewAmount.textContent =
            '₱' +
            amount.toLocaleString('en-PH', {
                minimumFractionDigits: 2
            });


        projectedBalance.textContent =
            '₱' +
            projected.toLocaleString('en-PH', {
                minimumFractionDigits: 2
            });

    });

}

</script>


@endsection