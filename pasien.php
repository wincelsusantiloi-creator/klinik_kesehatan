<?php
include 'config.php';

// Tambah Data
if(isset($_POST['tambah'])){

    $nama   = mysqli_real_escape_string($conn,$_POST['nama']);
    $umur   = mysqli_real_escape_string($conn,$_POST['umur']);
    $alamat = mysqli_real_escape_string($conn,$_POST['alamat']);
    $no_hp  = mysqli_real_escape_string($conn,$_POST['no_hp']);

    mysqli_query($conn,"INSERT INTO pasien(nama,umur,alamat,no_hp)
    VALUES('$nama','$umur','$alamat','$no_hp')");

    header("Location: pasien.php");
    exit;
}

// Ambil Data
$data = mysqli_query($conn,"SELECT * FROM pasien ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pasien</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:linear-gradient(135deg,#4facfe,#00f2fe);
padding:40px;
}

.container{
max-width:1100px;
margin:auto;
background:#fff;
padding:25px;
border-radius:15px;
box-shadow:0 10px 20px rgba(0,0,0,.2);
}

h2{
text-align:center;
margin-bottom:20px;
}

.menu{
display:flex;
gap:10px;
margin-bottom:20px;
}

.btn{
padding:10px 18px;
border:none;
border-radius:8px;
color:white;
text-decoration:none;
cursor:pointer;
font-weight:bold;
}

.kembali{
background:#007bff;
}

.tambah{
background:#28a745;
}

.form{
display:none;
background:#f8f8f8;
padding:20px;
border-radius:10px;
margin-bottom:20px;
}

.form input{
width:100%;
padding:10px;
margin:8px 0;
border:1px solid #ccc;
border-radius:5px;
}

.form button{
background:#28a745;
color:white;
padding:10px;
border:none;
border-radius:5px;
cursor:pointer;
width:100%;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#007bff;
color:white;
padding:10px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

.edit{
background:#28a745;
color:white;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
}

.hapus{
background:#dc3545;
color:white;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
}

</style>

<script>
function tampilForm(){
    var form=document.getElementById("formTambah");

    if(form.style.display=="block"){
        form.style.display="none";
    }else{
        form.style.display="block";
    }
}
</script>

</head>

<body>

<div class="container">

<h2>Data Pasien</h2>

<div class="menu">

<a href="dashboard.php" class="btn kembali">← Kembali</a>

<button class="btn tambah" onclick="tampilForm()">
+ Tambah Pasien
</button>

</div>

<div class="form" id="formTambah">

<form method="POST">

<input type="text" name="nama" placeholder="Nama Pasien" required>

<input type="number" name="umur" placeholder="Umur" required>

<input type="text" name="alamat" placeholder="Alamat" required>

<input type="text" name="no_hp" placeholder="No HP" required>

<button type="submit" name="tambah">Simpan</button>

</form>

</div>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Umur</th>
<th>Alamat</th>
<th>No HP</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>
<td><?= $row['nama']; ?></td>
<td><?= $row['umur']; ?></td>
<td><?= $row['alamat']; ?></td>
<td><?= $row['no_hp']; ?></td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>" class="edit">Edit</a>

<a href="hapus.php?id=<?= $row['id']; ?>"
class="hapus"
onclick="return confirm('Yakin ingin menghapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>