<div class="mb-4">
    <label for="name" class="form-label">Full Name</label>

    <input type="text"
           id="name"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $member->name ?? '') }}"
           placeholder="Enter member's full name"
           maxlength="255"
           required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="email" class="form-label">Email Address</label>

    <input type="email"
           id="email"
           name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $member->email ?? '') }}"
           placeholder="member@example.com"
           maxlength="255"
           required>

    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="phone" class="form-label">Phone Number</label>

    <input type="tel"
           id="phone"
           name="phone"
           class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $member->phone ?? '') }}"
           placeholder="+356 9999 9999"
           maxlength="20"
           required>

    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-3 pt-3">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-2"></i>
        {{ $buttonText }}
    </button>

    <a href="{{ route('members.index') }}"
       class="btn btn-outline-secondary">
        Cancel
    </a>
</div>