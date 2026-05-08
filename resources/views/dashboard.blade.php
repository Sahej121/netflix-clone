<x-app-layout>
    <div class="content-wrap py-12">
        <section class="glass-panel rounded-lg p-8">
            <p class="text-sm font-bold uppercase tracking-normal text-red-400">Account</p>
            <h1 class="mt-2 text-4xl font-black tracking-normal text-white">Welcome back, {{ Auth::user()->name }}</h1>
            <p class="mt-3 max-w-2xl text-gray-400">Jump back into browsing, manage your saved movies, or update your profile settings.</p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('home') }}" class="brand-button">Browse Movies</a>
                <a href="{{ route('watchlist.index') }}" class="quiet-button">Open Watchlist</a>
                <a href="{{ route('profile.edit') }}" class="quiet-button">Profile Settings</a>
            </div>
        </section>
    </div>
</x-app-layout>
