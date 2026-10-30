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
            <form action="#" method="POST" onsubmit="event.preventDefault(); alert('UI only — balance was not saved to a database.');">
                @csrf
                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" id="amount" placeholder="Enter Amount">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Payment Type</label>
                            <select class="form-control">
                                <option value="">Select payment type</option>
                                <option>Membership</option>
                                <option>Registration</option>
                                <option>Event</option>
                                <option>Donation</option><option>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Payment Method</label>
                            <select class="form-control">
                                <option value="">Select payment method</option>
                                <option>Cash</option>
                                <option>GCash</option>
                                <option>Bank Transfer</option>
                                <option>Other</option>
                            </select>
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
                        <textarea class="form-control" placeholder="Add any additional information about this payment..."></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div class="form-actions">
            <a href="{{ route('dashboard') }}" class="btn btn-light">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                Add Balance
            </button>
        </div>
    </div>
    <div style="display: flex; flex-direction:column; gap: 20px">
        <div class="form-section-title">
            Balance Preview
        </div>
        <div class="card preview-card">
            <div class="preview-list">
                <div class="preview-row">
                    <span>Remaining Funds:</span>
                    <span>₱24,580.00</span>
                </div>
                <div class="preview-row">
                    <span>Payment Amount:</span>
                    <span id="previewAmount">₱0.00</span>
                </div>
                <div class="preview-row">
                    <span>New Remaining Funds:</span>
                    <span id="projectedBalance">₱24,580.00</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection