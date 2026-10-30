@extends('layouts.app')
@section('title', 'Add Expense | VeriFund')
@section('content')
<div class="page-heading">
    <div>
        <h1>Add Expense</h1>
        <p>Record an organization expense or outgoing transaction.</p>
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
            <form action="#" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); alert('UI only — expense was not saved to a database.');">
                @csrf
                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" placeholder="0.00" id="expenseAmount">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" placeholder="What was this expense for?">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Expense Category</label>
                            <select class="form-control">
                                <option value="">Select category</option>
                                <option>Food</option>
                                <option>Events</option>
                                <option>Supplies</option>
                                <option>Transportation</option>
                                <option>Equipment</option>
                                <option>Others</option>
                            </select>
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
                        <input type="text" class="form-control" placeholder="Enter reference number">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="margin-top: 10px">Receipt Photo</label>
                    </div>
                    <div class="receipt-upload">
                        <img id="receiptPreview" class="upload-preview" alt="Receipt preview">
                        <div class="receipt-icon" id="receiptIcon">
                            ▧
                        </div>
                        <strong id="uploadTitle">Upload Receipt</strong>
                        <span id="uploadDescription">JPG, PNG or JPEG up to 5MB</span>
                        <div class="receipt-buttons">
                            <label class="btn btn-light">Camera<input type="file" accept="image/*" capture="environment" id="cameraInput" hidden></label>
                            <label class="btn btn-secondary">Gallery<input type="file" accept="image/*" id="galleryInput" hidden></label>
                        </div>
                    </div>
                    <div class="ocr-box">
                        <div class="ocr-header">
                            <strong>Receipt OCR</strong>
                            <span class="ocr-status">READY</span>
                        </div>
                        <p>
                            Receipt information can be automatically extracted
                            from an uploaded receipt in a future version.
                            OCR processing is currently UI-only.
                        </p>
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
                        <textarea class="form-control" placeholder="Add additional notes about this expense..."></textarea>
                    </div>
                </div>
        </div>
                <div class="form-actions">
                    <a href="{{ route('dashboard') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit Expense</button>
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
                    <span>₱24,580.00</span>
                </div>
                <div class="preview-row">
                    <span>Expense Amount:</span>
                    <span id="expensePreview">₱0.00</span>
                </div>
                <div class="preview-row">
                    <span>New Remaining Funds:</span>
                    <span id="remainingPreview">₱24,580.00</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection