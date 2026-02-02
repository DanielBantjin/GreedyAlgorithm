<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>GREEDY ALGORITHM</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .section {
            margin-top: 30px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            padding: 10px 25px;
            background: #0d6efd;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .badge {
            display: inline-block;
            background: #e9f1ff;
            color: #0d6efd;
            padding: 6px 12px;
            border-radius: 20px;
            margin: 4px;
            font-weight: bold;
        }

        .pair {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .pair span {
            width: 120px;
            font-weight: bold;
        }

        .hasil {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: #eef3ff;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Greedy Algorithm</h1>
        <div class="subtitle">Penentuan Rute Terdekat dan Terjauh</div>

        <div class="section">
            <h3>1. Data Titik</h3>

            <label>Nama Titik (pisahkan dengan koma)</label>
            <input type="text" id="titik" value="A,B,C,D,E" oninput="updateBadge()">
            <small>Hanya 1 huruf A–Z. Contoh: A,B,C,D,E</small>

            <div id="badgeTitik"></div>

            <label>Titik Awal</label>
            <select id="awal"></select>

            <label>Titik Akhir</label>
            <select id="akhir"></select>

            <button onclick="buatInputJarak()">Buat Input Jarak</button>
        </div>

        <div class="section">
            <h3>2. Jarak Antar Titik</h3>
            <div id="jarakContainer"></div>
            <button onclick="hitungRute()">Hitung Rute</button>
        </div>

        <div class="section">
            <h3>3. Hasil Perhitungan</h3>
            <div class="hasil">
                <div class="card" id="hasilTerdekat">Rute Terdekat</div>
                <div class="card" id="hasilTerjauh">Rute Terjauh</div>
            </div>
        </div>
    </div>

    <script>
        let matriksJarak = {};

        function updateBadge() {
            const input = document.getElementById("titik");
            const badge = document.getElementById("badgeTitik");

            let raw = input.value.toUpperCase();

            // Ambil HANYA huruf A-Z
            let huruf = raw.match(/[A-Z]/g) || [];

            //input otomatis (,)
            input.value = huruf.join(",");

            // badge
            badge.innerHTML = "";
            huruf.forEach(h => {
                badge.innerHTML += `<span class="badge">${h}</span>`;
            });
        }

        function buatInputJarak() {
            const titik = document.getElementById("titik").value
                .split(",")
                .map(t => t.trim());

            for (let t of titik) {
                if (!/^[A-Z]$/.test(t)) {
                    alert("Nama titik harus 1 huruf A–Z.");
                    return;
                }
            }

            if (titik.length < 2) {
                alert("Minimal harus ada 2 titik.");
                return;
            }

            const container = document.getElementById("jarakContainer");
            container.innerHTML = "";
            matriksJarak = {};

            for (let i = 0; i < titik.length; i++) {
                for (let j = i + 1; j < titik.length; j++) {
                    const a = titik[i], b = titik[j];
                    matriksJarak[`${a}-${b}`] = 1;
                    matriksJarak[`${b}-${a}`] = 1;

                    container.innerHTML += `
                <div class="pair">
                    <span>${a} ↔ ${b}</span>
                    <input type="number" min="1" value="1"
                           onchange="ubahJarak('${a}','${b}', this.value)">
                </div>`;
                }
            }

            isiDropdown(titik);
        }

        function ubahJarak(a, b, nilai) {
            matriksJarak[`${a}-${b}`] = parseInt(nilai);
            matriksJarak[`${b}-${a}`] = parseInt(nilai);
        }

        function isiDropdown(titik) {
            const awal = document.getElementById("awal");
            const akhir = document.getElementById("akhir");
            awal.innerHTML = akhir.innerHTML = "";
            titik.forEach(t => {
                awal.innerHTML += `<option value="${t}">${t}</option>`;
                akhir.innerHTML += `<option value="${t}">${t}</option>`;
            });
        }

        function hitungRute() {
            const titik = document.getElementById("titik").value.split(",");
            const awal = document.getElementById("awal").value;
            const akhir = document.getElementById("akhir").value;

            if (awal === akhir) {
                alert("Titik awal dan titik akhir tidak boleh sama.");
                return;
            }

            fetch('/hitung', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ titik, jarak: matriksJarak, awal, akhir })
            })
                .then(res => res.json())
                .then(data => {
                    document.getElementById("hasilTerdekat").innerHTML =
                        `<b>Rute Terdekat</b><br>${data.terdekat.rute.join(" → ")}<br>Total: ${data.terdekat.total}`;
                    document.getElementById("hasilTerjauh").innerHTML =
                        `<b>Rute Terjauh</b><br>${data.terjauh.rute.join(" → ")}<br>Total: ${data.terjauh.total}`;
                });
        }

        updateBadge();
    </script>

</body>

</html>