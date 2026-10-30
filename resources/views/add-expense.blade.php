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
            <form action="{{ route('receipt.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="receipt_photo" id="receiptPhotoPath">

                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Expense Title</label>
                            <input type="text" name="title" id="expenseTitle" class="form-control" placeholder="What was this expense for?" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" name="amount" step="0.01" class="form-control" placeholder="0.00" id="expenseAmount" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" id="expenseDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Expense Category</label>
                            <select name="category" id="expenseCategory" class="form-control" required>
                                <option value="">Select category</option>
                                <option>Events</option>
                                <option>Supplies</option>
                                <option>Equipment</option>
                                <option>Transportation</option>
                                <option>Print</option>
                                <option>Food</option>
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
                        <input type="text" id="reference" name="reference_number" class="form-control" placeholder="Enter reference number">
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
                            <label class="btn btn-light">Camera<input type="file" accept="image/*" name="receipt_photo" capture="environment" id="cameraInput" class="receipt-file-input" hidden></label>
                            <label class="btn btn-secondary">Gallery<input type="file" accept="image/*" name="receipt_photo" id="galleryInput" class="receipt-file-input" hidden></label>
                        </div>
                        <div id="aiStatus" class="text-sm text-blue-600 mt-2 font-semibold" style="display:none;">🤖 AI is scanning your receipt...</div>
                    </div>
                    <div class="ocr-box">
                        <div class="ocr-header">
                            <strong>Receipt OCR</strong>
                            <span class="ocr-status">ACTIVE</span>
                        </div>
                        <p>
                            If you upload a receipt photo, Ollama will automatically scan it to auto-fill or verify your expense details!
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
                        <textarea class="form-control" name="notes" placeholder="Add additional notes about this expense..."></textarea>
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

<script>
document.querySelectorAll('.receipt-file-input').forEach(input => {
    input.addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file) return;

        // 1. Show local image preview
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('receiptPreview');
            const icon = document.getElementById('receiptIcon');
            preview.src = event.target.result;
            preview.style.display = 'block';
            if (icon) icon.style.display = 'none';
        }
        reader.readAsDataURL(file);

        // 2. Show AI scanning status indicator
        const statusDiv = document.getElementById('aiStatus');
        statusDiv.style.display = 'block';
        statusDiv.textContent = "VeriFund is scanning your receipt...";
        statusDiv.style.fontSize = "14px";
        statusDiv.style.color = "var(--mediumblue)";

        // 3. Prepare FormData to send to backend via AJAX
        const formData = new FormData();
        formData.append('receipt_photo', file);
        formData.append('_token', '{{ csrf_token() }}');

        try {
            const response = await fetch("{{ route('receipt.parse') }}", {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                // Auto-fill the form fields
                if (data.title) document.getElementById('expenseTitle').value = data.title;
                if (data.amount) document.getElementById('expenseAmount').value = data.amount;
                if (data.date) document.getElementById('expenseDate').value = data.date;
                if (data.category) document.getElementById('expenseCategory').value = data.category;
                if (data.reference) document.getElementById('reference').value = data.reference;
                if (data.path) document.getElementById('receiptPhotoPath').value = data.path;

                statusDiv.textContent = "✨ Receipt scanned successfully! Review and edit below.";
                statusDiv.style.color = "#10b981";
            } else {
                // SHOWS THE EXACT ERROR FROM LARAVEL ON YOUR SCREEN
                console.error('Server error details:', data);
                statusDiv.textContent = "⚠️ Error: " + (data.error || "Unknown error") + (data.details?.error?.message ? " — " + data.details.error.message : "");
                statusDiv.style.color = "#ef4444";
            }
        } catch (error) {
            console.error('Network Error:', error);
            statusDiv.textContent = "⚠️ Network error during AI scan.";
            statusDiv.style.color = "#ef4444";
        }
    });
});
</script>

@endsection