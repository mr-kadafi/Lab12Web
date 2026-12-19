<?php
// Menentukan alamat dasar aplikasi
$_SESSION['csrf_token'] = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));

$scriptDir = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
$scriptDir = rtrim($scriptDir, "/");
$scriptDir = ($scriptDir === "." || $scriptDir === "") ? "" : $scriptDir;

// Menentukan alamat endpoint API
$apiUrl = $scriptDir . "/api/artikel.php";
?>

<div class="artikel-form-container">

    <div class="artikel-form-heading">
        <h2>Tambah Artikel</h2>
        <p>Silakan masukkan judul dan isi artikel yang ingin ditambahkan.</p>
    </div>

    <form id="form-artikel">

        <div class="form-group">
            <label for="judul">Judul Artikel</label>

            <input
                type="text"
                id="judul"
                name="judul"
                placeholder="Masukkan judul artikel"
                required>
        </div>

        <div class="form-group">
            <label for="isi">Isi Artikel</label>

            <textarea
                id="isi"
                name="isi"
                rows="7"
                placeholder="Masukkan isi artikel"
                required></textarea>
        </div>

        <div class="artikel-form-actions">

            <button type="submit" id="btn-simpan" class="btn btn-primary">
                Simpan Artikel
            </button>

            <a
                href="<?= htmlspecialchars($scriptDir, ENT_QUOTES, "UTF-8") ?>/index.php/artikel/index"
                class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

    <div id="pesan-artikel" role="status" aria-live="polite"></div>

</div>

<script>
    // Alamat endpoint API
    const apiTambahArtikel = <?= json_encode($apiUrl) ?>;
    const csrfToken = <?= json_encode($_SESSION['csrf_token']) ?>;

    // Mengambil elemen form
    const formArtikel = document.getElementById("form-artikel");
    const tombolSimpan = document.getElementById("btn-simpan");
    const pesanArtikel = document.getElementById("pesan-artikel");

    // Mengirim data artikel menggunakan Fetch API
    formArtikel.addEventListener("submit", async function(event) {

        event.preventDefault();

        const dataArtikel = {
            judul: document.getElementById("judul").value.trim(),
            isi: document.getElementById("isi").value.trim()
        };

        // Validasi input
        if (dataArtikel.judul === "" || dataArtikel.isi === "") {
            pesanArtikel.textContent = "Judul dan isi artikel wajib diisi.";
            pesanArtikel.className = "artikel-message error";
            return;
        }

        tombolSimpan.disabled = true;
        tombolSimpan.textContent = "Menyimpan...";
        pesanArtikel.textContent = "";

        try {

            const response = await fetch(apiTambahArtikel, {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-Token": csrfToken
                },

                body: JSON.stringify(dataArtikel)
            });

            const hasil = await response.json();

            if (!response.ok || !hasil.success) {
                throw new Error(
                    hasil.message || "Artikel gagal ditambahkan."
                );
            }

            pesanArtikel.textContent = hasil.message;
            pesanArtikel.className = "artikel-message success";

            // Mengosongkan form setelah berhasil
            formArtikel.reset();

            // Menampilkan ID artikel yang berhasil disimpan
            pesanArtikel.textContent += " ID Artikel: " + hasil.data.id;

        } catch (error) {

            pesanArtikel.textContent = error.message;
            pesanArtikel.className = "artikel-message error";

            console.error("Kesalahan Fetch API POST:", error);

        } finally {

            tombolSimpan.disabled = false;
            tombolSimpan.textContent = "Simpan Artikel";

        }

    });
</script>