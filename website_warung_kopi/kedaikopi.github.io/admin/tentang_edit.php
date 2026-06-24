<?php
session_start();
include "../config/database.php";

$data = mysqli_query($conn, "SELECT * FROM tentang_kami LIMIT 1");
$t = mysqli_fetch_assoc($data);

// fallback jika data kosong
if (!$t) {
  $t = [
    'id' => 1,
    'judul' => '',
    'subjudul' => '',
    'paragraf1' => '',
    'paragraf2' => '',
    'paragraf3' => ''
  ];
}

if (isset($_POST['simpan'])) {
  $judul = $_POST['judul'];
  $subjudul = $_POST['subjudul'];
  $p1 = $_POST['paragraf1'];
  $p2 = $_POST['paragraf2'];
  $p3 = $_POST['paragraf3'];

  mysqli_query($conn, "
    UPDATE tentang_kami SET
      judul='$judul',
      subjudul='$subjudul',
      paragraf1='$p1',
      paragraf2='$p2',
      paragraf3='$p3'
    WHERE id={$t['id']}
  ");

  header("Location: tentang_edit.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Tentang Kami</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 40px;
    }

    .container {
      max-width: 700px;
      margin: auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #555;
    }

    input[type="text"],
    textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      box-sizing: border-box;
      margin-bottom: 18px;
      transition: 0.3s;
    }

    input:focus,
    textarea:focus {
      border-color: #6f4e37;
      outline: none;
      box-shadow: 0 0 0 2px rgba(111,78,55,0.15);
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    button {
      background: #6f4e37;
      color: #fff;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
      transition: 0.3s;
      width: 100%;
    }

    button:hover {
      background: #5c3f2c;
    }

    .note {
      text-align: center;
      font-size: 13px;
      color: #888;
      margin-top: 15px;
    }
  </style>
</head>

<body>

<div class="container">
  <h2>Edit Tentang Kami</h2>

  <form method="post">
    <label>Judul</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($t['judul']); ?>" required>

    <label>Subjudul</label>
    <input type="text" name="subjudul" value="<?= htmlspecialchars($t['subjudul']); ?>" required>

    <label>Paragraf 1</label>
    <textarea name="paragraf1"><?= htmlspecialchars($t['paragraf1']); ?></textarea>

    <label>Paragraf 2</label>
    <textarea name="paragraf2"><?= htmlspecialchars($t['paragraf2']); ?></textarea>

    <label>Paragraf 3</label>
    <textarea name="paragraf3"><?= htmlspecialchars($t['paragraf3']); ?></textarea>

    <button type="submit" name="simpan">💾 Simpan Perubahan</button>
  </form>

  <div class="note">
    Perubahan akan langsung tampil di halaman website
  </div>
</div>

</body>
</html>
