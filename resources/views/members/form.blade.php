<div class="form-grid">
    <div class="field">
        <label for="name">Full name</label>
        <input class="text-input" id="name" name="name"
            value="{{ old('name', $member->name) }}" required maxlength="140">
    </div>

    <div class="field">
        <label for="email">Email address</label>
        <input class="text-input" id="email" type="email" name="email"
            value="{{ old('email', $member->email) }}" required maxlength="180">
    </div>

    <div class="field">
        <label for="phone">Phone number (optional)</label>
        <input class="text-input" id="phone" name="phone"
            value="{{ old('phone', $member->phone) }}" maxlength="32">
    </div>

    <div class="field field-span-2">
        <label for="address">Address (optional)</label>
        <textarea class="text-input" id="address" name="address" rows="3"
            maxlength="1000">{{ old('address', $member->address) }}</textarea>
    </div>
</div>