document.addEventListener("DOMContentLoaded", () => {

    // === FOTO ZOOM ===
    const foto = document.getElementById("d_foto");
    const zoom = document.getElementById("zoomFotoImg");

    if (foto) {
        foto.addEventListener("click", () => {
            zoom.src = foto.src;
        });
    }

    // === DATATABLES ===
    let table = $('#anggota-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/anggota/data",

        columns: [
            {
                data: 'user_id',
                orderable: false,
                searchable: false,
                render: function (data) {
                    return `<input type="checkbox" class="row-check" value="${data}">`;
                }
            },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false },
            { data: 'nama', name: 'nama' },
            { data: 'email', name: 'email' },
            { data: 'masa_aktif', name: 'masa_aktif' },
            { data: 'status', name: 'status' },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });

    // === SELECT ALL ===
    document.getElementById("select-all").addEventListener("click", function () {
        let checked = this.checked;
        document.querySelectorAll(".row-check").forEach(cb => cb.checked = checked);
    });

    // === BULK STATUS ===
    document.getElementById("bulk-activate").addEventListener("click", function () {
        updateBulkStatus("Aktif");
    });

    document.getElementById("bulk-deactivate").addEventListener("click", function () {
        updateBulkStatus("Tidak Aktif");
    });

    function updateBulkStatus(status) {
        let ids = $(".row-check:checked").map(function () {
            return $(this).val();
        }).get();

        if (ids.length === 0) {
            alert("Pilih minimal satu data!");
            return;
        }

        $.post("/admin/anggota/bulk-status", {
            ids: ids,
            status: status,
            _token: document.querySelector('meta[name="csrf-token"]').content
        }, function () {
            table.ajax.reload(null, false);
            alert("Status berhasil diperbarui!");
        });
    }

    // === FILTER STATUS ===
    document.getElementById('filter_status').addEventListener('change', function () {
        let value = this.value;
        table.column(5).search(value).draw();
    });

    // === SHOW DETAIL (MODAL) ===
   $(document).on("click", ".btn-detail", function () {

    let id = $(this).data("id"); // Ambil ID

    $.get("/admin/anggota/" + id + "/detail", function (data) {

        // USER
		$("#d_no_kta").text(data.no_kta_user);
        $("#d_nama").text(data.nama_user);
        $("#d_email").text(data.email_user);

        // PRIBADI
        $("#d_tempat_lahir").text(data.tempat_lahir);
        $("#d_tanggal_lahir").text(data.tanggal_lahir);
        $("#d_jenis_kelamin").text(data.jenis_kelamin);
        $("#d_agama").text(data.agama);
        $("#d_nik").text(data.nik);

        // ALAMAT
        $("#d_alamat_rumah").text(data.alamat_rumah);
        $("#d_kelurahan").text(data.kelurahan);
        $("#d_kecamatan").text(data.kecamatan);
        $("#d_kabupaten").text(data.kabupaten);
        $("#d_provinsi").text(data.provinsi);
		
		// pekerjaan
        $("#d_pekerjaan").text(data.pekerjaan);
        $("#d_jabatan").text(data.jabatan);
        $("#d_pangkat").text(data.pangkat_gol_grade);
        $("#d_tmt").text(data.tmt_awal_tata_usaha);

        // UNIT KERJA
        $("#d_unit_kerja").text(data.unit_kerja);
        $("#d_instansi").text(data.instansi);
        $("#d_alamat_unit").text(data.alamat_unit_kerja);
        $("#d_kelurahan_unit").text(data.kelurahan_unit);
        $("#d_kecamatan_unit").text(data.kecamatan_unit);
        $("#d_kabupaten_unit").text(data.kabupaten_unit);
        $("#d_provinsi_unit").text(data.provinsi_unit);

        // FOTO
        if (data.foto_anggota) {
            $("#d_foto").attr("src", data.foto_anggota).show();
        } else {
            $("#d_foto").hide();
        }

        // SK
        if (data.sk_jabatan_terakhir) {
            $("#d_sk").html(`
                <a href="${data.sk_jabatan_terakhir}" class="btn btn-sm btn-primary" target="_blank">
                    Lihat SK
                </a>
            `);
        } else {
            $("#d_sk").text("-");
        }

        $("#modalDetail").modal("show");

    });

});


});
