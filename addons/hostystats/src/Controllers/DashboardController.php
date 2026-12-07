<?php

namespace App\Addons\HostyStats\Controllers;

use Illuminate\Routing\Controller;
use App\Addons\HostyStats\Models\Monitor;
use App\Addons\HostyStats\Models\MaintenanceMessage;

class DashboardController extends Controller
{
    public function index()
    {
        $monitors = Monitor::query()
            ->with('category')
            ->orderBy('category_id')
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $activeMessage = MaintenanceMessage::activeForAdmin();

        $kpis = array_fill_keys(Monitor::STATUSES, 0);
        foreach ($monitors as $monitor) {
            $kpis[$monitor->effectiveStatus($activeMessage)]++;
        }
        $kpis['total'] = $monitors->count();

        return view('hostystats::admin.dashboard', [
            'monitors' => $monitors,
            'activeMessage' => $activeMessage,
            'kpis' => $kpis,
        ]);
    }
}
