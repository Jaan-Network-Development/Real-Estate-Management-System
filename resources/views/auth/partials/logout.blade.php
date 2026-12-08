<form method="POST" action="{{ route('logout') }}" class="mt-6 text-center">
    @csrf
    <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-[#111827]">Log out</button>
</form>
