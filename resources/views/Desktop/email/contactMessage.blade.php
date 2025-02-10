<!DOCTYPE html>
<html>
<head>
    <title>Email Info GF-Internasional.com</title>
</head>
<body>
    <h2>Email Info GF-Internasional.com</h2>
    <p>Kami ingin memberitahukan bahwa ada mail contact yang dikirim pengunjung web GF-Internasional.com.</p>

    <p><strong>Nama:</strong> {{ $data['name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Phone:</strong> {{ $data['phone'] }}</p>
    <p><strong>Message:</strong> {{ $data['message'] }}</p>

    <p>Terima Kasih,<br>
    {{ env('APP_NAME') }}</p>
</body>
</html>
