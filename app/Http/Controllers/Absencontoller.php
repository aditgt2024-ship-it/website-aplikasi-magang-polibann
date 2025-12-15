<?
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenController extends Controller
{
    public function create()
    {
        return view('absen.form');
    }

    public function store(Request $request)
    {
        Absensi::create([
            'user_id' => Auth::id(),
            'tanggal' => now()->toDateString(),
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Absen berhasil!');
    }
}