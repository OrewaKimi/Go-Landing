@extends('layouts.app')

@section('title', 'Settings - GoLanding')

@section('content')
<div class="container mx-auto px-4 py-12">
    <!-- Header -->
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Settings</h1>
            <p class="text-gray-400">Kelola pengaturan akun dan keamanan</p>
        </div>

        <div class="space-y-8">
            <!-- Change Password -->
            <div class="bg-gray-900/50 rounded-lg border border-red-900/20 p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-lock mr-3 text-red-600"></i>Ubah Password
                </h2>

                <form action="{{ route('user.settings.password') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-300 mb-2">
                            Password Saat Ini
                        </label>
                        <input type="password" id="current_password" name="current_password"
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-600 transition-colors"
                               placeholder="Masukkan password saat ini">
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                            Password Baru
                        </label>
                        <input type="password" id="password" name="password"
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-600 transition-colors"
                               placeholder="Masukkan password baru">
                        @error('password')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-600 transition-colors"
                               placeholder="Konfirmasi password baru">
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg transition-all btn-ripple hover:scale-105">
                            <i class="fas fa-key mr-2"></i>Ubah Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account Preferences -->
            <div class="bg-gray-900/50 rounded-lg border border-red-900/20 p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-user-cog mr-3 text-red-600"></i>Preferensi Akun
                </h2>

                <div class="space-y-6">
                    <!-- Email Notifications -->
                    <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                        <div>
                            <h3 class="text-white font-medium">Notifikasi Email</h3>
                            <p class="text-gray-400 text-sm">Terima notifikasi tentang pesanan dan promosi</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                        </label>
                    </div>

                    <!-- SMS Notifications -->
                    <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                        <div>
                            <h3 class="text-white font-medium">Notifikasi SMS</h3>
                            <p class="text-gray-400 text-sm">Terima notifikasi SMS untuk pembaruan pesanan</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                        </label>
                    </div>

                    <!-- Marketing Communications -->
                    <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                        <div>
                            <h3 class="text-white font-medium">Komunikasi Pemasaran</h3>
                            <p class="text-gray-400 text-sm">Terima informasi tentang produk dan penawaran baru</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-red-900/20 border border-red-600/50 rounded-lg p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3 text-red-600"></i>Zona Bahaya
                </h2>

                <div class="space-y-6">
                    <!-- Delete Account -->
                    <div class="bg-gray-800/50 rounded-lg p-6">
                        <h3 class="text-white font-medium mb-2">Hapus Akun</h3>
                        <p class="text-gray-400 text-sm mb-4">
                            Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus secara permanen.
                        </p>

                        <button type="button" onclick="confirmDeleteAccount()"
                                class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition-all hover:scale-105">
                            <i class="fas fa-trash mr-2"></i>Hapus Akun Saya
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-gray-900 rounded-lg max-w-md w-full p-6">
            <h3 class="text-xl font-semibold text-white mb-4">Konfirmasi Penghapusan Akun</h3>
            <p class="text-gray-400 mb-6">
                Apakah Anda yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan.
            </p>

            <form id="deleteForm" action="{{ route('user.settings.delete-account') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="delete_password" class="block text-sm font-medium text-gray-300 mb-2">
                        Masukkan password untuk konfirmasi
                    </label>
                    <input type="password" id="delete_password" name="password"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-600 transition-colors"
                           required>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeDeleteModal()"
                            class="flex-1 bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                        Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDeleteAccount() {
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endpush
@endsection