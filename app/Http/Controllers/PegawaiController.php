<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {
        $nama = "Wulan Dari";
        $tanggal_lahir = "2006-04-19";
        $jabatan = "Web Developer";
        $keahlian = ["PHP", "Laravel", "JavaScript","Phyton", "MySQL"];
        $tanggal_mulai_bekerja = "2020-05-01";
        $gaji_bulanan = 40000000;
        $cita_cita = "Menjadi seorang Engineering handal di 1 tahun kedepan.";
        $usia = Carbon::parse($tanggal_lahir)->age;
        $lama_bekerja_hari = (int) Carbon::parse($tanggal_mulai_bekerja)->diffInDays(Carbon::now());
        if ($lama_bekerja_hari < 730) {
            $info = "Masih pegawai baru, tingkatkan pengalaman kerja!";
        } else {
            $info = "Sudah senior, jadilah teladan bagi rekan kerja!";
        }

        $dataPegawai = [
            'employee_name' => $nama,
            'age' => $usia,
            'position' => $jabatan,
            'skills' => $keahlian,
            'join_date' => $tanggal_mulai_bekerja,
            'working_duration' => $lama_bekerja_hari,
            'salary' => 'Rp ' . number_format($gaji_bulanan, 0, ',', '.'),
            'information' => $info,
            'career_goal' => $cita_cita,
        ];

        return view('pegawai', ['pegawai' => $dataPegawai]);
    }
}
