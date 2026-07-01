<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Informasi Mahasiswa</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Times New Roman", serif;
}

body{
    background:#000;
    background-image:linear-gradient(135deg,#000,#1a1a1a,#000);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:500px;
}

.card{
    background:rgba(20,20,20,0.95);
    border-radius:20px;
    padding:40px;
    text-align:center;
    border:1px solid #666;
    box-shadow:
        0 0 20px rgba(255,255,255,0.15),
        0 0 40px rgba(255,255,255,0.08),
        inset 0 0 20px rgba(255,255,255,0.05);
}

.card h1{
    color:#fff;
    margin-bottom:20px;
    text-shadow:0 0 10px #ffffff;
}

.card p{
    color:#d9d9d9;
    margin-bottom:35px;
    font-size:18px;
}

.btn{
    display:block;
    width:100%;
    padding:15px;
    margin-top:15px;
    text-decoration:none;
    color:white;
    font-size:18px;
    font-weight:bold;
    border-radius:10px;
    background:linear-gradient(to bottom,#4d4d4d,#111);
    border:1px solid #777;
    transition:0.3s;
}

.btn:hover{
    background:linear-gradient(to bottom,#666,#222);
    transform:scale(1.03);
    box-shadow:0 0 20px white;
}

.footer{
    margin-top:30px;
    color:#999;
    font-size:14px;
}

</style>

</head>

<body>

<div class="container">

    <div class="card">

        <h1>SISTEM INFORMASI MAHASISWA</h1>

        <p>
            Selamat Datang di Sistem Informasi Mahasiswa<br>
            Berbasis <b>PHP & MySQL</b>
        </p>

        <a href="mahasiswa.php" class="btn">
             Data Mahasiswa
        </a>

        <a href="nilai.php" class="btn">
             Data Nilai Mahasiswa
        </a>

        <div class="footer">
            © dibuat Achmad Dhimiyati 2026
        </div>

    </div>

</div>

</body>
</html>