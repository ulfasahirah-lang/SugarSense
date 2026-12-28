<?php

namespace App\Http\Controllers;

use App\Models\SugarLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Today's logs
        $todayLogs = $user->sugarLogs()
            ->with('snack')
            ->whereDate('consumed_at', today())
            ->orderByDesc('consumed_at')
            ->get();

        $todaySugar    = $todayLogs->sum('total_sugar');
        $todayCalories = $todayLogs->sum('total_calories');
        $sugarLimit    = $user->daily_sugar_limit ?? 25;
        $progress      = $sugarLimit > 0 ? min(100, round(($todaySugar / $sugarLimit) * 100)) : 0;
        $remaining     = max(0, $sugarLimit - $todaySugar);

        // Weekly data for mini chart
        $weeklyData = $user->sugarLogs()
            ->selectRaw('DATE(consumed_at) as date, SUM(total_sugar) as total')
            ->whereBetween('consumed_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $last7Days->push([
                'date'  => now()->subDays($i)->format('D'),
                'total' => $weeklyData->get($date)?->total ?? 0,
            ]);
        }

        // Status message
        $statusMessage = $this->getStatusMessage($progress, $user->bmi_category);

        return view('dashboard.index', compact(
            'user', 'todayLogs', 'todaySugar', 'todayCalories',
            'sugarLimit', 'progress', 'remaining', 'last7Days', 'statusMessage'
        ));
    }

    private function getStatusMessage(float $progress, ?string $bmiCategory): array
    {
        if ($progress >= 100) {
            return ['type' => 'danger', 'text' => '⚠️ Batas gula harian terlampaui! Hindari snack manis hari ini.'];
        }
        if ($progress >= 80) {
            return ['type' => 'warning', 'text' => '🟡 Hampir mencapai batas! Pilih snack rendah gula.'];
        }
        if ($progress >= 50) {
            return ['type' => 'info', 'text' => '🔵 Setengah batas tercapai. Perhatikan asupan gula selanjutnya.'];
        }
        return ['type' => 'success', 'text' => '✅ Asupan gula masih aman. Tetap jaga pola makan sehat!'];
    }
}
