@extends('layouts.app')
@section('title', 'Add Balance | VeriFund')
@section('content')
<div class="page-heading">
    <div>
        <h1>ADD BALANCE</h1>
        <p>Record a new payment or incoming fund.</p>
    </div>
    <div class="heading-actions">
        <a href="{{ route('dashboard') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="form-layout">
    <div style="display: flex; flex-direction:column; gap: 20px">
        <div class="form-section-title">
            Payment Information
        </div>
        <div class="card form-card">
            <form id="expenseForm" action="{{ route('transactions.store') }}" method="POST" novalidate>
                @csrf
                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Balance Title</label>
                            <input type="text" class="form-control" name="title" placeholder="What was this expense for?" required>
                            @error('title')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control" id="amount" placeholder="Enter Amount" required>
                            @error('amount')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date</label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            @error('transaction_date')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Payment Type</label>
                            <select class="form-control" name="category" required>
                                <option value="">Select payment type</option>
                                <option>Membership Fee</option>
                                <option>Event Profit</option>
                                <option>Donation</option>
                                <option>Other</option>
                            </select>
                            @error('category')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Payment Method</label>
                            <select class="form-control" name="payment_method" required>
                                <option value="">Select payment method</option>
                                <option>Cash</option>
                                <option>GCash</option>
                                <option>Bank Transfer</option>
                                <option>Other</option>
                            </select>
                            @error('payment_method')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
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
                        <textarea name="notes" class="form-control" placeholder="Add any additional information about this payment..."></textarea>
                        @error('notes')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            
        </div>
        <div class="form-actions">
            <a href="{{ route('dashboard') }}" class="btn btn-light">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                Add Balance
            </button>
        </div>
            </form>
    </div>
    <div style="display: flex; flex-direction:column; gap: 20px">
        <div class="form-section-title">
            Balance Preview
        </div>
        <div class="card preview-card">
            <div class="preview-list">
                <div class="preview-row">
                    <span>Remaining Funds:</span>
                    <span>₱  {{ number_format($remaining, 2) }}</span>
                </div>
                <div class="preview-row">
                    <span>Payment Amount:</span>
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
    const inputField = document.getElementById('amount');
    const liveOutput = document.getElementById('liveamount');
    const newBalanceOutput = document.getElementById('newBalance');
    
    const currentRemaining = {{ $remaining }};

    inputField.addEventListener('input', function (e) {
        const typedValue = e.target.value;
        const amountNum = parseFloat(typedValue) || 0;

        // Format with commas and 2 decimal places
        const formattedAmount = amountNum.toLocaleString('en-US', { 
            minimumFractionDigits: 2, 
            maximumFractionDigits: 2 
        });

        liveOutput.textContent = typedValue ? formattedAmount : '0.00';

        const calculatedBalance = currentRemaining + amountNum;
        
        // Format the new balance with commas too
        newBalanceOutput.textContent = calculatedBalance.toLocaleString('en-US', { 
            minimumFractionDigits: 2, 
            maximumFractionDigits: 2 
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
            e.preventDefault();          // stop the submit
            firstInvalid.focus();
        }
    });

    // Remove a field's error as soon as the user fixes it
    expenseForm.querySelectorAll('[required]').forEach(field => {
        ['input', 'change'].forEach(evt => field.addEventListener(evt, () => clearFieldError(field)));
    });
</script>
@endsection