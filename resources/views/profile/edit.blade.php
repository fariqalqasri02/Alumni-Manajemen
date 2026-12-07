<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-6">
            <div class="gojek-card">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="gojek-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="gojek-card">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

            <!-- Mobile Account Logout Card (Mudah diakses dari tab Akun di bottom nav) -->
            <div class="gojek-card md:hidden border-rose-100 bg-rose-50/40">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Keluar dari Akun</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Akhiri sesi Portal Alumni di perangkat ini.</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" @submit.prevent="isLoggingOut = true; setTimeout(() => $el.submit(), 600)">
                        @csrf
                        <button type="submit" class="btn-danger shrink-0">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
