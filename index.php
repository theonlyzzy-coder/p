<?php
// ==========================================
// 1. KONEKSI KE DATABASE
// ==========================================
$conn = mysqli_connect("localhost", "root", "", "ulangan");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$pesan_error = [];
$pesan_sukses = "";

// ==========================================
// 2. PROSES HAPUS DATA
// ==========================================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Cari nama file untuk dihapus dari folder uploads
    $cari = mysqli_query($conn, "SELECT file FROM xyz WHERE id = '$id' OR no = '$id'");
    if ($cari && $data = mysqli_fetch_assoc($cari)) {
        if (!empty($data['file'])) {
            $path = "uploads/" . $data['file'];
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }

    // Hapus data dari tabel xyz (mendukung primary key 'id' maupun 'no')
    $hapus = mysqli_query($conn, "DELETE FROM xyz WHERE id = '$id'");
    if (!$hapus || mysqli_affected_rows($conn) == 0) {
        mysqli_query($conn, "DELETE FROM xyz WHERE no = '$id'");
    }

    header("Location: index.php");
    exit;
}

// ==========================================
// 3. PROSES VALIDASI & SIMPAN FORM
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validasi Nama
    if (empty($_POST["nama"])) {
        $pesan_error[] = "Nama belum diisi!";
    } else {
        $nama = htmlspecialchars(trim($_POST["nama"]));
    }

    // Validasi Email
    if (empty($_POST["email"])) {
        $pesan_error[] = "Email belum diisi!";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan_error[] = "Format email tidak valid!";
        }
    }

    // Validasi Website
    if (empty($_POST["website"])) {
        $pesan_error[] = "Website belum diisi!";
    } else {
        $website = htmlspecialchars(trim($_POST["website"]));
    }

    // Validasi Gender
    if (empty($_POST["gender"])) {
        $pesan_error[] = "Gender belum dipilih!";
    } else {
        $gender = htmlspecialchars($_POST["gender"]);
    }

    // Comment
    $comment = !empty($_POST["comment"]) ? htmlspecialchars(trim($_POST["comment"])) : "";

    // Validasi & Upload File
    $nama_file = "";
    if (isset($_FILES["file"]) && $_FILES["file"]["error"] == 0) {
        $file_name = $_FILES["file"]["name"];
        $file_tmp  = $_FILES["file"]["tmp_name"];
        $folder    = "uploads/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_file = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $file_name);
        move_uploaded_file($file_tmp, $folder . $nama_file);
    } else {
        $pesan_error[] = "File belum diupload!";
    }

    // Simpan ke database jika tidak ada error
    if (empty($pesan_error)) {
        $query = "INSERT INTO xyz (nama, email, website, gender, comment, file) 
                  VALUES ('$nama', '$email', '$website', '$gender', '$comment', '$nama_file')";
        
        $simpan = mysqli_query($conn, $query);

        // Antisipasi jika database memakai kolom 'no' tanpa auto-increment
        if (!$simpan) {
            $cek_max = mysqli_query($conn, "SELECT MAX(no) as max_no FROM xyz");
            $row_max = mysqli_fetch_assoc($cek_max);
            $next_no = ($row_max['max_no']) ? $row_max['max_no'] + 1 : 1;
            $query_alt = "INSERT INTO xyz (no, nama, email, website, gender, comment, file) 
                          VALUES ('$next_no', '$nama', '$email', '$website', '$gender', '$comment', '$nama_file')";
            $simpan = mysqli_query($conn, $query_alt);
        }

        if ($simpan) {
            header("Location: index.php");
            exit;
        } else {
            $pesan_error[] = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}

// ==========================================
// 4. AMBIL DATA DARI DATABASE (SELECT)
// ==========================================
$data = mysqli_query($conn, "SELECT * FROM xyz");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Data XYZ</title>
</head>
<body>

    <h2>Form Input Data</h2>

    <!-- Pesan Error -->
    <?php if (!empty($pesan_error)): ?>
        <div style="color: red;">
            <b>Terjadi Kesalahan:</b><br>
            <?php foreach ($pesan_error as $err): ?>
                - <?php echo $err; ?><br>
            <?php endforeach; ?>
        </div>
        <br>
    <?php endif; ?>

    <!-- Form Input Sederhana -->
    <form action="index.php" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama" value="<?php echo isset($nama) ? $nama : ''; ?>"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td><input type="text" name="email" value="<?php echo isset($email) ? $email : ''; ?>"></td>
            </tr>
            <tr>
                <td>Website</td>
                <td>:</td>
                <td><input type="text" name="website" value="<?php echo isset($website) ? $website : ''; ?>"></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>:</td>
                <td>
                    <input type="radio" name="gender" value="Laki-laki" <?php if (isset($gender) && $gender == "Laki-laki") echo "checked"; ?>> Laki-laki
                    <input type="radio" name="gender" value="Perempuan" <?php if (isset($gender) && $gender == "Perempuan") echo "checked"; ?>> Perempuan
                </td>
            </tr>
            <tr>
                <td>Comment</td>
                <td>:</td>
                <td><textarea name="comment" rows="4" cols="30"><?php echo isset($comment) ? $comment : ''; ?></textarea></td>
            </tr>
            <tr>
                <td>File</td>
                <td>:</td>
                <td><input type="file" name="file"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td>
                    <input type="submit" name="submit" value="Simpan">
                    <input type="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>

    <hr>

    <!-- Tabel Tampil Data (Select) -->
    <h2>Data Tabel XYZ</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Website</th>
            <th>Gender</th>
            <th>Comment</th>
            <th>File</th>
            <th>Aksi</th>
        </tr>

        <?php
        if ($data && mysqli_num_rows($data) > 0) {
            while ($d = mysqli_fetch_assoc($data)) {
                $id_val = isset($d['id']) ? $d['id'] : (isset($d['no']) ? $d['no'] : '');
        ?>
        <tr>
            <td><?php echo $d['nama']; ?></td>
            <td><?php echo $d['email']; ?></td>
            <td><a href="<?php echo $d['website']; ?>" target="_blank"><?php echo $d['website']; ?></a></td>
            <td><?php echo $d['gender']; ?></td>
            <td><?php echo $d['comment']; ?></td>
            <td>
                <?php if (!empty($d['file'])): ?>
                    <a href="uploads/<?php echo $d['file']; ?>" target="_blank">
                        <?php echo $d['file']; ?>
                    </a>
                <?php else: echo "-"; endif; ?>
            </td>
            <td>
                <a href="index.php?hapus=<?php echo $id_val; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="7" align="center">Belum ada data</td>
        </tr>
        <?php
        }
        ?>
    </table>

</body>
</html>
<?php
mysqli_close($conn);
?>
