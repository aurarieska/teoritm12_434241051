<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekamMedisController extends Controller
{
    public function indexQueryBuilder()
    {
        $rekamMedis = DB::table('rekam_medis as rm')
            ->join('pet as p', 'rm.idpet', '=', 'p.idpet')
            ->join('pemilik as pm', 'p.idpemilik', '=', 'pm.idpemilik')
            ->join('user as u', 'pm.iduser', '=', 'u.iduser')
            ->join('role_user as ru', 'rm.dokter_pemeriksa', '=', 'ru.idrole_user')
            ->join('user as du', 'ru.iduser', '=', 'du.iduser')
            ->leftJoin('detail_rekam_medis as drm', 'rm.idrekam_medis', '=', 'drm.idrekam_medis')
            ->leftJoin('kode_tindakan_terapi as ktt', 'drm.idkode_tindakan_terapi', '=', 'ktt.idkode_tindakan_terapi')
            ->leftJoin('kategori as kat', 'ktt.idkategori', '=', 'kat.idkategori')
            ->leftJoin('kategori_klinis as kk', 'ktt.idkategori_klinis', '=', 'kk.idkategori_klinis')
            ->leftJoin('ras_hewan as r', 'p.idras_hewan', '=', 'r.idras_hewan')
            ->leftJoin('jenis_hewan as jh', 'r.idjenis_hewan', '=', 'jh.idjenis_hewan')
            ->select(
                'rm.idrekam_medis',
                'rm.created_at',
                'rm.anamnesa',
                'rm.temuan_klinis',
                'rm.diagnosa',
                'p.nama as nama_hewan',
                'r.nama_ras',
                'jh.nama_jenis_hewan',
                'u.nama as nama_pemilik',
                'du.nama as dokter_pemeriksa',
                'ktt.deskripsi_tindakan_terapi',
                'kat.nama_kategori',
                'kk.nama_kategori_klinis'
            )
            ->orderBy('rm.created_at', 'desc')
            ->get();

        return view('rekam_medis.index', compact('rekamMedis'));
    }

    public function indexRaw()
    {
        $rekamMedis = DB::select("
            SELECT 
                rm.idrekam_medis,
                rm.created_at,
                rm.anamnesa,
                rm.temuan_klinis,
                rm.diagnosa,
                p.nama AS nama_hewan,
                r.nama_ras,
                jh.nama_jenis_hewan,
                u.nama AS nama_pemilik,
                du.nama AS dokter_pemeriksa,
                ktt.deskripsi_tindakan_terapi,
                kat.nama_kategori,
                kk.nama_kategori_klinis
            FROM rekam_medis rm
            JOIN pet p ON rm.idpet = p.idpet
            JOIN pemilik pm ON p.idpemilik = pm.idpemilik
            JOIN user u ON pm.iduser = u.iduser
            JOIN role_user ru ON rm.dokter_pemeriksa = ru.idrole_user
            JOIN user du ON ru.iduser = du.iduser
            LEFT JOIN detail_rekam_medis drm ON rm.idrekam_medis = drm.idrekam_medis
            LEFT JOIN kode_tindakan_terapi ktt ON drm.idkode_tindakan_terapi = ktt.idkode_tindakan_terapi
            LEFT JOIN kategori kat ON ktt.idkategori = kat.idkategori
            LEFT JOIN kategori_klinis kk ON ktt.idkategori_klinis = kk.idkategori_klinis
            LEFT JOIN ras_hewan r ON p.idras_hewan = r.idras_hewan
            LEFT JOIN jenis_hewan jh ON r.idjenis_hewan = jh.idjenis_hewan
            ORDER BY rm.created_at DESC
        ");

        return view('rekam_medis.index', compact('rekamMedis'));
    }
}
