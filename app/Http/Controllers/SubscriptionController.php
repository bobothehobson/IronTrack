<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Member;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with(['member', 'membershipPlan']);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->whereHas('member', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('plan')) {
            $query->where('membership_plan_id', $request->input('plan'));
        }

        $direction = $request->input('sort') === 'asc'
            ? 'asc' : 'desc';

        $subscriptions = $query
            ->orderBy('start_date', $direction)
            ->get();

        $plans = MembershipPlan::orderBy('name')->get();

        return view('subscriptions.index',
            compact('subscriptions', 'plans'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();
        $plans = MembershipPlan::orderBy('name')->get();

        return view('subscriptions.create',
            compact('members', 'plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'membership_plan_id' => 'required|integer|exists:membership_plans,id',
            'start_date' => 'required|date_format:Y-m-d',
        ]);

        $plan = MembershipPlan::findOrFail(
            $validated['membership_plan_id']
        );

        $validated['end_date'] = Carbon::parse($validated['start_date'])
            ->addDays($plan->duration_days - 1)
            ->toDateString();

        Subscription::create($validated);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription created successfully.');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['member', 'membershipPlan']);

        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        $members = Member::orderBy('name')->get();
        $plans = MembershipPlan::orderBy('name')->get();

        return view('subscriptions.edit',
            compact('subscription', 'members', 'plans'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'membership_plan_id' => 'required|integer|exists:membership_plans,id',
            'start_date' => 'required|date_format:Y-m-d',
        ]);

        $plan = MembershipPlan::findOrFail(
            $validated['membership_plan_id']
        );

        if (
            (int) $validated['membership_plan_id'] !==
                (int) $subscription->membership_plan_id ||
            $validated['start_date'] !==
                $subscription->start_date->format('Y-m-d')
        ) {
            $validated['end_date'] = Carbon::parse($validated['start_date'])
                ->addDays($plan->duration_days - 1)
                ->toDateString();
        }

        $subscription->update($validated);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription updated successfully.');
    }
    public function expiring()
{
    $today = today();

    $subscriptions = Subscription::with(['member', 'membershipPlan'])
        ->whereDate('start_date', '<=', $today)
        ->whereDate('end_date', '>=', $today)
        ->whereDate('end_date', '<=', $today->copy()->addDays(7))
        ->orderBy('end_date', 'asc')
        ->get();

    return view('subscriptions.expiring', compact('subscriptions'));
}

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }
}