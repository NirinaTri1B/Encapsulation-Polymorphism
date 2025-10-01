<?php

// 3.b. Class Induk (Tabungan) & Polymorphism
abstract class Tabungan {
    private $minimum_saldo = 10000; // 3.d. private
    protected $saldo;               // 3.d. protected
    protected $nama_siswa;

    // 3.f. Constructor
    public function __construct($nama, $saldo_awal) {
        $this->nama_siswa = $nama;
        $this->saldo = max($saldo_awal, $this->minimum_saldo); // 3.f. percabangan
    }

    public function cekSaldo() { return $this->saldo; }
    public function getNama() { return $this->nama_siswa; }
    protected function getMinimumSaldo() { return $this->minimum_saldo; }

    // 2. Abstract methods: kontrak OOP tabungan
    abstract public function setorTunai($jumlah);
    abstract public function tarikTunai($jumlah);
    // 3.e. pembatasan akses
    abstract public function tampilkanKepemilikan($siswa_lain);
}

// 3.a. & 3.c. Class Anak (Siswa)
class Siswa extends Tabungan {
    public $nis; // 3.d. public
    
    public function __construct($nama, $saldo_awal, $nis) {
        parent::__construct($nama, $saldo_awal);
        $this->nis = $nis;
    }

    // 3.h. implementasi setor tunai
    public function setorTunai($jumlah) {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            return "Setor Berhasil! Saldo {$this->nama_siswa}: Rp " . number_format($this->saldo, 0, ',', '.');
        }
        return "Setor Gagal. Jumlah harus positif.";
    }

    // 3.h. implementasi tarik tunai (dengan percabangan cek saldo minimal)
    public function tarikTunai($jumlah) {
        if (($this->saldo - $jumlah) >= $this->getMinimumSaldo() && $jumlah > 0) {
            $this->saldo -= $jumlah;
            return "Tarik Berhasil! Saldo {$this->nama_siswa}: Rp " . number_format($this->saldo, 0, ',', '.');
        }
        return "Tarik Gagal. Saldo minimal tidak terpenuhi.";
    }
    
    // 3.e. implementasi pembatasan akses
    public function tampilkanKepemilikan($siswa_lain) {
        if ($this === $siswa_lain) {
            return "Data Sendiri: Saldo Anda Rp " . number_format($this->cekSaldo(), 0, ',', '.');
        }
        return "Akses Ditolak: Ini tabungan {$siswa_lain->getNama()}.";
    }
}

// 3.f. instansiasi dengan Array
$siswa_data = [
    "S001" => new Siswa("Budi Santoso", 50000, "S001"),
    "S002" => new Siswa("Ani Wijaya", 150000, "S002"),
];

// 3.i. fungsi utama CLI menggunakan fopen dan fgets
function run_cli_program($siswa_arr) {
    echo "\n[--- PROGRAM TABUNGAN SEKOLAH (CLI) ---]\n";
    $handle = fopen ("php://stdin","r"); // 3.i. fopen

    // 3.g. Saldo Awal & 3.f. perulangan
    echo "=== Saldo Awal Siswa ===\n";
    foreach ($siswa_arr as $siswa) {
        echo "{$siswa->getNama()} (NIS: {$siswa->nis}): Rp " . number_format($siswa->cekSaldo(), 0, ',', '.') . "\n";
    }
    echo "==========================\n";

    echo "Masukkan NIS Anda (S001/S002) atau 'exit': ";
    $nis_input = strtoupper(trim(fgets($handle))); // 3.i. fgets

    if ($nis_input === 'EXIT') { return; }

    // 3.f. percabangan: Cek NIS valid
    if (!isset($siswa_arr[$nis_input])) {
        echo "NIS tidak ditemukan. Coba lagi.\n";
        fclose($handle);
        run_cli_program($siswa_arr);
        return;
    }

    $siswa_aktif = $siswa_arr[$nis_input];
    echo "\nSelamat datang, {$siswa_aktif->getNama()}!\n";
    
    // 3.f. perulangan transaksi
    while (true) {
        echo "\nPilih aksi:\n1. Setor\n2. Tarik\n3. Cek Saldo Sendiri\n4. Cek Saldo Siswa Lain\n5. Log Out\nMasukkan pilihan: ";
        $pilihan = trim(fgets($handle));

        if ($pilihan == '1') {
            echo "Jumlah setor: ";
            $jumlah = (int)trim(fgets($handle));
            echo $siswa_aktif->setorTunai($jumlah) . "\n"; // 3.h. setor tunai
        } elseif ($pilihan == '2') {
            echo "Jumlah tarik: ";
            $jumlah = (int)trim(fgets($handle));
            echo $siswa_aktif->tarikTunai($jumlah) . "\n"; // 3.h. tarik tunai
        } elseif ($pilihan == '3') {
            echo $siswa_aktif->tampilkanKepemilikan($siswa_aktif) . "\n"; // 3.e. cek saldo sendiri
        } elseif ($pilihan == '4') {
            $siswa_lain_nis = ($nis_input === 'S002') ? 'S001' : 'S002'; 
            echo $siswa_aktif->tampilkanKepemilikan($siswa_arr[$siswa_lain_nis]) . "\n"; // 3.e. cek saldo siswa lain
        } elseif ($pilihan == '5') {
            fclose($handle);
            run_cli_program($siswa_arr);
            return;
        } else {
            echo "Pilihan tidak valid.\n";
        }
    }
}

// Jalankan program
run_cli_program($siswa_data);

?>