<?php

namespace App\Http\Controllers;

use App\Charts\UserChart;
use App\Models\Complaint;
use App\Models\UserAuth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $year = Carbon::now()->year;
        $statuses = [
            'Added'      => '#e74a3b', // merah
            'On Process' => '#f6c23e', // kuning
            'Finished'   => '#4e73df', // biru
        ];
        $monthlyData = [];
        $user = Auth::user();
        $role = $user->role;

        if ($role === 'administrator') {
            foreach ($statuses as $status => $color) {
                $monthlyData[$status] = Complaint::selectRaw('MONTH(created_at) bulan, COUNT(*) total')
                    ->whereYear('created_at', $year)
                    ->where('status', $status)
                    ->groupBy('bulan')
                    ->pluck('total', 'bulan');
            }
        } elseif ($role === 'user') {
            if ($user->userDetail->position->name === 'Teknisi IT') {
                $technicianId = $user->userDetail->nik;
                foreach ($statuses as $status => $color) {
                    $monthlyData[$status] = Complaint::selectRaw('MONTH(created_at) bulan, COUNT(*) total')
                        ->whereYear('created_at', $year)
                        ->where('status', $status)
                        ->where('technician_id', $technicianId)
                        ->groupBy('bulan')
                        ->pluck('total', 'bulan');
                }
            } else {
                $nik = $user->userDetail->nik;
                foreach ($statuses as $status => $color) {
                    $monthlyData[$status] = Complaint::selectRaw('MONTH(created_at) bulan, COUNT(*) total')
                        ->whereYear('created_at', $year)
                        ->where('status', $status)
                        ->where('nik', $nik)
                        ->groupBy('bulan')
                        ->pluck('total', 'bulan');
                }
            }
        }

        $labels = [];
        $datasets = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->translatedFormat('M');

            foreach ($statuses as $status => $color) {
                $datasets[$status][] = (int) ($monthlyData[$status][$i] ?? 0);
            }
        }

        $attr = [
            'title' => 'Dashboard',
            'fullname' => $user->userDetail->fullname,
            'position' => $user->userDetail->position,
            'chart' => new UserChart(),
        ];
        $attr['chart']->labels($labels);
        foreach ($statuses as $status => $color) {
            $attr['chart']->dataset($status, 'bar', $datasets[$status])
                ->backgroundColor($color);
        }
        $attr['chart']->options([
            'maintainAspectRatio' => false,
            'scales' => [
                'yAxes' => [[
                    'ticks' => [
                        'beginAtZero' => true,
                        'stepSize' => 1,
                        'precision' => 0,
                    ]
                ]]
            ]
        ]);
        return view('dashboard.dash', $attr);
    }
    public function changePassword(Request $request, $username)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'oldpassword' => 'required|current_password',
                'newpassword' => 'required|min:8',
                'newpassword1' => 'required|same:newpassword'
            ],
            [
                'oldpassword.required' => 'Password lama belum diisi',
                'oldpassword.current_password' => 'Password lama salah',
                'newpassword.required' => 'Password baru belum diisi',
                'newpassword.min' => 'Password baru minimal 8 karakter',
                'newpassword1.required' => 'Password baru belum diisi',
                'newpassword1.same' => 'Password baru tidak sama'
            ],
        );
        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->first());
            return redirect()->back();
        }
        $validated = $validator->validated();
        UserAuth::where('username', $username)->update(['password' => bcrypt($validated['newpassword'])]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->to('/login');
    }
}
