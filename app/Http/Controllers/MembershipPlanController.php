<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MembershipPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = MembershipPlan::query();

        if ($request->filled('search')) {
            $query->where('name', 'like',
                '%' . $request->input('search') . '%');
        }

        $direction = $request->input('sort') === 'desc'
            ? 'desc' : 'asc';

        $plans = $query->orderBy('price', $direction)->get();

        return view('membership-plans.index', compact('plans'));
    }

    public function create()
    {
        return view('membership-plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:membership_plans,name',
            'price' => 'required|numeric|min:0|max:999999.99|decimal:0,2',
            'duration_days' => 'required|integer|min:1|max:3650',
            'description' => 'nullable|string|max:2000',
        ]);

        MembershipPlan::create($validated);

        return redirect()->route('membership-plans.index')
            ->with('success', 'Membership plan created successfully.');
    }

    public function show(MembershipPlan $membership_plan)
    {
        $plan = $membership_plan;

        $plan->load('subscriptions.member');

        return view('membership-plans.show', compact('plan'));
    }

    public function edit(MembershipPlan $membership_plan)
    {
        $plan = $membership_plan;

        return view('membership-plans.edit', compact('plan'));
    }

    public function update(Request $request, MembershipPlan $membership_plan)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('membership_plans', 'name')
                    ->ignore($membership_plan->id)
            ],
            'price' => 'required|numeric|min:0|max:999999.99|decimal:0,2',
            'duration_days' => 'required|integer|min:1|max:3650',
            'description' => 'nullable|string|max:2000',
        ]);

        $membership_plan->update($validated);

        return redirect()->route('membership-plans.index')
            ->with('success', 'Membership plan updated successfully.');
    }

    public function destroy(MembershipPlan $membership_plan)
    {
        if ($membership_plan->subscriptions()->exists()) {
            return redirect()->route('membership-plans.index')
                ->with('error', 'Cannot delete a plan with existing subscriptions.');
        }

        $membership_plan->delete();

        return redirect()->route('membership-plans.index')
            ->with('success', 'Membership plan deleted successfully.');
    }
}