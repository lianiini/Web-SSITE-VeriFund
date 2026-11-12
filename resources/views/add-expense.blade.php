@extends('layouts.app')
@section('title', 'Add Expense | VeriFund')
@section('content')
<div class="page-heading">
    <div>
        <h1>{{ isset($transaction) ? 'Edit Expense #' . $transaction->id : 'Add Expense' }}</h1>
        <p>You can use the OCR below to autofill the text fields. Please verify the scanned results before continuing!</p>
    </div>
    <div class="heading-actions">
        <a href="{{ route('dashboard') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="form-layout">
    <div style="display: flex; flex-direction:column; gap: 20px">
        <div class="form-section-title">
            Expense Information
        </div>
        <div class="card form-card">
            <form id="expenseForm" action="{{ isset($transaction) ? route('expenses.update', $transaction->id) : route('expenses.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @if(isset($transaction))
                    @method('PUT')
                @endif

                <input type="hidden" name="type" value="{{ old('type', $transaction->type ?? 'expense') }}">

                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Expense Title</label>
                            <input type="text" value="{{ old('title', $transaction->title ?? '') }}" name="title" id="expenseTitle" class="form-control" placeholder="What was this expense for?" required>
                            @error('title')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" value="{{ old('amount', $transaction->amount ?? '') }}" name="amount" step="0.01" class="form-control" placeholder="0.00" id="expenseAmount" required>
                            @error('amount')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date</label>
                            <input type="date" value="{{ old('transaction_date', isset($transaction) ? \Carbon\Carbon::parse($transaction->transaction_date)->format('Y-m-d') : date('Y-m-d')) }}" name="date" id="expenseDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                            @error('date')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Expense Category</label>
                            <select name="category" id="expenseCategory" class="form-control" required>
                                <option value="">Select category</option>
                                <option value="Events" @selected(old('category', $transaction->category ?? '') === 'Events')>Events</option>
                                <option value="Supplies" @selected(old('category', $transaction->category ?? '') === 'Supplies')>Supplies</option>
                                <option value="Transportation" @selected(old('category', $transaction->category ?? '') === 'Transportation')>Transportation</option>
                                <option value="Food" @selected(old('category', $transaction->category ?? '') === 'Food')>Food</option>
                                <option value="Others" @selected(old('category', $transaction->category ?? '') === 'Others')>Others</option>
                            </select>
                            @error('category')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
        </div>
        <div class="form-section-title">
            Receipt Information
        </div>
        <div class="card form-card">
                <div class="form-section">
                    <div class="form-group">
                        <label class="form-label">Receipt / Transaction Number</label>
                        <input type="text" value="{{ old('reference_number', $transaction->receipt_number ?? '') }}" id="reference" name="reference_number" class="form-control" placeholder="Enter reference number">
                        @error('reference_number')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="margin-top: 10px">Receipt Photo</label>
                    </div>

                    @php
                        $currentReceipt = old('receipt_photo', $transaction->receipt_photo ?? null);
                    @endphp

                    <input type="hidden" value="{{ $currentReceipt }}" name="receipt_photo" id="receiptPhotoPath">
                    @error('receipt_photo')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                    <div class="receipt-upload">
                        <img id="receiptPreview" 
                            src="{{ $currentReceipt ? asset('storage/' . $currentReceipt) : '' }}" 
                            style="{{ $currentReceipt ? 'display: block;' : 'display: none;' }}" 
                            class="upload-preview" alt="Receipt preview">
                        <div class="receipt-icon" id="receiptIcon">
                            ▧
                        </div>
                        <strong id="uploadTitle">Upload Receipt</strong>
                        <span id="uploadDescription">JPG, PNG or JPEG up to 5MB</span>
                        <div class="receipt-buttons">
                            <label class="btn btn-light">Camera<input type="file" accept="image/*" capture="environment" id="cameraInput" class="receipt-file-input" hidden></label>
                            <label class="btn btn-secondary">Gallery<input type="file" accept="image/*" id="galleryInput" class="receipt-file-input" hidden></label>
                        </div>
                    </div>
                    <div class="ocr-box">
                        <div class="ocr-header">
                            <strong>Receipt OCR</strong>
                            <span class="ocr-status">ACTIVE</span>
                        </div>
                        <p>If you upload a receipt photo, VeriFund will automatically scan it to auto-fill or verify your expense details!</p>
                        <div id="ocrConfirmation" style="display:none; margin-top:15px;">
                            <strong>Receipt uploaded! What would you like to do?</strong>
                            <div class="receipt-buttons">
                                <button type="button" id="scanReceipt" class="btn btn-primary">Scan with OCR</button>
                                <button type="button" id="skipOCR" class="btn btn-light">Skip OCR</button>
                            </div>
                        </div>
                        <br>
                        <div id="aiStatus" class="text-sm text-blue-600 mt-2 font-semibold text-center" style="display:none;">Verifund is scanning your receipt...</div>
                    </div>
                </div>
        </div>
        <div class="form-section-title">
            Additional Information
        </div>
        <div class="card form-card">
                <div class="form-section">
                    <div class="form-group">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" placeholder="Add additional notes about this expense...">{{ old('notes', $transaction->notes ?? '') }}</textarea>
                        @error('notes')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
        </div>
                <div class="form-actions">
                    <a href="{{ route('dashboard') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary">{{ isset($transaction) ? 'Update Expense' : 'Submit Expense' }}</button>
                </div>
            </form>
    </div>
    <div style="display: flex; flex-direction:column; gap: 20px">
        <div class="form-section-title">
            Expense Summary
        </div>
        <div class="card preview-card">
            <div class="preview-list">
                <div class="preview-row">
                    <span>Remaining Funds:</span>
                    <span>₱ {{ number_format($remaining, 2) }}</span>
                </div>
                <div class="preview-row">
                    <span>Expense Amount:</span>
                    <p>₱ <span id="liveamount"></span></p>
                </div>
                <div class="preview-row">
                    <span>New Remaining Funds:</span>
                    <p>₱ <span id="newBalance"></span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. LIVE EXPENSE AMOUNT AND BALANCE
    const inputField = document.getElementById('expenseAmount');
    const liveOutput = document.getElementById('liveamount');
    const newBalanceOutput = document.getElementById('newBalance');

    const currentRemaining = {{ $remaining }};

    inputField.addEventListener('input', function(e) {
        const typedValue = e.target.value;
        const amountNum = parseFloat(typedValue) || 0;
        const formattedAmount = amountNum.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        liveOutput.textContent = typedValue ? formattedAmount : '0.00';
        const calculatedBalance = currentRemaining - amountNum;
        newBalanceOutput.textContent = calculatedBalance.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    });

    // 2. RECEIPT UPLOAD VARIABLES
    let selectedReceipt = null;
    const receiptPreview = document.getElementById('receiptPreview');
    const receiptIcon = document.getElementById('receiptIcon');
    const uploadTitle = document.getElementById('uploadTitle');
    const uploadDescription = document.getElementById('uploadDescription');
    const ocrConfirmation = document.getElementById('ocrConfirmation');
    const scanButton = document.getElementById('scanReceipt');
    const skipButton = document.getElementById('skipOCR');
    const statusDiv = document.getElementById('aiStatus');
    const receiptPhotoPath = document.getElementById('receiptPhotoPath');

    // 1. CAMERA AND GALLERY UPLOAD
    document.querySelectorAll('.receipt-file-input').forEach(input => {
        input.addEventListener('change', async function(e) {
            const file = e.target.files[0];
            if (!file) return;
            // Check file type
            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image.');
                e.target.value = '';
                return;
            }
            // Check file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Receipt image must not exceed 5MB.');
                e.target.value = '';
                return;
            }
            selectedReceipt = file;

            // Clear previous receipt path
            receiptPhotoPath.value = '';

            // Show image preview
            const reader = new FileReader();
            reader.onload = function(event) {
                receiptPreview.src = event.target.result;
                receiptPreview.style.display = 'block';

                if (receiptIcon) {
                    receiptIcon.style.display = 'none';
                }
            };

            reader.readAsDataURL(file);

            uploadTitle.textContent = 'Uploading Receipt...';
            uploadDescription.textContent = file.name;

            ocrConfirmation.style.display = 'none';

            // 2. UPLOAD IMAGE TO LARAVEL
            const formData = new FormData();

            formData.append('receipt', file);
            formData.append('_token', '{{ csrf_token() }}');

            try {
                const response = await fetch("{{ route('receipt.upload') }}", {method: 'POST', body: formData, headers: {'Accept': 'application/json'}});
                const data = await response.json();

                if (!response.ok || !data.success || !data.path) {
                    throw new Error(data.message || 'Receipt upload failed.');
                }

                // Save returned storage path
                receiptPhotoPath.value = data.path;

                uploadTitle.textContent = 'Receipt Uploaded';
                uploadDescription.textContent = file.name;

                statusDiv.style.display = 'none';
                ocrConfirmation.style.display = 'block';

            } catch (error) {
                console.error('UPLOAD ERROR:', error);

                selectedReceipt = null;
                receiptPhotoPath.value = '';

                uploadTitle.textContent = 'Upload Failed';
                statusDiv.textContent = '⚠️ ' + error.message;
                statusDiv.style.color = '#ef4444';
            }
        });
    });

    // 3. SCAN RECEIPT USING OCR
    scanButton.addEventListener('click', async function() {
        const path = receiptPhotoPath.value;

        if (!path) {
            alert('Please upload a receipt first.');
            return;
        }

        statusDiv.style.display = 'block';
        statusDiv.textContent = 'VeriFund is scanning your receipt...';
        statusDiv.style.color = 'var(--mediumblue)';

        scanButton.disabled = true;
        skipButton.disabled = true;

        const formData = new FormData();

        // Send the stored image path, NOT the image file
        formData.append('path', path);
        formData.append('_token', '{{ csrf_token() }}');

        try {
            const response = await fetch("{{ route('receipt.parse') }}", {method: 'POST', body: formData, headers: {'Accept': 'application/json'}});

            console.log('HTTP Status:', response.status);
            const responseText = await response.text();
            console.log('Server Response:', responseText);

            let data;

            try {
                data = JSON.parse(responseText);
            } catch (error) {
                throw new Error('Server returned invalid JSON. Check Laravel logs.');
            }
            if (response.ok && data.success) {
                // Autofill amount
                if (data.amount !== null && data.amount !== undefined) {
                    document.getElementById('expenseAmount').value = data.amount;
                    document.getElementById('expenseAmount').dispatchEvent(new Event('input'));
                }

                // Autofill date
                if (data.date) {
                    document.getElementById('expenseDate').value = data.date;
                }

                // Autofill reference number
                if (data.reference) {
                    document.getElementById('reference').value = data.reference;
                }

                // Keep returned path
                if (data.path) {
                    receiptPhotoPath.value = data.path;
                }

                statusDiv.textContent = 'Receipt scanned successfully! Review the extracted information.';
                statusDiv.style.color = '#10b981';
                uploadTitle.textContent = 'Receipt Scanned';
                ocrConfirmation.style.display = 'none';
            } else {
                throw new Error(data.message || data.error || 'Receipt scanning failed.');
            }
        } catch (error) {
            console.error('OCR ERROR:', error);
            statusDiv.textContent = '⚠️ ' + error.message;
            statusDiv.style.color = '#ef4444';
        } finally {
            scanButton.disabled = false;
            skipButton.disabled = false;
        }
    });

    // 4. SKIP OCR
    skipButton.addEventListener('click', function() {
        if (!receiptPhotoPath.value) {
            alert('Please wait for the receipt upload to finish.');
            return;
        }
        statusDiv.style.display = 'none';
        ocrConfirmation.style.display = 'none';
        uploadTitle.textContent = 'Receipt Ready';
        uploadDescription.textContent = selectedReceipt.name;
    });

    // 5. ALLOW SELECTING THE SAME IMAGE AGAIN
    document.querySelectorAll('.receipt-file-input').forEach(input => {
        input.addEventListener('click', function() {
            this.value = '';
        });
    });

    // INLINE VALIDATION BEFORE SUBMIT
    const expenseForm = document.getElementById('expenseForm');

    function clearFieldError(field) {
        const next = field.nextElementSibling;
        if (next && next.classList.contains('js-error')) next.remove();
    }

    function showFieldError(field, message) {
        clearFieldError(field);
        const span = document.createElement('span');
        span.className = 'js-error js-error error-text';
        span.textContent = message;
        field.insertAdjacentElement('afterend', span);
    }

    expenseForm.addEventListener('submit', function (e) {
        let firstInvalid = null;

        expenseForm.querySelectorAll('[required]').forEach(field => {
            clearFieldError(field);
            const label = field.closest('.form-group')?.querySelector('.form-label')?.textContent.trim().toLowerCase() || 'this';
            let message = null;

            if (!field.value.trim()) {
                message = `The ${label} field is required.`;
            } else if (field.name === 'amount' && parseFloat(field.value) < 0.01) {
                message = 'The amount field must be at least 0.01.';
            }

            if (message) {
                showFieldError(field, message);
                if (!firstInvalid) firstInvalid = field;
            }
        });

        if (firstInvalid) {
            e.preventDefault();
            firstInvalid.focus();
        }
    });

    expenseForm.querySelectorAll('[required]').forEach(field => {
        ['input', 'change'].forEach(evt => field.addEventListener(evt, () => clearFieldError(field)));
    });
</script>
@endsection