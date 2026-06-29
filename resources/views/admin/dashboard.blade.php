<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard KostHub</title>

    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f5f7fb;
        }

        .header{
            background:#2563eb;
            color:white;
            padding:20px;
            text-align:center;
        }

        .container{
            padding:20px;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
            margin-bottom:20px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            text-align:center;
        }

        .number{
            font-size:24px;
            font-weight:bold;
            color:#16a34a;
        }

        .list{
            background:white;
            padding:20px;
            border-radius:12px;
        }

        .item{
            padding:10px;
            border-bottom:1px solid #eee;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Admin Dashboard KostHub</h1>
</div>

<div class="container">

    <!-- STATS -->
    <div class="stats">

        <div class="card">
            <h3>Total Kos</h3>
            <div class="number">{{ $totalKos }}</div>
        </div>

        <div class="card">
            <h3>Harga Tertinggi</h3>
            <div class="number">Rp {{ $maxHarga }}</div>
        </div>

    </div>

    <!-- LIST -->
    <div class="list">
        <h3>Kos Terbaru</h3>

        @foreach($latestKos as $k)
            <div class="item">
                <b>{{ $k->nama }}</b> - Rp {{ $k->harga }}
            </div>
        @endforeach
    </div>

</div>

</body>
</html>