@extends('layouts.app')

@section('title', 'Add Expense | VeriFund')

@section('content')


<div class="page-heading">

    <div>

        <h1>
            Add Expense
        </h1>

        <p>
            Record an organization expense or outgoing transaction.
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
            enctype="multipart/form-data"
            onsubmit="event.preventDefault(); alert('UI only — expense was not saved to a database.');"
        >

            @csrf

            <div class="form-section">

                <div class="form-section-title">
                    Expense Information
                </div>


                <div class="form-grid">


                    <div class="form-group">

                        <label class="form-label">
                            Amount
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            placeholder="0.00"
                            id="expenseAmount"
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


                    <div class="form-group full">

                        <label class="form-label">
                            Description
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="What was this expense for?"
                        >

                    </div>


                    <div class="form-group">

                        <label class="form-label">
                            Expense Category
                        </label>

                        <select class="form-control">

                            <option value="">
                                Select category
                            </option>

                            <option>
                                Food
                            </option>

                            <option>
                                Events
                            </option>

                            <option>
                                Supplies
                            </option>

                            <option>
                                Transportation
                            </option>

                            <option>
                                Equipment
                            </option>

                            <option>
                                Others
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label class="form-label">
                            Receipt / Transaction Number
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Enter reference number"
                        >

                    </div>


                </div>

            </div>

            <div class="form-section">

                <div class="form-section-title">
                    Receipt
                </div>


                <div class="receipt-upload">


                    <img
                        id="receiptPreview"
                        class="upload-preview"
                        alt="Receipt preview"
                    >


                    <div
                        class="receipt-icon"
                        id="receiptIcon"
                    >
                        ▧
                    </div>


                    <strong id="uploadTitle">
                        Upload Receipt
                    </strong>


                    <span id="uploadDescription">
                        JPG, PNG or JPEG up to 5MB
                    </span>


                    <div class="receipt-buttons">


                        <label class="btn btn-light">

                            Camera

                            <input
                                type="file"
                                accept="image/*"
                                capture="environment"
                                id="cameraInput"
                                hidden
                            >

                        </label>


                        <label class="btn btn-secondary">

                            Gallery

                            <input
                                type="file"
                                accept="image/*"
                                id="galleryInput"
                                hidden
                            >

                        </label>


                    </div>


                </div>



                <div class="ocr-box">

                    <div class="ocr-header">

                        <strong>
                            Receipt OCR
                        </strong>

                        <span class="ocr-status">
                            READY
                        </span>

                    </div>


                    <p>
                        Receipt information can be automatically extracted
                        from an uploaded receipt in a future version.
                        OCR processing is currently UI-only.
                    </p>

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
                        placeholder="Add additional notes about this expense..."
                    ></textarea>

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
                    Submit Expense
                </button>

            </div>


        </form>


    </div>


    <div class="card preview-card">


        <div class="preview-title">
            Expense Summary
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
                    New Expense
                </span>

                <span id="expensePreview">
                    ₱0.00
                </span>

            </div>


            <div class="preview-row">

                <span>
                    Remaining After Expense
                </span>

                <span id="remainingPreview">
                    ₱24,580.00
                </span>

            </div>


        </div>


    </div>


</div>



<script>


const expenseAmount =
    document.getElementById('expenseAmount');

const expensePreview =
    document.getElementById('expensePreview');

const remainingPreview =
    document.getElementById('remainingPreview');


if (expenseAmount) {

    expenseAmount.addEventListener('input', function () {

        const amount =
            parseFloat(this.value) || 0;

        const balance =
            24580;

        const remaining =
            balance - amount;


        expensePreview.textContent =
            '-₱' +
            amount.toLocaleString('en-PH', {
                minimumFractionDigits: 2
            });


        remainingPreview.textContent =
            '₱' +
            remaining.toLocaleString('en-PH', {
                minimumFractionDigits: 2
            });

    });

}


function previewReceipt(file) {

    if (!file) {
        return;
    }


    const reader =
        new FileReader();


    reader.onload = function (event) {

        const preview =
            document.getElementById('receiptPreview');

        const icon =
            document.getElementById('receiptIcon');

        const title =
            document.getElementById('uploadTitle');

        const description =
            document.getElementById('uploadDescription');


        preview.src =
            event.target.result;


        preview.style.display =
            'block';


        icon.style.display =
            'none';


        title.textContent =
            file.name;


        description.textContent =
            'Receipt image selected successfully.';

    };


    reader.readAsDataURL(file);

}



const cameraInput =
    document.getElementById('cameraInput');

if (cameraInput) {

    cameraInput.addEventListener(
        'change',
        function () {

            previewReceipt(
                this.files[0]
            );

        }
    );

}



const galleryInput =
    document.getElementById('galleryInput');

if (galleryInput) {

    galleryInput.addEventListener(
        'change',
        function () {

            previewReceipt(
                this.files[0]
            );

        }
    );

}

</script>


@endsection