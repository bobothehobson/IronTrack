<div class="mb-4">

    <label for="member_id" class="form-label">Select Member</label>

    <select id="member_id"
            name="member_id"
            class="form-select @error('member_id') is-invalid @enderror"
            required>

        <option value="">Choose a member</option>

        @foreach($members as $member)

            <option value="{{ $member->id }}"
                {{ old('member_id', $subscription->member_id ?? '') == $member->id ? 'selected' : '' }}>

                {{ $member->name }} — {{ $member->email }}

            </option>

        @endforeach

    </select>

    @error('member_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-4">

    <label for="membership_plan_id" class="form-label">
        Membership Plan
    </label>

    <select id="membership_plan_id"
            name="membership_plan_id"
            class="form-select @error('membership_plan_id') is-invalid @enderror"
            required>

        <option value="">Choose a membership plan</option>

        @foreach($plans as $plan)

            <option value="{{ $plan->id }}"
                    data-duration="{{ $plan->duration_days }}"
                    data-price="{{ $plan->price }}"
                {{ old('membership_plan_id', $subscription->membership_plan_id ?? '') == $plan->id ? 'selected' : '' }}>

                {{ $plan->name }} — €{{ number_format($plan->price, 2) }}

            </option>

        @endforeach

    </select>

    @error('membership_plan_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-4">

    <label for="start_date" class="form-label">Start Date</label>

    <input type="date"
           id="start_date"
           name="start_date"
           class="form-control @error('start_date') is-invalid @enderror"
           value="{{ old('start_date', isset($subscription) ? $subscription->start_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
           required>

    @error('start_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="subscription-preview mb-4">

    <div class="section-label mb-3">
        Automatic Membership Calculation
    </div>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-label mb-2">Price</div>
            <h4 id="preview-price">—</h4>
        </div>

        <div class="col-md-4">
            <div class="stat-label mb-2">Duration</div>
            <h4 id="preview-duration">—</h4>
        </div>

        <div class="col-md-4">
            <div class="stat-label mb-2">Expiry Date</div>
            <h4 id="preview-expiry" style="color: var(--accent);">
                —
            </h4>
        </div>

    </div>

    <small class="member-reference">
        The expiry date is calculated automatically.
    </small>

</div>

<div class="d-flex gap-3 pt-3">

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-2"></i>
        {{ $buttonText }}
    </button>

    <a href="{{ route('subscriptions.index') }}"
       class="btn btn-outline-secondary">
        Cancel
    </a>

</div>

@push('scripts')

<script>
    const planSelect = document.getElementById('membership_plan_id');
    const startDate = document.getElementById('start_date');

    const originalSubscription = {{ Illuminate\Support\Js::from(
        isset($subscription) ? [
            'plan' => $subscription->membership_plan_id,
            'start' => $subscription->start_date->format('Y-m-d'),
            'end' => $subscription->end_date->format('Y-m-d')
        ] : null
    ) }};

    function updatePreview() {

        const option = planSelect.options[planSelect.selectedIndex];

        const duration = Number(option.dataset.duration);
        const price = Number(option.dataset.price);

        if (!duration || !startDate.value) {
            document.getElementById('preview-price').textContent = '—';
            document.getElementById('preview-duration').textContent = '—';
            document.getElementById('preview-expiry').textContent = '—';
            return;
        }

        let expiry = new Date(startDate.value + 'T00:00:00Z');

        expiry.setUTCDate(expiry.getUTCDate() + duration - 1);

        let displayedDuration = duration;

        if (
            originalSubscription &&
            Number(planSelect.value) === Number(originalSubscription.plan) &&
            startDate.value === originalSubscription.start
        ) {
            expiry = new Date(originalSubscription.end + 'T00:00:00Z');

            displayedDuration = Math.round(
                (expiry - new Date(startDate.value + 'T00:00:00Z'))
                / 86400000
            ) + 1;
        }

        document.getElementById('preview-price').textContent =
            '€' + price.toFixed(2);

        document.getElementById('preview-duration').textContent =
            displayedDuration + ' days';

        document.getElementById('preview-expiry').textContent =
            expiry.toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC'
            });
    }

    planSelect.addEventListener('change', updatePreview);
    startDate.addEventListener('change', updatePreview);

    updatePreview();
</script>

@endpush