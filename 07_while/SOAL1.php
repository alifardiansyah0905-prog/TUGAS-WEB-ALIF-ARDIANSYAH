<form method="post">
    Saldo Awal: <input type="number" name="saldo" value="1000000"><br>
    Lama Menabung (bulan): <input type="number" name="bulan"><br>
    <input type="submit" value="Hitung Saldo Akhir">
</form>

<?php
if (isset($_POST['saldo']) && isset($_POST['bulan'])) {
    $saldo = $_POST['saldo'];
    $bulan = $_POST['bulan'];
    $i = 1;

    while ($i <= $bulan) {
        // Hitung bunga bulanan
        if ($saldo < 1100000) {
            $bunga = 0.03 / 12;
        } else {
            $bunga = 0.04 / 12;
        }

        $saldo += $saldo * $bunga; // Tambah bunga
        $saldo -= 9000;            // Kurangi biaya admin
        $i++;
    }

    echo "Saldo akhir setelah $bulan bulan adalah Rp. " . number_format($saldo, 0, ',', '.');
}
?>