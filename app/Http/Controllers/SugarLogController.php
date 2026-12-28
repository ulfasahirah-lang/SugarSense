<?php

namespace App\Http\Controllers;

use App\Models\Snack;
use App\Models\SugarLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SugarLogController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $todayLogs = $user->sugarLogs()
            ->with('snack')
            ->whereDate('consumed_at', today())
            ->orderByDesc('consumed_at')
            ->get();

        return view('logs.index', compact('todayLogs', 'user'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'snack_id' => ['required', 'exists:snacks,id'],
            'amount_g' => ['required', 'numeric', 'min:1', 'max:5000'],
            'notes'    => ['nullable', 'string', 'max:255'],
        ]);

        $snack = Snack::findOrFail($data['snack_id']);
        $totalSugar    = $snack->calculateSugarForAmount($data['amount_g']);
        $totalCalories = round(($snack->calories_per_100g / 100) * $data['amount_g'], 2);

        $log = SugarLog::create([
            'user_id'        => auth()->id(),
            'snack_id'       => $snack->id,
            'snack_name'     => $snack->name . ($snack->brand ? " ({$snack->brand})" : ''),
            'amount_g'       => $data['amount_g'],
            'total_sugar'    => $totalSugar,
            'total_calories' => $totalCalories,
            'consumed_at'    => now(),
            'notes'          => $data['notes'] ?? null,
        ]);

        // Check if over limit
        $user      = auth()->user();
        $todaySugar = $user->sugarLogs()->whereDate('consumed_at', today())->sum('total_sugar');
        $limit      = $user->daily_sugar_limit ?? 25;
        $overLimit  = $todaySugar > $limit;

        return response()->json([
            'success'     => true,
            'log'         => $log->load('snack'),
            'total_sugar' => round($todaySugar, 2),
            'limit'       => $limit,
            'progress'    => min(100, round(($todaySugar / $limit) * 100)),
            'over_limit'  => $overLimit,
            'message'     => $overLimit
                ? "⚠️ Kamu melebihi batas gula harian ({$limit}g)!"
                : "✅ Berhasil ditambahkan! Total gula hari ini: " . round($todaySugar, 1) . "g",
        ]);
    }

    public function destroy(SugarLog $log)
    {
        abort_if($log->user_id !== auth()->id(), 403);
        $log->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Log berhasil dihapus.');
    }

    public function history(Request $request)
    {
        $user = auth()->user();

        $logs = $user->sugarLogs()
            ->with('snack')
            ->when($request->date, fn($q) => $q->whereDate('consumed_at', $request->date))
            ->when(!$request->date, fn($q) => $q->where('consumed_at', '>=', now()->subDays(30)))
            ->orderByDesc('consumed_at')
            ->paginate(20)
            ->withQueryString();

        return view('logs.history', compact('logs', 'user'));
    }

    public function analytics()
    {
        $user = auth()->user();

        // Last 30 days daily totals
        $dailyTotals = $user->sugarLogs()
            ->selectRaw('DATE(consumed_at) as date, SUM(total_sugar) as sugar, SUM(total_calories) as calories, COUNT(*) as count')
            ->where('consumed_at', '>=', now()->subDays(29)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Most consumed snacks
        $topSnacks = $user->sugarLogs()
            ->selectRaw('snack_name, SUM(total_sugar) as total_sugar, COUNT(*) as count')
            ->where('consumed_at', '>=', now()->subDays(29)->startOfDay())
            ->groupBy('snack_name')
            ->orderByDesc('total_sugar')
            ->limit(5)
            ->get();

        // Average daily sugar
        $avgDailySugar = $dailyTotals->avg('sugar');

        // Days over limit
        $daysOverLimit = $dailyTotals->filter(fn($d) => $d->sugar > ($user->daily_sugar_limit ?? 25))->count();

        return view('logs.analytics', compact(
            'user', 'dailyTotals', 'topSnacks', 'avgDailySugar', 'daysOverLimit'
        ));
    }

    public function weeklyData()
    {
        $user = auth()->user();

        $data = $user->sugarLogs()
            ->selectRaw('DATE(consumed_at) as date, SUM(total_sugar) as total')
            ->whereBetween('consumed_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $result = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $result->push([
                'date'  => now()->subDays($i)->format('D, d M'),
                'total' => round($data->get($date)?->total ?? 0, 1),
                'limit' => $user->daily_sugar_limit ?? 25,
            ]);
        }

        return response()->json($result);
    }
}
