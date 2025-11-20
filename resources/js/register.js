document.addEventListener("DOMContentLoaded", () => {
    // === Preview Foto ===
    const fotoInput = document.getElementById("foto_anggota");
    const preview = document.getElementById("preview_foto");
    const placeholder = document.getElementById("placeholder_text");

    if (fotoInput) {
        fotoInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file && file.size < 1024 * 1024) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    preview.src = ev.target.result;
                    preview.classList.remove("d-none");
                    placeholder.classList.add("d-none");
                };
                reader.readAsDataURL(file);
            } else {
                alert("Ukuran foto maksimal 1MB!");
                e.target.value = "";
            }
        });
    }

    // === Validasi SK PDF ===
    const skInput = document.getElementById("sk_jabatan_terakhir");
    if (skInput) {
        skInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file && file.size >= 1024 * 1024) {
                alert("Ukuran PDF maksimal 1MB!");
                e.target.value = "";
            }
        });
    }

    // === Captcha ===
    let captchaAnswer;
    function generateCaptcha() {
        const a = Math.floor(Math.random() * 9) + 1;
        const b = Math.floor(Math.random() * 9) + 1;
        document.getElementById("captchaValue").textContent = `${a} + ${b} = ?`;
        captchaAnswer = a + b;
    }

    generateCaptcha();

    const form = document.getElementById("registerForm");
    form.addEventListener("submit", (e) => {
        const input = parseInt(document.getElementById("captchaInput").value);
        if (input !== captchaAnswer) {
            e.preventDefault();
            alert("Jawaban captcha salah!");
            generateCaptcha();
        }
    });

    // === Fungsi untuk Load Wilayah (Alamat Rumah & Unit Kerja) ===
    async function loadWilayah(url, select, nextSelect = null, placeholder = "Pilih...") {
        try {
            const response = await fetch(url);
            const result = await response.json();
            const data = result.data || [];
            select.innerHTML = `<option value="">${placeholder}</option>`;
            data.forEach((item) => {
                const opt = document.createElement("option");
                opt.value = item.code;
                opt.textContent = item.name;
                select.appendChild(opt);
            });

            // Reset dropdown berikutnya
            if (nextSelect) nextSelect.innerHTML = `<option value="">${placeholder}</option>`;
        } catch (error) {
            console.error("Gagal memuat data:", error);
        }
    }

    // === Alamat Rumah ===
    const provinsi = document.getElementById("provinsi");
    const kabupaten = document.getElementById("kabupaten");
    const kecamatan = document.getElementById("kecamatan");
    const kelurahan = document.getElementById("kelurahan");

    if (provinsi) {
        loadWilayah("/api/wilayah/provinsi", provinsi);
        provinsi.addEventListener("change", () =>
            loadWilayah(`/api/wilayah/kabupaten/${provinsi.value}`, kabupaten, kecamatan)
        );
        kabupaten.addEventListener("change", () =>
            loadWilayah(`/api/wilayah/kecamatan/${kabupaten.value}`, kecamatan, kelurahan)
        );
        kecamatan.addEventListener("change", () =>
            loadWilayah(`/api/wilayah/kelurahan/${kecamatan.value}`, kelurahan)
        );
    }

    // === Alamat Unit Kerja ===
    const provinsiUnit = document.getElementById("provinsi_unit");
    const kabupatenUnit = document.getElementById("kabupaten_unit");
    const kecamatanUnit = document.getElementById("kecamatan_unit");
    const kelurahanUnit = document.getElementById("kelurahan_unit");

    if (provinsiUnit) {
        loadWilayah("/api/wilayah/provinsi", provinsiUnit);
        provinsiUnit.addEventListener("change", () =>
            loadWilayah(`/api/wilayah/kabupaten/${provinsiUnit.value}`, kabupatenUnit, kecamatanUnit)
        );
        kabupatenUnit.addEventListener("change", () =>
            loadWilayah(`/api/wilayah/kecamatan/${kabupatenUnit.value}`, kecamatanUnit, kelurahanUnit)
        );
        kecamatanUnit.addEventListener("change", () =>
            loadWilayah(`/api/wilayah/kelurahan/${kecamatanUnit.value}`, kelurahanUnit)
        );
    }
});
