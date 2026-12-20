<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulasi BMI by ITYOUpartner</title>
    <link rel="icon" href="asset_bmi/Logo_ITYOUpartner.jpg" type="image/">
    <link rel="stylesheet" href="style.css?v=5">
    <!-- Bootstrap hyperlink -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div id="pop-up">
        <div id="popup-content">
          <h2>Selamat Datang <img src="asset_bmi/hand-waving-hand.gif" alt=""></h2>
          <p>
            BMI (Body Mass Index) adalah satuan kalkulasi perhitungan index masa tubuh melalui perhitungan <b>Berat : Tinggi Badan.</b> <br>
            Website berbasis aplikasi ini masih membutuhkan perhatian lebih untuk perkembangannya. Jika ada saran atau kritik yang mendukung untuk perkembangannya pada website berbasis aplikasi ini, anda bisa mengajukannya <a href="https://mailto:hizkiapabungka.workspace@gmail.com">disini</a>.
        </p>
          <button onclick="closePopup()">Lanjutkan</button>
        </div>
      </div>
    <div class="form">
        <br>
        <p><img src="asset_bmi/Logo_ITYOUpartner_remove.png" alt="ITYOUpartner-logo"></p>
        <form action="index.php" method="POST">
            <p>Nama <br> <input type="text" name="nama" placeholder="Isi disini" required></p>
            <p>Berat Badan Kamu (kg) <br> <input type="text" name="bb" placeholder="Isi disini" required></p>
            <p>Tinggi Badan Kamu (cm) <br> <input type="text" name="tb" placeholder="Isi disini" required></p>
            <p class="submit"><br><input type="submit" value="Hitung"></p>
        </form>
        <br>
    </div>
    <br>
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $berat = $_POST['bb'];
        $tinggi = $_POST['tb'];
        $ngubahMeter = $tinggi / 100;
        $bmi = $berat / ($ngubahMeter * $ngubahMeter);

        // Output Text
        echo "<br>";
        echo "<h2 style='color: #00809D; text-align: center;'>Hasil Perhitungan BMI</h2>";
        echo "<br>";
        echo "<p style='text-align: center;'>Hi <span style='color: #00809D;'><b> $nama </b></span> ini hasil Kalkulasi BMI kamu.</p>";
        echo "<p style='text-align: center;'>Berat Badan: " . $berat . " kg<br></p>";
        echo "<p style='text-align: center;'>Tinggi Badan: " . $tinggi . " cm<br></p>";
        echo "<p style='text-align: center;'>BMI: <span style='color: #00809D;'>" . $bmi . "</span><br></p>";

        // Selisih Ideal - Rikues Repisi
        $selisih = 0;
        // buat sikurus
        if ($bmi < 18.5) {
            $selisih = $bmi - 18.5;
            $selisih = "<span style='color: red;'>$selisih</span>";
            } else
        // Buat si ideal
        if ($bmi >= 18.5 && $bmi < 25) {
            $selisih = "<span style='color: green;'>0</span>";
            } 
        // umum
        if ($bmi > 24.9) {
            $selisih = $bmi - 24.9;
            $selisih = "<span style='color: red;'>+$selisih</span>";
        }
        echo "<p style='text-align: center;'>Selisih Skor <span style='color: green;'>Ideal</span> = <span> $selisih</span></p>";

        // Logika BMI
        // Kategori Kurus
        if ($bmi < 18.5) {
        $kategori = "<span style='color: #4A90E2; text-align: center;'><b>Kurus</b></span> <br><br> Pesan: <br> <span style='color: #00809D;'> <i style='margin-left: 50px; margin-right: 50px;'>Berat badan Anda berada di bawah rentang ideal.
        Jangan berkecil hati—ini bisa menjadi awal untuk lebih memperhatikan asupan nutrisi dan pola hidup sehat. Dengan gizi seimbang dan kebiasaan yang baik, tubuh Anda bisa menjadi lebih kuat dan bertenaga 💪 </i></span>";
        } else
        // Kategori Ideal
        if ($bmi >= 18.5 && $bmi < 25) {
        $kategori = "<span style='color: #27AE60; text-align: center;'><b>Ideal</b></span> <br><br> Pesan: <br> <span style='color: #00809D;'> <i style='margin-left: 50px; margin-right: 50px;'> Selamat! Berat badan Anda berada dalam rentang ideal.
        Pertahankan pola makan sehat dan gaya hidup aktif yang sudah Anda jalani. Konsistensi adalah kunci untuk menjaga kesehatan jangka panjang 🌱 </i></span>";
        } else
        // Kategori Gemuk
        if ($bmi >= 25 && $bmi < 30) {
        $kategori = "<span style='color: #F39C12; text-align: center;'<b>Gemuk</b></span> <br><br> Pesan: <br> <span style='color: #00809D;'> <i style='margin-left: 50px; margin-right: 50px;'>Berat badan Anda sedikit di atas rentang ideal.
        Ini adalah momen yang tepat untuk mulai menerapkan pola hidup yang lebih sehat. Perubahan kecil seperti aktivitas fisik rutin dan pengaturan makan dapat membawa dampak besar 🚶‍♂️ </i></span>";
        } else
        // Kategori Obesitas Kelas I
        if ($bmi >= 30 && $bmi < 35) {
        $kategori = "<span style='color: #E74C3C; text-align: center;'><b>Obesitas Kelas I </b></span> <br><br> Pesan: <br> <span style='color: #00809D;'> <i style='margin-left: 50px; margin-right: 50px;'>Berat badan Anda termasuk dalam obesitas tingkat awal.
        Jangan putus asa—langkah kecil yang dilakukan secara konsisten dapat membawa perubahan positif. Mulailah dengan gaya hidup sehat dan, bila perlu, konsultasikan dengan tenaga kesehatan 🤝 </i></span>";
        } else
        // Kategori Obesitas Kelas II
        if ($bmi >= 35 && $bmi < 40) {
        $kategori = "<span style='color: #C0392B; text-align: center;'><b>Obesitas Kelas II</b></span> <br><br> Pesan: <br> <span style='color: #00809D;'> <i style='margin-left: 50px; margin-right: 50px;'>Berat badan Anda berada pada obesitas tingkat lanjut.
        Kondisi ini perlu perhatian lebih serius, namun perubahan tetap sangat mungkin dilakukan. Dukungan dari lingkungan sekitar dan tenaga medis dapat membantu Anda mencapai kondisi tubuh yang lebih sehat 🌟 </i></span>";
        } else 
        // Kategori Obesitas Kelas III
        {
        $kategori = "<span style='color: #800000; text-align: center;'<b >Obesitas Kelas III</b></span> <br><br> Pesan: <br> <span style='color: #00809D;'> <i style='margin-left: 50px; margin-right: 50px;'>Berat badan Anda berada pada tingkat obesitas berat.
        Kesehatan adalah prioritas utama. Jangan ragu untuk mencari bantuan profesional. Dengan pendampingan yang tepat dan komitmen yang kuat, perubahan menuju hidup yang lebih sehat selalu mungkin ❤️ </i></span>";
        }
        echo "<p style='text-align: center;'>Kategori Output: $kategori </p> ";
}
?>
<footer>
        <div class="footer-contact">
            <h2>Contact Us</h2>
            <p><img src="asset_bmi/Email.png" alt="" class="footer-contact_image">hizkiapabungka.workspace@gmail.com | <a href="mailto:hizkiapabungka.workspace@gmail.com">Click Here</a></p>
            <p><img src="asset_bmi/callphone.png" alt="" class="footer-contact_image">+62 82153389005</p>
            <a href="https://instagram.com/hazzedo"><img src="asset_bmi/instagram.png" alt="" class="contact-image-highlight"></a>
            <a href="https://discord.gg/5fECnZNARp"><img src="asset_bmi/discord.png" alt="" class="contact-image-highlight"></a>
            <a href="https://www.linkedin.com/in/hizkiaasfripabungka"><img src="asset_bmi/linkedin.png" alt="" class="contact-image-highlight"></a>

            <div class="footer-contribution">
                <h2>Our Contribution</h2>
                <img src="asset_bmi/Logo_ITYOUpartner.jpg" alt="" class="footer-contribution_img" title="ITYOUpartner">
                <img src="asset_bmi/phoblaz.jpg" alt="" class="footer-contribution_img" title="Phoblaz">
            </div>
        </div>
        <div class="footer-copyright">
            <p style="">&copy; Copyright Reserved By <b>Hizkia<b> & <b>ITYOUpartner</b>, 2026</p>
        </div>
</footer>


    <script src="script.js"></script>

    <!-- Bootstrap Hyperlink -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
</body>
</html>