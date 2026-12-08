<section>
    <h2 style="font-size:16px;font-weight:600;">Active sessions</h2>
    <p style="font-size:13px;color:#526071;margin:4px 0 12px;">Devices currently signed in to your account.</p>

    @foreach($sessions as $session)
        <div style="font-size:13px;padding:8px 0;border-bottom:1px solid #D3DCE6;">
            <div style="overflow-wrap:anywhere;">{{ Str::limit($session->user_agent ?: 'Unknown device', 90) }}</div>
            <div style="font-size:12px;color:#526071;">
                {{ $session->ip_address }} · {{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                @if($session->id === session()->getId()) · <strong>This device</strong> @endif
            </div>
        </div>
    @endforeach

    <form method="POST" action="{{ route('profile.sessions.destroy') }}" style="margin-top:16px;">
        @csrf
        @method('DELETE')
        <x-input-label for="sessions_password" value="Password" />
        <x-text-input id="sessions_password" name="password" type="password" class="mt-1 block w-full" autocomplete="current-password" required />
        <x-input-error :messages="$errors->sessions->get('password')" class="mt-2" />
        <div style="margin-top:12px;display:flex;gap:12px;align-items:center;">
            <x-primary-button>Sign out other sessions</x-primary-button>
            @if(session('status') === 'sessions-ended')<span style="font-size:13px;color:#157347;">Done.</span>@endif
        </div>
    </form>
</section>
