<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            text-align: center;
            padding: 50px;
        }
        .profile-card {
            background: white;
            width: 300px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 2px solid #ddd;
            margin-bottom: 20px;
        }
        .profile-info {
            margin: 10px 0;
            padding: 10px;
            background: #e4e4e4;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <img src="{{ asset('download.jpg') }}" alt="Profile" class="profile-img">
        <div class="profile-info">Nama: {{ $nama }}</div>
        <div class="profile-info">Kelas: {{ $kelas }}</div>
        <div class="profile-info">NPM: {{ $npm }}</div>
    </div>

</body>
</html>
