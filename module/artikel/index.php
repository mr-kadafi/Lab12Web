<?php
// Menentukan alamat dasar aplikasi
$scriptDir = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
$scriptDir = rtrim($scriptDir, "/");
$scriptDir = ($scriptDir === "." || $scriptDir === "") ? "" : $scriptDir;

// Menentukan alamat endpoint API
$apiUrl = $scriptDir . "/api/artikel.php";
?>

<div class="artikel-container">

    <div class="artikel-heading">
        <div>
            <h2>Daftar Artikel</h2>
            <p>Menampilkan seluruh artikel yang tersimpan di database.</p>
        </div>

        <a
            href="<?= htmlspecialchars($scriptDir, ENT_QUOTES, "UTF-8") ?>/index.php/artikel/tambah"
            class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    <div id="daftar-artikel" class="artikel-list">
        Memuat data artikel...
    </div>

</div>

<script>
    // Alamat endpoint API
    const apiArtikelUrl = <?= json_encode($apiUrl) ?>;

    // Elemen untuk menampilkan artikel
    const daftarArtikel = document.getElementById("daftar-artikel");

    // Fungsi mengambil data artikel
    async function muatDaftarArtikel() {

        daftarArtikel.textContent = "Memuat data artikel...";

        try {

            const response = await fetch(apiArtikelUrl, {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                }
            });

            const hasil = await response.json();

            if (!response.ok || !hasil.success) {
                throw new Error(
                    hasil.message || "Gagal mengambil data artikel."
                );
            }

            // Mengosongkan daftar sebelumnya
            daftarArtikel.replaceChildren();

            // Memeriksa ketersediaan data
            if (hasil.data.length === 0) {
                daftarArtikel.textContent = "Belum ada data artikel.";
                return;
            }

            // Menampilkan setiap artikel
            hasil.data.forEach(function(artikel) {

                const card = document.createElement("div");
                card.className = "artikel-card";

                const judul = document.createElement("h3");
                judul.textContent = artikel.judul;

                const isi = document.createElement("p");
                isi.textContent = artikel.isi;

                const informasi = document.createElement("small");
                informasi.textContent = "ID Artikel: " + artikel.id;

                card.appendChild(judul);
                card.appendChild(isi);
                card.appendChild(informasi);

                daftarArtikel.appendChild(card);

            });

        } catch (error) {

            daftarArtikel.textContent = error.message;

            console.error("Kesalahan Fetch API:", error);

        }
    }

    // Menjalankan fungsi ketika halaman dibuka
    muatDaftarArtikel();
</script>