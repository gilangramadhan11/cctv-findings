<?php
//Cast $_GET['id'] to integer to prevent SQL injection.
//If there is no id given, stop
    require_once '../../../functions/db.php';
    session_start(); 

    $id_panggil = $_GET['id_panggil'];

	$querypanggil="SELECT * FROM panggil WHERE id_panggil = '$id_panggil'";
    $hasilpanggil = mysqli_query($koneksi,$querypanggil);
    $rowpanggil=mysqli_fetch_assoc($hasilpanggil);

    $nama = $rowpanggil['nama'];
    
    $txt=$nama . 'silahkan masuk';
    $txt=htmlspecialchars($txt);
    $txt=rawurlencode($txt);
    $html=file_get_contents('https://translate.google.com.vn/translate_tts?ie=UTF-8&client=tw-ob&q='.$txt.'&tl=id');
    $player="<audio controls='controls' autoplay><source src='data:audio/mpeg;base64,".base64_encode($html)."''></audio>";
    echo $player;
    $query = "UPDATE panggil SET status = 0 WHERE id_panggil = $id_panggil";
    mysqli_query($koneksi,$query);
if (empty($_GET['id'])) {
    exit();
}
?>