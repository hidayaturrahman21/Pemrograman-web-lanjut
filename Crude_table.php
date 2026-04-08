<?php
session_start();

if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = array();
}

if (isset($_POST['tambah'])) {

    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $kelas = $_POST['kelas'];

    $_SESSION['mahasiswa'][] = [
        "nama" => $nama,
        "prodi" => $prodi,
        "kelas" => $kelas
    ];
}


if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['mahasiswa'][$id]);
}
if (isset($_POST['edit'])) {

    $id = $_POST['id'];

    $_SESSION['mahasiswa'][$id] = [
        "nama" => $_POST['nama'],
        "prodi" => $_POST['prodi'],
        "kelas" => $_POST['kelas']
    ];
}
?>

<html>

<head>
    <title>Belajar Tabel HTML</title>

    <link rel="stylesheet" href="jquery.dataTables.min.css">

    <script src="jquery-3.7.0.min (1).js"></script>
    <script src="jquery.dataTables.min (1).js"></script>

</head>

<body>

    <h2>Input Data Mahasiswa</h2>

    <form method="POST">

        <input type="text" name="nama" placeholder="Nama" required>

        <input type="text" name="prodi" placeholder="Prodi" required>

        <input type="text" name="kelas" placeholder="Kelas" required>

        <button type="submit" name="tambah">Tambah</button>

    </form>

    <br><br>

    <table border="1" cellpadding="10" id="table1">

        <thead>
            <tr>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php
            if (!empty($_SESSION['mahasiswa'])) {
                foreach ($_SESSION['mahasiswa'] as $id => $data) {
            ?>

                    <tr>

                        <td><?php echo $data['nama']; ?></td>
                        <td><?php echo $data['prodi']; ?></td>
                        <td><?php echo $data['kelas']; ?></td>

                        <td>

                            <a href="?edit=<?php echo $id; ?>">Edit</a>
                            |
                            <a href="?hapus=<?php echo $id; ?>">Hapus</a>

                        </td>

                    </tr>

            <?php
                }
            }
            ?>

        </tbody>

    </table>

    <?php
    if (isset($_GET['edit'])) {

        $id = $_GET['edit'];
        $data = $_SESSION['mahasiswa'][$id];
    ?>

        <h3>Edit Data</h3>

        <form method="POST">

            <input type="hidden" name="id" value="<?php echo $id; ?>">

            Nama :
            <input type="text" name="nama" value="<?php echo $data['nama']; ?>">

            Prodi :
            <input type="text" name="prodi" value="<?php echo $data['prodi']; ?>">

            Kelas :
            <input type="text" name="kelas" value="<?php echo $data['kelas']; ?>">

            <button type="submit" name="edit">Simpan</button>

        </form>

    <?php
    }
    ?>

    <script>
        $(document).ready(function() {
            $('#table1').DataTable();
        });
    </script>

</body>

</html>
