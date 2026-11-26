@php $editing = isset($user); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.name') }}</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name ?? '') }}">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.email') }}</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.phone') }}</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.role') }}</label>
        <select name="role" class="form-select" @if ($editing && $user->id === auth()->id()) disabled @endif>
            @foreach (['admin', 'teacher', 'student'] as $r)
                <option value="{{ $r }}" @selected(old('role', $user->role ?? 'student') === $r)>{{ __('messages.' . $r) }}</option>
            @endforeach
        </select>
        @if ($editing && $user->id === auth()->id())<input type="hidden" name="role" value="{{ $user->role }}">@endif
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('messages.password') }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
        @if ($editing)<div class="form-text">{{ __('admin.password_hint') }}</div>@endif
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary">{{ __('admin.save') }}</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">{{ __('admin.cancel') }}</a>
</div>
