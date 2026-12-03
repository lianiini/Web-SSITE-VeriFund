@extends('layouts.app')
@section('title', 'Records | VeriFund')
@section('content')
<div class="circle" style="width: 50px; background: var(--paleblue); bottom: 30px; left: 500px;"></div>
<div class="circle" style="width: 120px; background: var(--mediumblue); bottom: 50px; left: 390px;"></div>
<div class="circle" style="width: 130px; background: var(--mediumblue); top: 60px; right: 550px;"></div>
<div class="circle" style="width: 70px; background: var(--paleblue); top: 180px; right: 630px;"></div>

<div class="split-container1">
    <div class="split-pane right-pane1">
        <div class="printer-container">
            <div class="printer">
                <div class="inner-printer">
                    <!-- design lang to -->
                </div>
            </div>
            <div class="show-container">
                <div class="show-paper">
                    <div class="double-dash"></div>
                    <div style="display:flex; align-items:center; margin-bottom:-12px">
                        <div class="show-photo">
                            @switch($item->category)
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
                        <div class="r-header">
                            <span>VeriFund Receipt</span>
                            <span>Record No. {{ $item->id }}<br>No. {{ $item->receipt_number }}</span>
                        </div>
                    </div>
                    <div class="double-dash"></div>
                    <div class="r-info">
                        <div>
                            <span>Type:</span>
                            <strong>{{ $item->type }}</strong>
                        </div>
                        <div>
                            <span>Title:</span>
                            <strong style="text-align:right;">{{ $item->title }}</strong>
                        </div>
                        <div>
                            <span>Category:</span>
                            <strong style="text-align:right;">{{ $item->category }}</strong>
                        </div>
                        <div class="single-dash"></div>
                        <div>
                            <span>Total:</span>
                            <strong>₱ {{ $item->amount }}</strong>
                        </div>    
                    </div>
                    <div class="double-dash"></div>
                    <div class="last-div">
                        <span>Transaction Date:</span>
                        <strong>{{ $item->transaction_date }}</strong>
                        <br>
                        <span>Notes:</span>
                        <strong>{{ $item->notes }}</strong>
                    </div>
                </div>
                <div class="receipt-bottom"></div>
            </div>
        </div>
    </div>
    <div class="split-pane left-pane1">
        <div class="pr-container">
            <div class="pr-header">
                <span>ORIGINAL RECEIPT</span>
                <span>01 / 01</span>
            </div>
            <div class="pr-frame">
                @if ($item->receipt_photo)
                    <img src="{{ asset('storage/' . $item->receipt_photo) }}" id="receiptImage" alt="Original receipt">
                @elseif ($item->type == 'balance')
                    <div class="no-receipt">
                        <p>Balance transaction does not have receipts.</p>
                    </div>
                @else
                    <div class="no-receipt">
                        <p>No receipt photo available.</p>
                    </div>
                @endif
            </div>
            <div class="receipt-photo-controls">
                <div>
                    <form action="{{ route('balances.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    
                    <button type="submit" 
                            style="background: var(--red); width:130px;font-size:12px;" 
                            onclick="return confirm('Are you sure you want to delete this post?');">
                        Delete Record
                    </button>
                </form>
                </div>
                <div>
                    <button type="button" id="zoomOut">−</button>
                    <button type="button" id="zoomIn">+</button>
                    <button type="button" id="resetZoom">↻</button>
                </div>
            </div>
        </div>
    </div>
    <div class="heading-actions" style="display:flex; flex-direction:column">
        <button type="button" id="printReceiptBtn" class="btn btn-primary" style="height: 30px">
            Print Receipt
        </button>
        <a href="{{ route('records.index') }}" class="btn btn-light" style="height: 30px">Back</a>
    </div>
</div>

<script>

    const printReceiptBtn = document.getElementById('printReceiptBtn');
    if (printReceiptBtn) {
        printReceiptBtn.addEventListener('click', () => {
            window.print();
        });
    }
    const image = document.getElementById('receiptImage');
    const frame = document.querySelector('.pr-frame');

    const zoomIn = document.getElementById('zoomIn');
    const zoomOut = document.getElementById('zoomOut');
    const resetZoom = document.getElementById('resetZoom');

    let scale = 1;

    let positionX = 0;
    let positionY = 0;

    let isDragging = false;
    let startX = 0;
    let startY = 0;

    // Get the original fitted image dimensions
    function getImageSize() {
        const frameWidth = frame.clientWidth;
        const frameHeight = frame.clientHeight;

        const imageRatio = image.naturalWidth / image.naturalHeight;
        const frameRatio = frameWidth / frameHeight;

        let width;
        let height;

        if (imageRatio > frameRatio) {
            width = frameWidth;
            height = width / imageRatio;
        } else {
            height = frameHeight;
            width = height * imageRatio;
        }

        return { width, height };
    }

    // Restrict dragging within the container
    function limitPosition() {
        const scaledWidth = image.offsetWidth * scale;
        const scaledHeight = image.offsetHeight * scale;

        const maxX = Math.max(0, (scaledWidth - frame.clientWidth) / 2);
        const maxY = Math.max(0, (scaledHeight - frame.clientHeight) / 2);

        positionX = Math.max(-maxX, Math.min(maxX, positionX));
        positionY = Math.max(-maxY, Math.min(maxY, positionY));
    }

    // Update image position and zoom
    function updateImage() {
        limitPosition();

        image.style.transform =
            `translate(calc(-50% + ${positionX}px),
                        calc(-50% + ${positionY}px))
            scale(${scale})`;
    }

    function fitImage() {
        const frameWidth = frame.clientWidth;
        const frameHeight = frame.clientHeight;

        const imageRatio = image.naturalWidth / image.naturalHeight;
        const frameRatio = frameWidth / frameHeight;

        let width, height;

        if (imageRatio > frameRatio) {
            width = frameWidth;
            height = width / imageRatio;
        } else {
            height = frameHeight;
            width = height * imageRatio;
        }

        image.style.width = `${width}px`;
        image.style.height = `${height}px`;

        scale = 1;
        positionX = 0;
        positionY = 0;

        updateImage();
    }

    // Zoom in
    zoomIn.addEventListener('click', () => {
        scale = Math.min(scale + 0.25, 3);
        updateImage();
    });

    // Zoom out
    zoomOut.addEventListener('click', () => {
        scale = Math.max(scale - 0.25, 1);
        updateImage();
    });

    // Reset
    resetZoom.addEventListener('click', () => {
        scale = 1;
        positionX = 0;
        positionY = 0;

        updateImage();
    });

    // Start dragging (works at any zoom level)
    frame.addEventListener('pointerdown', (e) => {
        if (e.button !== 0) return;

        isDragging = true;

        startX = e.clientX - positionX;
        startY = e.clientY - positionY;

        frame.setPointerCapture(e.pointerId);
    });

    // Drag image
    frame.addEventListener('pointermove', (e) => {
        if (!isDragging) return;

        positionX = e.clientX - startX;
        positionY = e.clientY - startY;

        updateImage();
    });

    // Stop dragging
    function stopDragging() {
        isDragging = false;
    }

    frame.addEventListener('pointerup', stopDragging);
    frame.addEventListener('pointercancel', stopDragging);

    // Recalculate when image or container dimensions change
    image.addEventListener('load', updateImage);

    window.addEventListener('resize', updateImage);

</script>
@endsection