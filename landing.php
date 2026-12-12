<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoApotek - Pilih Anggota</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            background-color: #e0f7fa;
            color: #333;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .kotak {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background-color: white;
            border-radius: 12px;
        }

        .pilihan {
            display: inline-block;
            width: 200px;
            margin: 10px;
            padding: 20px;
            border: 1px solid #b2dfdb;
            border-radius: 10px;
            background-color: #f5ffff;
            color: #00695c;
            font-size: 20px;
            text-decoration: none;
        }

        .pilihan:hover {
            background-color: #b2dfdb;
        }

        .login {
            display: inline-block;
            margin-top: 20px;
            color: #00695c;
        }
    </style>
</head>
<body>
    <div class="kotak">
        <h1>GoApotek</h1>
        <p>Selamat datang. Silakan pilih anggota untuk membuka halaman beranda.</p>

        <p>
            <a class="pilihan" href="alisa/index.php">Alisa</a>
            <a class="pilihan" href="ismi/index.php">Ismi</a>
        </p>

        <p><a class="login" href="index.php?login=1">Masuk ke halaman login</a></p>
    </div>
</body>
</html>
