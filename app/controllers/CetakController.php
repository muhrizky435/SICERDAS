<?php
session_start();
require_once("../config/Koneksi.php");
require_once("../library/fpdf.php");

// Koneksi DB
$db = new Koneksi();
$conn = $db->getKoneksi();

// Ambil ID user dari session
$id_user = $_SESSION['id_user'] ?? null;
$biodata = [
    'nama'   => 'Tidak ada data',
    'umur'   => '-',
    'jk'     => '-',
    'sekolah' => '_',
    'kelas'   => '_',
    'no_hp'  => '-',
    'alamat' => '-'
];

if ($id_user) {
    $stmt = $conn->prepare("SELECT nama, umur, jenis_kelamin AS jk, sekolah, kelas, no_hp, alamat FROM data_user WHERE id_user = :id_user ORDER BY created_at DESC LIMIT 1");
    $stmt->bindParam(":id_user", $id_user);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($data) {
        $biodata = $data;
    }
}

// Ambil hasil screening dari POST
$hasil = [
    'anxietas_score' => $_POST['anxietas_score'] ?? "-",
    'status_anxietas'=> $_POST['status_anxietas'] ?? "-",
    'depresi_score'  => $_POST['depresi_score'] ?? "-",
    'status_depresi' => $_POST['status_depresi'] ?? "-",
    'saran'        => $_POST['saran'] ?? "-"
];

// === Generate PDF ===
$pdf = new FPDF();
$pdf->AddPage();

// Header
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'HASIL SCREENING KESEHATAN MENTAL',0,1,'C');
$pdf->Ln(5);

// Biodata User
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Biodata Pengguna',0,1);

$pdf->SetFont('Arial','',11);
$pdf->Cell(50,8,'Nama',0,0); 
$pdf->Cell(0,8,': '.$biodata['nama'],0,1);

$pdf->Cell(50,8,'Umur',0,0); 
$pdf->Cell(0,8,': '.$biodata['umur'].' tahun',0,1);

$pdf->Cell(50,8,'Jenis Kelamin',0,0);
$pdf->Cell(0,8,': '.$biodata['jk'],0,1);

$pdf->Cell(50,8,'Sekolah',0,0);
$pdf->Cell(0,8,': '.$biodata['sekolah'],0,1);

$pdf->Cell(50,8,'Kelas',0,0);
$pdf->Cell(0,8,': '.$biodata['kelas'],0,1);

$pdf->Cell(50,8,'No HP',0,0); 
$pdf->Cell(0,8,': '.$biodata['no_hp'],0,1);

$pdf->Cell(50,8,'Alamat',0,0); 
$pdf->MultiCell(0,8,': '.$biodata['alamat'],0,1);

$pdf->Ln(5);

// Hasil Screening
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Hasil Screening',0,1);

$pdf->SetFont('Arial','',11);
$pdf->Cell(60,8,'Skor Anxietas',0,0);
$pdf->Cell(0,8,': '.$hasil['anxietas_score'].' ('.$hasil['status_anxietas'].')',0,1);

$pdf->Cell(60,8,'Skor Depresi',0,0);
$pdf->Cell(0,8,': '.$hasil['depresi_score'].' ('.$hasil['status_depresi'].')',0,1);

$pdf->Cell(60,8,'Saran / Edukasi',0,0);
$pdf->MultiCell(0,8,': '.$hasil['saran'],0,1);

$pdf->Ln(10);

// Tanggal Cetak
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,10,'Dicetak pada: '.date('d-m-Y H:i'),0,1,'R');

// Output PDF
$pdf->Output('I', 'hasil_screening.pdf');
exit;
