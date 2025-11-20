document.addEventListener("DOMContentLoaded", () => {

    // === PREVIEW FOTO ===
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

    // === VALIDASI SK (PDF) ===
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

    // === FIELD "LAINNYA" UNTUK PEKERJAAN DAN JABATAN ===
    const pekerjaanSelect = document.getElementById("pekerjaan");
    const pekerjaanLainnya = document.getElementById("pekerjaan_lainnya");
    const jabatanSelect = document.getElementById("jabatan");
    const jabatanLainnya = document.getElementById("jabatan_lainnya");

    function toggleField(selectEl, inputEl) {
        if (!selectEl || !inputEl) return;
        if (selectEl.value === "Lainnya") {
            inputEl.classList.remove("d-none");
            inputEl.setAttribute("required", true);
            inputEl.focus();
        } else {
            inputEl.classList.add("d-none");
            inputEl.removeAttribute("required");
            inputEl.value = "";
        }
    }

    if (pekerjaanSelect) {
        pekerjaanSelect.addEventListener("change", () => toggleField(pekerjaanSelect, pekerjaanLainnya));
    }
    if (jabatanSelect) {
        jabatanSelect.addEventListener("change", () => toggleField(jabatanSelect, jabatanLainnya));
    }

    // === VALIDASI PASSWORD ===
    const form = document.getElementById("registerForm");
    const password = document.querySelector('input[name="password"]');
    const confirm = document.querySelector('input[name="password_confirmation"]');

    function validatePassword(e) {
        const value = password.value;
        const regex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/;

        if (!regex.test(value)) {
            e.preventDefault();
            alert("Password harus minimal 8 karakter dan mengandung huruf serta angka.");
            password.focus();
            return false;
        }

        if (password.value !== confirm.value) {
            e.preventDefault();
            alert("Konfirmasi password tidak cocok.");
            confirm.focus();
            return false;
        }

        return true;
    }

    // === CAPTCHA ===
    let captchaAnswer;
    const captchaText = document.getElementById("captchaValue");
    const captchaInput = document.getElementById("captchaInput");

    function generateCaptcha() {
        const a = Math.floor(Math.random() * 9) + 1;
        const b = Math.floor(Math.random() * 9) + 1;
        captchaText.textContent = `${a} + ${b} = ?`;
        captchaAnswer = a + b;
    }

    generateCaptcha();

    // === EVENT: SUBMIT FORM ===
    form.addEventListener("submit", (e) => {
        const input = parseInt(captchaInput.value);
        if (input !== captchaAnswer) {
            e.preventDefault();
            alert("Jawaban captcha salah!");
            generateCaptcha();
            return;
        }

        // Validasi password
        validatePassword(e);
    });

    // === LOAD DATA WILAYAH ===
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

            if (nextSelect) nextSelect.innerHTML = `<option value="">${placeholder}</option>`;
        } catch (error) {
            console.error("Gagal memuat data:", error);
        }
    }

    // === ALAMAT RUMAH ===
    const provinsi = document.getElementById("provinsi");
    const kabupaten = document.getElementById("kabupaten");
    const kecamatan = document.getElementById("kecamatan");
    const kelurahan = document.getElementById("kelurahan");

    if (provinsi) {
        loadWilayah("/api/wilayah/provinsi", provinsi);
        provinsi.addEventListener("change", () => loadWilayah(`/api/wilayah/kabupaten/${provinsi.value}`, kabupaten, kecamatan));
        kabupaten.addEventListener("change", () => loadWilayah(`/api/wilayah/kecamatan/${kabupaten.value}`, kecamatan, kelurahan));
        kecamatan.addEventListener("change", () => loadWilayah(`/api/wilayah/kelurahan/${kecamatan.value}`, kelurahan));
    }

    // === ALAMAT UNIT KERJA ===
    const provinsiUnit = document.getElementById("provinsi_unit");
    const kabupatenUnit = document.getElementById("kabupaten_unit");
    const kecamatanUnit = document.getElementById("kecamatan_unit");
    const kelurahanUnit = document.getElementById("kelurahan_unit");

    if (provinsiUnit) {
        loadWilayah("/api/wilayah/provinsi", provinsiUnit);
        provinsiUnit.addEventListener("change", () => loadWilayah(`/api/wilayah/kabupaten/${provinsiUnit.value}`, kabupatenUnit, kecamatanUnit));
        kabupatenUnit.addEventListener("change", () => loadWilayah(`/api/wilayah/kecamatan/${kabupatenUnit.value}`, kecamatanUnit, kelurahanUnit));
        kecamatanUnit.addEventListener("change", () => loadWilayah(`/api/wilayah/kelurahan/${kecamatanUnit.value}`, kelurahanUnit));
    }
});
