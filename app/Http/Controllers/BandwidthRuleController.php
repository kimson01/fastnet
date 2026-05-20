<?php

namespace App\Http\Controllers;

use App\Models\BandwidthRule;
use Illuminate\Http\Request;

class BandwidthRuleController extends Controller
{
    public function index()
    {
        $totalRules = BandwidthRule::count();
        $activeRules = BandwidthRule::where('is_active', true)->count();
        $highPriorityRules = BandwidthRule::where('priority', 'high')->count();

        $rules = BandwidthRule::latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'admin.bandwidth.index',
            compact(
                'rules',
                'totalRules',
                'activeRules',
                'highPriorityRules'
            )
        );
    }

    public function create()
    {
        return view('admin.bandwidth.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'upload_speed' => 'required',
            'download_speed' => 'required',
        ]);

        BandwidthRule::create([
            'name' => $request->name,
            'upload_speed' => $request->upload_speed,
            'download_speed' => $request->download_speed,
            'mikrotik_rate' =>
                $request->upload_speed . '/' . $request->download_speed,
            'priority' => $request->priority ?? 8,
            'notes' => $request->notes,
            'is_active' => $request->boolean('is_active', true),
        ]);

        logActivity(
            'Bandwidth Rule Created',
            'Created bandwidth rule: ' . $request->name
        );

        return response()->json([
            'success' => true,
            'message' => 'Bandwidth rule created successfully'
        ]);
    }

    public function update(Request $request, $id)
    {
        $rule = BandwidthRule::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'upload_speed' => 'required',
            'download_speed' => 'required',
        ]);

        $rule->update([
            'name' => $request->name,
            'upload_speed' => $request->upload_speed,
            'download_speed' => $request->download_speed,
            'mikrotik_rate' =>
                $request->upload_speed . '/' . $request->download_speed,
            'priority' => $request->priority ?? $rule->priority,
            'notes' => $request->notes,
            'is_active' => $request->boolean('is_active'),
        ]);

        logActivity(
            'Bandwidth Rule Updated',
            'Updated bandwidth rule: ' . $rule->name
        );

        return back()->with(
            'success',
            'Bandwidth rule updated successfully'
        );
    }

    public function destroy($id)
    {
        $rule = BandwidthRule::findOrFail($id);

        $rule->delete();

        logActivity(
            'Bandwidth Rule Deleted',
            'Deleted bandwidth rule: ' . $rule->name
        );

        return back()->with(
            'success',
            'Bandwidth rule deleted successfully'
        );
    }
}
