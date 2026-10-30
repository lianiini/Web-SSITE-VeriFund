
<!DOCTYPE html>
<html>
<head>
    <title>Receipt OCR Test</title>
</head>
<body>

    <h2>Test Receipt OCR</h2>

    <form action="{{ route('receipt.scan') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <input
            type="file"
            name="receipt"
            accept="image/jpeg,image/png"
            required
        >

        <button type="submit">
            Scan Receipt
        </button>

    </form>

</body>
</html>
