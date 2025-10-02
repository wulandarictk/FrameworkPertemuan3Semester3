<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pegawai Militeristik 🎖️</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette BARU: Hijau Army dan Cokelat */
            --army-green: #4b5320;   /* Hijau Army Tua */
            --dark-brown: #5c4033;   /* Cokelat Tua/Kopi */
            --light-khaki: #f0e68c;  /* Khaki/Krem Muda (Highlight) */
            
            /* WARNA BARU: Hijau Army Pastel untuk Kartu */
            --pastel-army: #e6e8d2;  /* Hijau Army Sangat Pucat/Pastel */
            
            /* Mapping warna ke elemen UI */
            --bg-utama: var(--army-green); /* Latar belakang body */
            --card-bg: var(--pastel-army); /* Latar belakang KARTU diubah ke pastel */
            --text-color: var(--dark-brown);        
            --header-color: var(--army-green);      
            --info-bg: #fff8dc;                     
            --info-border: var(--light-khaki);      
            --button-bg: #b8860b;                   
            --button-hover: #8b6e0c;
            --shadow: rgba(0, 0, 0, 0.25); 
        }

        body {
            font-family: 'Nunito', sans-serif;
            line-height: 1.6;
            background-color: var(--bg-utama); 
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }


        .card-container {
            max-width: 600px;
            width: 100%;
            background-color: var(--card-bg); /* MENGGUNAKAN WARNA HIJAU ARMY PASTEL */
            padding: 35px;
            border-radius: 15px; 
            box-shadow: 0 10px 30px var(--shadow);
            border: 2px solid var(--header-color); 
            transition: transform 0.3s ease;
        }

        .card-container:hover {
            transform: translateY(-5px); 
        }

        h1 {
            text-align: center;
            color: var(--header-color); 
            margin-bottom: 30px;
            font-size: 2.5em; 
            font-weight: 700;
            border-bottom: 3px solid var(--info-border); 
            padding-bottom: 10px;
            display: flex; 
            align-items: center;
            justify-content: center;
            gap: 15px; 
        }
        
        .logo-sawit {
            height: 60px; 
            width: auto;
            vertical-align: middle;
            filter: drop-shadow(2px 2px 3px rgba(0,0,0,0.2)); 
        }

        .data-row {
            display: flex;
            margin-bottom: 15px;
            padding: 5px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05); 
            font-size: 1.1em; 
        }
        
        .data-row:last-of-type {
            border-bottom: none;
        }

        .data-row strong {
            display: inline-block;
            width: 200px;
            flex-shrink: 0;
            font-weight: 600; 
            color: var(--text-color); 
        }
        
        .data-row span {
             font-weight: 400;
             color: var(--header-color); 
        }
        
        .info-box {
            background-color: var(--info-bg);
            border: 2px solid var(--info-border); 
            text-align: center; 
            padding: 18px 25px; 
            border-radius: 10px;
            margin: 30px 0;
            font-style: normal; 
            color: var(--text-color);
            font-weight: 600; 
            line-height: 1.5;
        }

        .skills-list {
            padding-left: 20px;
            margin: 0;
            list-style-type: '🌱 '; 
            color: var(--text-color);
        }
        .skills-list li {
            padding-left: 10px;
            margin-bottom: 5px;
            color: var(--text-color);
        }


        .button-container {
            text-align: center;
            margin-top: 30px;
        }

        .pretty-button {
            display: inline-block;
            background: var(--button-bg); 
            color: white;
            padding: 12px 30px; 
            border-radius: 25px; 
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1em;
            box-shadow: 0 4px 10px var(--shadow);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .pretty-button:hover {
            background: var(--button-hover);
            transform: scale(1.05);
            box-shadow: 0 6px 15px var(--shadow);
        }

    </style>
</head>
<body>

    <div class="card-container">
        <h1> 
            Profil Karyawan Perusahaan 
            <img src="https://portal.riau24.com/news/20200629/riau24_1593411028.png" alt="Logo Perusahaan Kelapa Sawit" class="logo-sawit">
        </h1>

        <div class="data-row">
            <strong>Nama Lengkap:</strong>
            <span>{{ $pegawai['employee_name'] }}</span>
        </div>
        <div class="data-row">
            <strong>Usia Saat Ini:</strong>
            <span>{{ $pegawai['age'] }} tahun</span>
        </div>
        <div class="data-row">
            <strong>Jabatan:</strong>
            <span>{{ $pegawai['position'] }}</span>
        </div>
        <div class="data-row">
            <strong>Tanggal Bergabung:</strong>
            <span>{{ \Carbon\Carbon::parse($pegawai['join_date'])->format('d F Y') }}</span>
        </div>
        <div class="data-row">
            <strong>Masa Kerja:</strong>
            <span>{{ $pegawai['working_duration'] }} hari</span>
        </div>
        <div class="data-row">
            <strong>Gaji Bulanan:</strong>
            <span>{{ $pegawai['salary'] }}</span>
        </div>
        <div class="data-row">
            <strong>Cita-cita Karir:</strong>
            <span>{{ $pegawai['career_goal'] }}</span>
        </div>
        <div class="data-row">
            <strong>Keahlian Utama:</strong>
            <ul class="skills-list">
                @foreach($pegawai['skills'] as $skill)
                    <li>{{ $skill }}</li>
                @endforeach
            </ul>
        </div>

        <div class="info-box">
            {{ $pegawai['information'] }}
        </div>

        <div class="button-container">
            <a href="#" class="pretty-button">Lihat Riwayat Tugas</a>
        </div>
    </div>

</body>
</html>