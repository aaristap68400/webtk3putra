<?php

require_once "db.php";

// get akun
function getAccount($username, $password)
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_account WHERE username = '$username' AND password = '$password'");
    $datas = [];
    while ($row = $getData->fetch_assoc()) {
        $datas[] = $row;
    }
    return $datas;
}

// insert data
function cekNik($nik)
{
    global $conn;
    $conn->query("SELECT * FROM tbl_ppdb WHERE nik = '$nik' ");
    return $conn->affected_rows;
}

function getDataNik($nik)
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_ppdb WHERE nik = '$nik' ");
    $datas = [];
    while ($row = $getData->fetch_assoc()) {
        $datas[] = $row;
    }
    return $datas;
}

function inputDataSiswa($data)
{
    global $conn;
    $date = date('Y-m-d');
    $nama = $data["nama"];
    $nik = $data["nik"];
    $tanggal_lahir = $data["tanggal_lahir"];
    $tempat_lahir = $data["tempat_lahir"];
    $kelamin = $data["kelamin"];
    $no_hp = $data["no_hp"];
    $nama_ortu = $data["nama_ortu"];
    $kelas = $data["kelas"];
    $kk = $data["kk"];
    $akta = $data["akta"];
    $no_pendaftaran = $data["noPendaftaran"];

    // input ke database
    $conn->query("INSERT INTO tbl_ppdb VALUES('','$nik','$no_pendaftaran','$nama','$tempat_lahir','$tanggal_lahir','$kelamin','$nama_ortu','$no_hp','$kk','$akta','$kelas','$date','user')");

    return $conn->affected_rows;
}

// cek kuota ppdb
function getKuota()
{
    global $conn;
    $getKuota = $conn->query("SELECT COUNT(*) AS jumlah FROM tbl_ppdb");
    $kuota = $getKuota->fetch_assoc();
    $sisaKuota = 20 - $kuota["jumlah"];
    return $sisaKuota;
}



// get data ppdb
function getPPDBbyNIK($keyword)
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_ppdb WHERE nik LIKE '%$keyword%'");
    $datas = [];
    while ($row = $getData->fetch_assoc()) {
        $datas[] = $row;
    }
    return $datas;
}

function getPPDB()
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_ppdb");
    $datas = [];
    while ($row = $getData->fetch_assoc()) {
        $datas[] = $row;
    }
    return $datas;
}

function updateDaftarUlang($nik, $tanggal)
{
    global $conn;
    $conn->query("UPDATE tbl_ppdb SET status = 'sudah', tanggal = '$tanggal' WHERE nik = '$nik'");
    return $conn->affected_rows;
}

function hapus($id)
{
    global $conn;
    mysqli_query($conn, "DELETE FROM tbl_ppdb WHERE id= $id");
    return mysqli_affected_rows($conn);
}


function ubah($datas)
{
    global $conn;
    $id                 = $datas["id"];
    $nama               = htmlspecialchars($datas['nama']);
    $nik                = htmlspecialchars($datas['nik']);
    $tanggal_lahir      = htmlspecialchars($datas['tanggal_lahir']);
    $tempat_lahir       = htmlspecialchars($datas['tempat_lahir']);
    $kelamin            = htmlspecialchars($datas['kelamin']);
    $nama_ortu          = htmlspecialchars($datas['nama_ortu']);
    $no_hp              = htmlspecialchars($datas['no_hp']);
    $kelas              = htmlspecialchars($datas['kelas']);
    $updated_by         = $datas["updated_by"];

    $qr = "UPDATE tbl_ppdb SET nama = '$nama', nik = '$nik', tanggal_lahir = '$tanggal_lahir', tempat_lahir = '$tempat_lahir',kelamin = '$kelamin',nama_ortu = '$nama_ortu', no_hp = '$no_hp', kelas = '$kelas', updated_by= '$updated_by' WHERE id = $id";
    mysqli_query($conn, $qr);
    return $conn->affected_rows;
}

function dataEdit($id)
{
    global $conn;
    $query = "SELECT * FROM tbl_ppdb WHERE id = '$id'";
    $getData = mysqli_query($conn, $query);
    $datas = mysqli_fetch_assoc($getData);
    return $datas;
}

// get Account
function getDataAccount()
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_account");
    $datas = [];
    while ($row = $getData->fetch_assoc()) {
        $datas[] = $row;
    }
    return $datas;
}

function getCariAccount($keyword)
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_account WHERE username LIKE '%$keyword%'");
    $datas = [];
    while ($row = $getData->fetch_assoc()) {
        $datas[] = $row;
    }
    return $datas;
}

// insert account

function insertAccount($data)
{
    global $conn;
    $username = $data["user"];
    $password = $data["pass"];
    $conn->query("INSERT INTO tbl_account VALUES('','$username','$password','N')");
    return $conn->affected_rows;
}

// insert news
function insertBerita($data)
{
    global $conn;
    $judul = $data["judul"];
    $isi = $data["isi"];
    $gambar = $data["gambar"];
    $tanggal = $data["tanggal"];
    $pembuat = $data["pembuat"];

    $conn->query("INSERT INTO tbl_news VALUES('','$judul','$isi','$gambar','$tanggal','$pembuat')");
    return $conn->affected_rows;
}

// update news
function updateBerita($data)
{
    global $conn;
    $id = $data["id"];
    $judul = $data["judul"];
    $isi = $data["isi"];
    $gambar = $data["gambar"];

    $conn->query("UPDATE tbl_news SET title = '$judul', content='$isi', gambar='$gambar' WHERE id = $id");
    return $conn->affected_rows;
}

// news
function getNews()
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_news ORDER BY id DESC");
    $datas = [];
    while ($row = $getData->fetch_assoc()) {
        $datas[] = $row;
    }
    return $datas;
}

function getNewsDetail($id)
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_news WHERE id = '$id'");
    $datas = $getData->fetch_assoc();
    return $datas;
}

function hapusnews($id)
{
    global $conn;
    mysqli_query($conn, "DELETE FROM tbl_news WHERE id= $id");
    return mysqli_affected_rows($conn);
}

function hapusdataAccount($id)
{
    global $conn;
    mysqli_query($conn, "DELETE FROM tbl_account WHERE id= $id");
    return mysqli_affected_rows($conn);
}

function updatedataaccount($data)
{
    global $conn;
    $id = $data["id"];
    $username = $data["username"];
    $password = $data["password"];

    $conn->query("UPDATE tbl_account SET username = '$username', password='$password'WHERE id = $id");
    return $conn->affected_rows;
}

function getDataAccountDetail($id)
{
    global $conn;
    $getData = $conn->query("SELECT * FROM tbl_account WHERE id=$id");
    $datas = $getData->fetch_assoc();
    return $datas;
}
