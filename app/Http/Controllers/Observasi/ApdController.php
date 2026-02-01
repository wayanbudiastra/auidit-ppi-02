<?php

namespace App\Http\Controllers\Observasi;

use App\Http\Controllers\Controller;
use App\Http\Resources\PeriodeResource;
use App\Http\Resources\RuanganResource;
use App\Models\Master\Apd;
use App\Models\Master\Apd_detail;
use App\Models\Master\Audit_apd;
use App\Models\Master\Periode;
use App\Models\Setting\Ruangan;
use Exception;
use Illuminate\Http\Request;

class ApdController extends Controller
{
    //

    public function mulai()
    {
        $period = PeriodeResource::collection(Periode::where('aktif', 'Y')->get());
        $ruangan = RuanganResource::collection(Ruangan::where('aktif', 'Y')->get());
        $data = Audit_apd::orderby('id','desc')->paginate(10);
        // return view('observasi.hand.index', [
        //     "period" => $period
        // ]);

        return view('observasi.apd.index', [
            "no" => 1,
            "period" => $period,
            "ruangan" => $ruangan,
            "data"=> $data
        ]);
    }


    public function tambah(){
        $period = PeriodeResource::collection(Periode::where('aktif', 'Y')->orderby('id','desc')->get());
        $ruangan = RuanganResource::collection(Ruangan::where('aktif', 'Y')->get());
       
        // return view('observasi.hand.index', [
        //     "period" => $period
        // ]);

        return view('observasi.apd.tambah', [
            "no" => 1,
            "periode" => $period,
            "ruangan" => $ruangan,
           
        ]);

    }

    public function simpan_data(Request $request){

    $request->validate([
            "periode_id" => 'required',
            "tgl_audit" => 'required',
        ]);

        try {
            $data = Audit_apd::create([
                "periode_id" => $request->periode_id,
                "tgl_audit" => $request->tgl_audit,

                "indikator_1" => $request->indikator_1,
                "indikator_1_keterangan" => $request->indikator_1_keterangan,
                "indikator_2" => $request->indikator_2,
                "indikator_2_keterangan" => $request->indikator_2_keterangan,
                "indikator_3" => $request->indikator_3,
                "indikator_3_keterangan" => $request->indikator_3_keterangan,
                "indikator_4" => $request->indikator_4,
                "indikator_4_keterangan" => $request->indikator_4_keterangan,
                "indikator_5" => $request->indikator_5,
                "indikator_5_keterangan" => $request->indikator_5_keterangan,
                "indikator_6" => $request->indikator_6,
                "indikator_6_keterangan" => $request->indikator_6_keterangan,
                "indikator_7" => $request->indikator_7,
                "indikator_7_keterangan" => $request->indikator_7_keterangan,
                "indikator_8" => $request->indikator_8,
                "indikator_8_keterangan" => $request->indikator_8_keterangan,
                "indikator_9" => $request->indikator_9,
                "indikator_9_keterangan" => $request->indikator_9_keterangan,
                "indikator_10" => $request->indikator_10,
                "indikator_10_keterangan" => $request->indikator_10_keterangan,
                "indikator_11" => $request->indikator_11,
                "indikator_11_keterangan" => $request->indikator_11_keterangan,
                // "indikator_12" => $this->indikator_12,
                // "indikator_12_keterangan" => $this->indikator_12_keterangan,
                // "indikator_13" => $this->indikator_13,
                // "indikator_13_keterangan" => $this->indikator_13_keterangan,
                // "indikator_14" => $this->indikator_14,
                // "indikator_14_keterangan" => $this->indikator_14_keterangan,
                "users_id" => auth()->user()->id,
            ]);
         
            session()->flash('success', 'Data Berhasil di di simpan..');
         
            return route('apd');

        } catch (Exception $e) {
            session()->flash('error', 'Terjadi Kesalahan..' . $e);
            
        }
    
    }
    public function simpan_satu(Request $request)
    {
        $request->validate([
            "periode" => 'required',
            "nama_auditor" => 'required',
            "auditor" => 'required',
            "ruangan_id" => 'required',
        ]);
        try {
            $data = Apd::create([
                "periode_id" => $request->periode,
                "nama_auditor" => $request->nama_auditor,
                "ruangan_id" => $request->ruangan_id,
                "auditor" => $request->auditor
            ]);

            $period = PeriodeResource::collection(Periode::where('aktif', 'Y')->get());
            $ruangan = RuanganResource::collection(Ruangan::where('aktif', 'Y')->get());
            session()->flash('success', 'Observasi sudah berhasil di proses..');
            // return redirect()->back();
            return view('observasi.apd.lanjut', [
                "data" => $data,
                "period" => $period,
                "ruangan" => $ruangan
            ]);
        } catch (\Exception $d) {
            session()->flash('error', 'Terjadi Kesalahan..' . $d);
            return redirect()->back();
        }
    }

    public function lanjut_input($id)
    {
        try {
            $data = Apd::find($id);
            $period = PeriodeResource::collection(Periode::where('aktif', 'Y')->get());
            $ruangan = RuanganResource::collection(Ruangan::where('aktif', 'Y')->get());

            return view('observasi.apd.lanjut', [
                "data" => $data,
                "period" => $period,
                "ruangan" => $ruangan
            ]);
        } catch (\Exception $d) {
            session()->flash('error', 'Terjadi Kesalahan..' . $d);
            return redirect()->back();
        }
    }

    public function lanjut(Request $request)
    {
        $request->validate([
            "nama_petugas" => 'required',
            "keterangan" => 'required',
        ]);

        try {
            $data = Apd::find($request->apd_id);
            $data_detail = Apd_detail::create([
                "apd_id" => $request->apd_id,
                "nama_petugas" => $request->nama_petugas,
                "masker" => $request->masker,
                "handschoen" => $request->handschoen,
                "apron" => $request->apron,
                "haircap" => $request->haircap,
                "google" => $request->google,
                "glow" => $request->glow,
                "keterangan" => $request->keterangan,
            ]);

            $period = PeriodeResource::collection(Periode::where('aktif', 'Y')->get());
            $ruangan = RuanganResource::collection(Ruangan::where('aktif', 'Y')->get());
            session()->flash('success', 'Observasi sudah berhasil di proses..');
            return view('observasi.apd.lanjut', [
                "data" => $data,
                "data_detail" => $data_detail,
                "period" => $period,
                "ruangan" => $ruangan
            ]);
        } catch (\Exception $d) {
            session()->flash('error', 'Terjadi Kesalahan....' . $d);
            return redirect()->back();
        }
    }

    public function list()
    {
        $data = Apd::where('posting', 'N')->paginate(15);
        return view(
            'observasi.apd.list',
            [
                "data" => $data,
                "no" => 0
            ]
        );
    }

    public function posting(Request $request)
    {
        try {
            $data = Apd::find($request->id);
            $data->update(["posting" => "Y"]);
            session()->flash('success', 'Observasi sudah berhasil di proses..');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi Kesalahan....' . $e);
        }
        return redirect()->back();
    }



    public function detail($id)
    {
        $data = Apd::find($id);
        $data_detail = Apd_detail::where('apd_id', $id)->get();

        return view('observasi.apd.detail', [
            "no" => 0,
            "data" => $data,
            "data_detail" => $data_detail
        ]);
    }
    public function report()
    {
        $data = Apd::where('posting', 'Y')->all();
        return view(
            'observasi.apd.report',
            ["data" => $data]
        );
    }
}