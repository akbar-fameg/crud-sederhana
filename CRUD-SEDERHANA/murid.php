<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="text"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 15px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }
        .Tambah {
            background-color: #12c7f5;
            color: #fff;
        }
        .Hapus {
            background-color: #dc3545;
            color: #fff;
        }
        .Simpan {
            background-color: #28a745;
            color: #fff;
        }
        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 4px;
            display: none;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #04c121;
            color: white;
        }
        .actions button {
            margin-right: 5px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>CRUD Data Murid</h2>

        <div id="message" class="message"></div>

        <input type="hidden" id="editNisn" value="">
        <input type="text" id="nisn" placeholder="Masukan NISN...">
        <input type="text" id="nama" placeholder="Masukan Nama...">
        <input type="text" id="kelas" placeholder="Masukan Kelas...">

        <button id="submitButton" class="Tambah" type="button" onclick="tambahData()">Tambah Data</button>
        <button id="cancelButton" class="Hapus" type="button" onclick="cancelEdit()" style="display:none; margin-left:10px;">Batal</button>

        <table id="dataTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NISN</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelData"></tbody>
        </table>
    </div>
    <script>
        $(document).ready(function() {
            tampilData();
        });

        function showMessage(text, type) {
            var $message = $('#message');
            $message.removeClass('success error').addClass(type).text(text).slideDown();
            setTimeout(function() {
                $message.slideUp();
            }, 3000);
        }

        function resetForm() {
            $('#editNisn').val('');
            $('#nisn').val('');
            $('#nama').val('');
            $('#kelas').val('');
            $('#submitButton').text('Tambah Data');
            $('#cancelButton').hide();
        }

        function tampilData() {
            $.ajax({
                url: 'tampil.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    var tabelData = '';
                    $.each(data, function(index, item) {
                        tabelData += '<tr>';
                        tabelData += '<td>' + (index + 1) + '</td>';
                        tabelData += '<td>' + item.nisn + '</td>';
                        tabelData += '<td>' + item.nama + '</td>';
                        tabelData += '<td>' + item.kelas + '</td>';
                        tabelData += '<td class="actions">';
                        tabelData += '<button class="Simpan" onclick="editData(\'' + item.nisn + '\')">Edit</button>';
                        tabelData += '<button class="Hapus" onclick="hapusData(\'' + item.nisn + '\')">Hapus</button>';
                        tabelData += '</td>';
                        tabelData += '</tr>';
                    });
                    $('#tabelData').html(tabelData);
                },
                error: function() {
                    showMessage('Gagal mengambil data dari server.', 'error');
                }
            });
        }

        function tambahData() {
            var originalNisn = $('#editNisn').val().trim();
            var nisn = $('#nisn').val().trim();
            var nama = $('#nama').val().trim();
            var kelas = $('#kelas').val().trim();

            if (!nisn || !nama || !kelas) {
                showMessage('Semua field harus diisi.', 'error');
                return;
            }

            var data = {
                nisn: nisn,
                nama: nama,
                kelas: kelas
            };

            if (originalNisn) {
                data.originalNisn = originalNisn;
            }

            $.ajax({
                url: 'simpan.php',
                type: 'POST',
                dataType: 'json',
                data: data,
                success: function(response) {
                    if (response.success) {
                        showMessage(response.message, 'success');
                        resetForm();
                        tampilData();
                    } else {
                        showMessage(response.error || 'Gagal menyimpan data.', 'error');
                    }
                },
                error: function(xhr) {
                    var resp = xhr.responseJSON;
                    showMessage((resp && resp.error) ? resp.error : 'Terjadi kesalahan server.', 'error');
                }
            });
        }

        function editData(nisn) {
            $.ajax({
                url: 'tampil.php',
                type: 'GET',
                dataType: 'json',
                data: { nisn: nisn },
                success: function(item) {
                    if (item && item.nisn) {
                        $('#editNisn').val(item.nisn);
                        $('#nisn').val(item.nisn);
                        $('#nama').val(item.nama);
                        $('#kelas').val(item.kelas);
                        $('#submitButton').text('Update Data');
                        $('#cancelButton').show();
                    } else {
                        showMessage('Data tidak ditemukan.', 'error');
                    }
                },
                error: function() {
                    showMessage('Gagal memuat data untuk diedit.', 'error');
                }
            });
        }

        function hapusData(nisn) {
            if (!confirm('Yakin ingin menghapus data ini?')) {
                return;
            }

            $.ajax({
                url: 'hapus.php',
                type: 'POST',
                dataType: 'json',
                data: { nisn: nisn },
                success: function(response) {
                    if (response.success) {
                        showMessage(response.message, 'success');
                        tampilData();
                        resetForm();
                    } else {
                        showMessage(response.error || 'Gagal menghapus data.', 'error');
                    }
                },
                error: function(xhr) {
                    var resp = xhr.responseJSON;
                    showMessage((resp && resp.error) ? resp.error : 'Terjadi kesalahan server.', 'error');
                }
            });
        }

        function cancelEdit() {
            resetForm();
        }
    </script>
</body>
</html>
