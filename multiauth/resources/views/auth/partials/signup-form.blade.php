<h1>Create account</h1>
<p class="sub">It takes less than a minute</p>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="fld">
        <label for="name">Full name</label>
        <input id="name" type="text" class="mb-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autocapitalize="words">
        @error('name')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="fld">
        <label for="r-email">Email address</label>
        <input id="r-email" type="email" class="mb-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false">
        @error('email')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="fld">
        <label for="r-password">Password <span style="font-weight:500;color:var(--mb-muted)">(8+ characters)</span></label>
        <div class="pw">
            <input id="r-password" type="password" class="mb-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" minlength="8">
            <button type="button" class="js-eye" aria-label="Show password" aria-pressed="false">Show</button>
        </div>
        @error('password')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="fld">
        <label for="password-confirm">Confirm password</label>
        <div class="pw">
            <input id="password-confirm" type="password" class="mb-input" name="password_confirmation" required autocomplete="new-password" minlength="8">
            <button type="button" class="js-eye" aria-label="Show password" aria-pressed="false">Show</button>
        </div>
    </div>
    <div class="auth-row"><label><input type="checkbox" name="agree" required> I agree to the terms and conditions</label></div>
    <button type="submit" class="mb-btn block">Create account</button>
</form>
