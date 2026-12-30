<div class="mb-4">

    <label for="name" class="form-label">Plan Name</label>

    <input type="text"
           id="name"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $plan->name ?? '') }}"
           placeholder="e.g. Elite Membership"
           maxlength="255"
           required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="row">

    <div class="col-md-6 mb-4">

        <label for="price" class="form-label">Price (€)</label>

        <input type="number"
               id="price"
               name="price"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $plan->price ?? '') }}"
               placeholder="35.00"
               min="0"
               max="999999.99"
               step="0.01"
               required>

        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <div class="col-md-6 mb-4">

        <label for="duration_days" class="form-label">
            Duration (Days)
        </label>

        <input type="number"
               id="duration_days"
               name="duration_days"
               class="form-control @error('duration_days') is-invalid @enderror"
               value="{{ old('duration_days', $plan->duration_days ?? '') }}"
               placeholder="30"
               min="1"
               max="3650"
               step="1"
               required>

        @error('duration_days')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

</div>

<div class="mb-4">

    <label for="description" class="form-label">
        Description (Optional)
    </label>

    <textarea id="description"
              name="description"
              rows="5"
              maxlength="2000"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Describe the membership benefits...">{{ old('description', $plan->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="d-flex gap-3 pt-3">

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-2"></i>
        {{ $buttonText }}
    </button>

    <a href="{{ route('membership-plans.index') }}"
       class="btn btn-outline-secondary">
        Cancel
    </a>

</div>