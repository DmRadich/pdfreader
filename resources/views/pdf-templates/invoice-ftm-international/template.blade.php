<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; }
    </style>
</head>
<body>

<h1>Invoice FTM - International</h1>

<p><strong>Company:</strong> {{ $company }}</p>
<p><strong>Date:</strong> {{ $date }}</p>
<p><strong>IBAN:</strong> {{ $iban }}</p>
<p><strong>SWIFT:</strong> {{ $swift }}</p>

<table>
    <tr>
        <th>Item</th>
        <th>Price</th>
        <th>Qty</th>
    </tr>

    @foreach($rows as $row)
        <tr>
            <td>{{ $row['item'] ?? '' }}</td>
            <td>{{ $row['price'] ?? '' }}</td>
            <td>{{ $row['qty'] ?? '' }}</td>
        </tr>
    @endforeach

</table>

</body>
</html>
