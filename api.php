<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$host = "sql201.infinityfree.com";
$user = "if0_43670052";
$pass = "B5cNOF4XkfAns";
$db   = "if0_43670052_logistik";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Koneksi database gagal: " . $conn->connect_error]);
    exit;
}
$conn->set_charset("utf8mb4");

$action = $_GET['action'] ?? '';
$input  = json_decode(file_get_contents("php://input"), true) ?? [];

// =========================================================
// 0. PELACAKAN RESI PUBLIK (TANPA LOGIN UNTUK PELANGGAN)
// =========================================================
if ($action === 'track_resi') {
    $noResi = trim($_GET['no_resi'] ?? $input['no_resi'] ?? '');

    if ($noResi === '') {
        echo json_encode(["status" => "error", "message" => "Silakan masukkan nomor resi terlebih dahulu!"]);
        exit;
    }

    $sql = "SELECT 
                p.id_pengiriman,
                p.id_keluar,
                p.id_kurir,
                p.no_resi,
                p.tanggal_kirim,
                p.status_pengiriman,
                bk.tanggal_keluar,
                bk.jumlah_keluar,
                b.kode_barang,
                b.nama_barang,
                b.satuan,
                k.nama_kategori,
                plg.id_pelanggan,
                plg.nama_pelanggan,
                plg.no_telp_pelanggan,
                plg.alamat_tujuan,
                g.id_gudang,
                g.nama_gudang,
                g.lokasi_gudang
            FROM tb_pengiriman p
            INNER JOIN tb_barang_keluar bk ON p.id_keluar = bk.id_keluar
            INNER JOIN tb_barang b ON bk.kode_barang = b.kode_barang
            LEFT JOIN tb_kategori k ON b.id_kategori = k.id_kategori
            INNER JOIN tb_pelanggan plg ON bk.id_pelanggan = plg.id_pelanggan
            INNER JOIN tb_gudang g ON bk.id_gudang = g.id_gudang
            WHERE p.no_resi = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $noResi);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {
        echo json_encode(["status" => "success", "shipment" => $row]);
    } else {
        echo json_encode(["status" => "error", "message" => "Nomor resi \"$noResi\" tidak ditemukan. Periksa kembali nomor resi Anda."]);
    }
    exit;
}

// =========================================================
// 1. AUTENTIKASI & SESI LOGIN ADMIN / STAF
// =========================================================
if ($action === 'login_admin') {
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';

    if ($username === '' || $password === '') {
        echo json_encode(["status" => "error", "message" => "Username dan password wajib diisi!"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id_pengguna, nama_lengkap, jabatan, username, password FROM tb_pengguna WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $userRow = $stmt->get_result()->fetch_assoc();

    // Mendukung password_hash maupun password teks biasa di database
    if ($userRow && (password_verify($password, $userRow['password']) || $password === $userRow['password'])) {
        unset($userRow['password']);
        $_SESSION['admin_user'] = $userRow;
        echo json_encode(["status" => "success", "user" => $userRow]);
    } else {
        echo json_encode(["status" => "error", "message" => "Username atau password salah!"]);
    }
    exit;
}

if ($action === 'check_session') {
    if (isset($_SESSION['admin_user'])) {
        echo json_encode(["status" => "logged_in", "user" => $_SESSION['admin_user']]);
    } else {
        echo json_encode(["status" => "guest"]);
    }
    exit;
}

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    echo json_encode(["status" => "success"]);
    exit;
}

// =========================================================
// PROTEKSI SESI ADMIN UNTUK DATA INTERNAL & AKSI UBAH DATA
// =========================================================
$protectedActions = [
    'get_all', 'add_kategori', 'save_barang', 'add_masuk', 'add_keluar',
    'update_status', 'add_supplier', 'add_gudang', 'add_pelanggan', 'add_pengguna'
];

if (in_array($action, $protectedActions, true) && !isset($_SESSION['admin_user'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Sesi login admin tidak aktif. Silakan login terlebih dahulu!"]);
    exit;
}

// =========================================================
// 2. AMBIL SEMUA DATA DARI 9 TABEL (KHUSUS ADMIN / STAF)
// =========================================================
if ($action === 'get_all') {
    $tables = ['tb_kategori', 'tb_barang', 'tb_supplier', 'tb_gudang', 'tb_pelanggan', 'tb_barang_masuk', 'tb_barang_keluar', 'tb_pengiriman'];
    $data = [];

    // Ambil tb_pengguna tanpa kolom password demi keamanan
    $resUsr = $conn->query("SELECT id_pengguna, nama_lengkap, jabatan, username FROM tb_pengguna");
    $data['tb_pengguna'] = $resUsr ? $resUsr->fetch_all(MYSQLI_ASSOC) : [];

    foreach ($tables as $t) {
        $res = $conn->query("SELECT * FROM $t");
        $data[$t] = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
    echo json_encode(["status" => "success", "data" => $data]);
    exit;
}

// 3. TAMBAH KATEGORI BARU
if ($action === 'add_kategori') {
    $stmt = $conn->prepare("INSERT INTO tb_kategori (id_kategori, nama_kategori) VALUES (?, ?)");
    $stmt->bind_param("ss", $input['id_kategori'], $input['nama_kategori']);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }
    exit;
}

// 4. SIMPAN BARANG BARU / EDIT BARANG
if ($action === 'save_barang') {
    $mode = $input['mode'];
    $kode = $input['kode_barang'];
    $kat  = $input['id_kategori'];
    $nama = $input['nama_barang'];
    $sat  = $input['satuan'];
    $stok = (int)$input['stok_saat_ini'];
    $min  = (int)$input['stok_minimum'];

    if ($mode === 'add') {
        $stmt = $conn->prepare("INSERT INTO tb_barang (kode_barang, id_kategori, nama_barang, satuan, stok_saat_ini, stok_minimum) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssii", $kode, $kat, $nama, $sat, $stok, $min);
    } else {
        $stmt = $conn->prepare("UPDATE tb_barang SET id_kategori=?, nama_barang=?, satuan=?, stok_saat_ini=?, stok_minimum=? WHERE kode_barang=?");
        $stmt->bind_param("sssiis", $kat, $nama, $sat, $stok, $min, $kode);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }
    exit;
}

// 5. TRANSAKSI BARANG MASUK (+ OTOMATIS TAMBAH STOK)
if ($action === 'add_masuk') {
    $conn->begin_transaction();
    try {
        $jml = (int)$input['jumlah_masuk'];
        $stmt = $conn->prepare("INSERT INTO tb_barang_masuk (id_masuk, tanggal_masuk, kode_barang, id_supplier, id_gudang, id_pengguna, jumlah_masuk) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi",
            $input['id_masuk'], $input['tanggal_masuk'], $input['kode_barang'],
            $input['id_supplier'], $input['id_gudang'], $input['id_pengguna'], $jml
        );
        $stmt->execute();

        $upd = $conn->prepare("UPDATE tb_barang SET stok_saat_ini = stok_saat_ini + ? WHERE kode_barang = ?");
        $upd->bind_param("is", $jml, $input['kode_barang']);
        $upd->execute();

        $conn->commit();
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
    exit;
}

// 6. TRANSAKSI BARANG KELUAR (- KURANGI STOK + BUAT PENGIRIMAN 1:1)
if ($action === 'add_keluar') {
    $conn->begin_transaction();
    try {
        $jml = (int)$input['jumlah_keluar'];
        $stmt = $conn->prepare("INSERT INTO tb_barang_keluar (id_keluar, tanggal_keluar, kode_barang, id_pelanggan, id_gudang, id_pengguna, jumlah_keluar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi",
            $input['id_keluar'], $input['tanggal_keluar'], $input['kode_barang'],
            $input['id_pelanggan'], $input['id_gudang'], $input['id_pengguna'], $jml
        );
        $stmt->execute();

        $upd = $conn->prepare("UPDATE tb_barang SET stok_saat_ini = stok_saat_ini - ? WHERE kode_barang = ?");
        $upd->bind_param("is", $jml, $input['kode_barang']);
        $upd->execute();

        $statusAwal = 'Diproses';
        $pgr = $conn->prepare("INSERT INTO tb_pengiriman (id_pengiriman, id_keluar, id_kurir, no_resi, tanggal_kirim, status_pengiriman) VALUES (?, ?, ?, ?, ?, ?)");
        $pgr->bind_param("ssssss",
            $input['id_pengiriman'], $input['id_keluar'], $input['id_kurir'],
            $input['no_resi'], $input['tanggal_keluar'], $statusAwal
        );
        $pgr->execute();

        $conn->commit();
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
    exit;
}

// 7. UPDATE STATUS PENGIRIMAN
if ($action === 'update_status') {
    $stmt = $conn->prepare("UPDATE tb_pengiriman SET status_pengiriman = ? WHERE id_pengiriman = ?");
    $stmt->bind_param("ss", $input['status_pengiriman'], $input['id_pengiriman']);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }
    exit;
}

// 8. TAMBAH DATA MASTER (SUPPLIER, GUDANG, PELANGGAN, PENGGUNA)
if ($action === 'add_supplier') {
    $stmt = $conn->prepare("INSERT INTO tb_supplier (id_supplier, nama_supplier, no_telp_supplier, alamat_supplier) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $input['id_supplier'], $input['nama_supplier'], $input['no_telp_supplier'], $input['alamat_supplier']);
    echo json_encode($stmt->execute() ? ["status" => "success"] : ["status" => "error", "message" => $stmt->error]);
    exit;
}

if ($action === 'add_gudang') {
    $stmt = $conn->prepare("INSERT INTO tb_gudang (id_gudang, nama_gudang, lokasi_gudang) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $input['id_gudang'], $input['nama_gudang'], $input['lokasi_gudang']);
    echo json_encode($stmt->execute() ? ["status" => "success"] : ["status" => "error", "message" => $stmt->error]);
    exit;
}

if ($action === 'add_pelanggan') {
    $stmt = $conn->prepare("INSERT INTO tb_pelanggan (id_pelanggan, nama_pelanggan, no_telp_pelanggan, alamat_tujuan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $input['id_pelanggan'], $input['nama_pelanggan'], $input['no_telp_pelanggan'], $input['alamat_tujuan']);
    echo json_encode($stmt->execute() ? ["status" => "success"] : ["status" => "error", "message" => $stmt->error]);
    exit;
}

if ($action === 'add_pengguna') {
    $idUser   = strtoupper($input['id_pengguna']);
    $nama     = $input['nama_lengkap'];
    $jabatan  = $input['jabatan'];
    $username = $input['username'];
    $password = $input['password'] ?? '';

    $stmt = $conn->prepare("INSERT INTO tb_pengguna (id_pengguna, nama_lengkap, jabatan, username, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $idUser, $nama, $jabatan, $username, $password);
    echo json_encode($stmt->execute() ? ["status" => "success"] : ["status" => "error", "message" => $stmt->error]);
    exit;
}

echo json_encode(["status" => "error", "message" => "Action tidak dikenal"]);
?>