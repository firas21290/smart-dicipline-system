<?php include 'config.php'; require_login(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Input</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container">
<h2>Input Pelanggaran</h2>

<form method="POST">

    <input 
        type="text"
        name="nama" 
        placeholder="Nama Siswa" 
        required
    >

    <input 
        type="text" 
        name="no_ortu" 
        placeholder="Nomor WhatsApp Ortu (62xxxx)" 
        required
    >

    <select name="pelanggaran_id">

        <?php
        $data = $pdo->query("SELECT * FROM pelanggaran_master");

        foreach($data as $d){

            echo "<option value='{$d['id']}'>
                    {$d['nama_pelanggaran']} ({$d['poin']})
                  </option>";
        }
        ?>

    </select>

    <button name="save">Simpan</button>

</form>

<?php

if(isset($_POST['save'])){

    $id = $_POST['pelanggaran_id'];

    $stmt = $pdo->prepare("SELECT * FROM pelanggaran_master WHERE id=?");
    $stmt->execute([$id]);

    $p = $stmt->fetch();



    // =========================
    // SIMPAN DATABASE
    // =========================

    $stmt = $pdo->prepare("
        INSERT INTO pelanggaran
        (nama_siswa, no_ortu, pelanggaran_id, poin)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['nama'],
        $_POST['no_ortu'],
        $id,
        $p['poin']
    ]);



    // =========================
    // TOTAL POIN SISWA
    // =========================

    $stmtTotal = $pdo->prepare("
        SELECT SUM(poin) as total_poin
        FROM pelanggaran
        WHERE nama_siswa=?
    ");

    $stmtTotal->execute([$_POST['nama']]);

    $total = $stmtTotal->fetch();

    $total_poin = $total['total_poin'];



    // =========================
    // STATUS
    // =========================

    $status = "✅ Aman";

    if($total_poin >= 100){

        $status = "❌ 100 Poin Tercapai - Rekomendasi Dikeluarkan";

    }
    elseif($total_poin >= 80){

        $status = "⚠️ Peringatan 2";

    }
    elseif($total_poin >= 60){

        $status = "⚠️ Peringatan 1";

    }



    // =========================
    // TOKEN FONNTE
    // =========================

    $token = "oHUVkTZJD8mVX38pvbFj";



    // =========================
    // NOMOR WALI KELAS
    // =========================

    $wali_kelas = "6281245380973";



    // =========================
    // KIRIM WA HANYA >= 60
    // =========================

    if($total_poin >= 60){

        $pesan =
        "📢 Pemberitahuan Pelanggaran Siswa\n\n".
        "Nama Siswa : ".$_POST['nama']."\n".
        "Pelanggaran : ".$p['nama_pelanggaran']."\n".
        "Poin Pelanggaran : ".$p['poin']."\n".
        "Total Poin : ".$total_poin."\n".
        "Status : ".$status."\n\n".
        "Mohon perhatian orang tua/wali.";





        // =========================
        // CURL
        // =========================

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));





        // =========================
        // KIRIM KE ORANG TUA
        // =========================

        $data1 = [
            'target' => $_POST['no_ortu'],
            'message' => $pesan,
        ];

        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data1));

        curl_exec($curl);





        // =========================
        // KIRIM KE WALI KELAS
        // =========================

        $data2 = [
            'target' => $wali_kelas,
            'message' => $pesan,
        ];

        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data2));

        curl_exec($curl);

        curl_close($curl);

        echo "<p>✅ WhatsApp terkirim karena total poin sudah ".$total_poin."</p>";

    } else {

        echo "<p>✅ Data berhasil disimpan. Total poin masih ".$total_poin."</p>";

    }
}

?>

</div>
</body>
</html>