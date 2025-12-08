<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, useForm, usePage, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;
const activeTab = ref('info');

// Profile Information Form
const profileForm = useForm({
    name: user.name,
    email: user.email,
});

const updateProfile = () => {
    profileForm.patch(route('profile.update'), {
        preserveScroll: true,
    });
};

// Password Form
const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
        onError: () => {
            if (passwordForm.errors.password) {
                passwordForm.reset('password', 'password_confirmation');
            }
            if (passwordForm.errors.current_password) {
                passwordForm.reset('current_password');
            }
        },
    });
};
</script>

<template>
    <Head title="Profil" />

    <AdminLayout>
        <!-- Breadcrumb Navigation -->
        <div class="mb-6 flex items-center text-sm">
            <Link href="/admin/dashboard" class="text-green-700 hover:text-green-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </Link>
            <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-600">Profil Saya</span>
        </div>

        <!-- Profile Header -->
        <div class="profile-header bg-gradient-to-r from-green-700 to-green-900 text-white p-8 rounded-xl mb-8 shadow-lg">
            <div class="flex items-center">
                <div class="mr-6">
                    <div class="w-32 h-32 rounded-full border-4 border-white/30 bg-white/20 flex items-center justify-center text-5xl font-bold">
                        {{ user.name ? user.name.charAt(0).toUpperCase() : 'A' }}
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-bold mb-2">{{ user.name }}</h3>
                    <p class="text-green-100 mb-1">{{ user.email }}</p>
                    <p class="text-green-100">Peran: Administrator Sistem</p>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="mb-6 border-b border-gray-200">
            <nav class="flex space-x-4 overflow-x-auto">
                <button
                    @click="activeTab = 'info'"
                    :class="[
                        'px-6 py-3 font-medium rounded-t-lg transition-all whitespace-nowrap flex items-center',
                        activeTab === 'info' 
                            ? 'bg-green-700 text-white' 
                            : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'
                    ]"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Informasi Profil
                </button>
                <button
                    @click="activeTab = 'password'"
                    :class="[
                        'px-6 py-3 font-medium rounded-t-lg transition-all whitespace-nowrap flex items-center',
                        activeTab === 'password' 
                            ? 'bg-green-700 text-white' 
                            : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'
                    ]"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Ubah Password
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Profile Information Tab -->
            <div v-show="activeTab === 'info'" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h5 class="text-xl font-semibold text-gray-800">Informasi Profil</h5>
                    <p class="text-sm text-gray-600 mt-1">Perbarui informasi profil akun Anda dan alamat email.</p>
                </div>
                <div class="p-6">
                    <form @submit.prevent="updateProfile">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input
                                    type="text"
                                    v-model="profileForm.name"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                                    :class="{ 'border-red-500': profileForm.errors.name }"
                                />
                                <p v-if="profileForm.errors.name" class="mt-2 text-sm text-red-600">{{ profileForm.errors.name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input
                                    type="email"
                                    v-model="profileForm.email"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                                    :class="{ 'border-red-500': profileForm.errors.email }"
                                />
                                <p v-if="profileForm.errors.email" class="mt-2 text-sm text-red-600">{{ profileForm.errors.email }}</p>
                            </div>
                        </div>
                        
                        <div v-if="mustVerifyEmail && user.email_verified_at === null" class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-sm text-yellow-800">
                                Email Anda belum diverifikasi. 
                                <button
                                    type="button"
                                    @click="$inertia.post(route('verification.send'))"
                                    class="font-medium text-yellow-900 underline hover:text-yellow-700"
                                >
                                    Klik di sini untuk mengirim ulang email verifikasi.
                                </button>
                            </p>
                            <div v-show="status === 'verification-link-sent'" class="mt-2 text-sm font-medium text-green-600">
                                Link verifikasi baru telah dikirim ke alamat email Anda.
                            </div>
                        </div>
                        
                        <div class="mt-6 flex items-center gap-4">
                            <button
                                type="submit"
                                :disabled="profileForm.processing"
                                class="px-6 py-3 bg-green-700 text-white rounded-lg font-semibold hover:bg-green-800 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <svg v-if="profileForm.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Simpan Perubahan
                            </button>
                            
                            <Transition
                                enter-active-class="transition ease-in-out duration-300"
                                enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out duration-300"
                                leave-to-class="opacity-0"
                            >
                                <p v-if="profileForm.recentlySuccessful" class="text-sm text-green-600 font-medium">
                                    ✓ Tersimpan
                                </p>
                            </Transition>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Update Password Tab -->
            <div v-show="activeTab === 'password'" class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h5 class="text-xl font-semibold text-gray-800">Ubah Password</h5>
                    <p class="text-sm text-gray-600 mt-1">Pastikan akun Anda menggunakan password yang panjang dan acak untuk tetap aman.</p>
                </div>
                <div class="p-6">
                    <form @submit.prevent="updatePassword">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                                <input
                                    type="password"
                                    v-model="passwordForm.current_password"
                                    placeholder="Masukkan password saat ini"
                                    autocomplete="current-password"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                                    :class="{ 'border-red-500': passwordForm.errors.current_password }"
                                />
                                <p v-if="passwordForm.errors.current_password" class="mt-2 text-sm text-red-600">{{ passwordForm.errors.current_password }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                <input
                                    type="password"
                                    v-model="passwordForm.password"
                                    placeholder="Masukkan password baru"
                                    autocomplete="new-password"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                                    :class="{ 'border-red-500': passwordForm.errors.password }"
                                />
                                <p class="mt-2 text-sm text-gray-500">Password harus mengandung minimal 8 karakter.</p>
                                <p v-if="passwordForm.errors.password" class="mt-2 text-sm text-red-600">{{ passwordForm.errors.password }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                <input
                                    type="password"
                                    v-model="passwordForm.password_confirmation"
                                    placeholder="Konfirmasi password baru"
                                    autocomplete="new-password"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                                    :class="{ 'border-red-500': passwordForm.errors.password_confirmation }"
                                />
                                <p v-if="passwordForm.errors.password_confirmation" class="mt-2 text-sm text-red-600">{{ passwordForm.errors.password_confirmation }}</p>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex items-center gap-4">
                            <button
                                type="submit"
                                :disabled="passwordForm.processing"
                                class="px-6 py-3 bg-green-700 text-white rounded-lg font-semibold hover:bg-green-800 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <svg v-if="passwordForm.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Simpan Password
                            </button>
                            
                            <Transition
                                enter-active-class="transition ease-in-out duration-300"
                                enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out duration-300"
                                leave-to-class="opacity-0"
                            >
                                <p v-if="passwordForm.recentlySuccessful" class="text-sm text-green-600 font-medium">
                                    ✓ Tersimpan
                                </p>
                            </Transition>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.profile-header {
    background: linear-gradient(135deg, #2e7d32, #1b5e20);
}
</style>

