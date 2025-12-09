<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login - Dinas Pertanian Kabupaten Garut" />
    
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-green-50 flex items-center justify-center p-5">
        <!-- Main Login Container -->
        <div class="flex w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden">
            <!-- Left Panel - Green Gradient with Icons -->
            <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-green-700 to-green-900 text-white p-12 flex-col justify-center relative overflow-hidden">
                <!-- Animated background overlay -->
                <div class="absolute inset-0 opacity-30">
                    <div class="absolute top-10 left-10 text-6xl opacity-20 animate-pulse">🌾</div>
                    <div class="absolute bottom-20 right-10 text-6xl opacity-20 animate-pulse" style="animation-delay: 1s;">🚜</div>
                    <div class="absolute top-1/2 right-1/4 text-6xl opacity-20 animate-pulse" style="animation-delay: 2s;">🌱</div>
                </div>

                <div class="relative z-10">
                    <h2 class="text-4xl font-bold mb-2">Dinas Pertanian</h2>
                    <h4 class="text-2xl font-semibold mb-4">Kabupaten Garut</h4>
                    <p class="text-base opacity-90 mb-8">Sistem Informasi Manajemen Pertanian Berkelanjutan</p>

                    <!-- Agriculture Icons -->
                    <div class="flex gap-8 justify-start my-12">
                        <div class="text-4xl animate-bounce" style="animation-delay: 0s;">🌱</div>
                        <div class="text-4xl animate-bounce" style="animation-delay: 0.5s;">🚜</div>
                        <div class="text-4xl animate-bounce" style="animation-delay: 1s;">🍃</div>
                    </div>

                    <!-- Advantages -->
                    <div class="mt-8">
                        <h5 class="text-xl font-bold mb-4">Keunggulan Sistem Kami</h5>
                        <ul class="space-y-2 text-sm opacity-95">
                            <li class="flex items-start gap-2">
                                <span class="text-lg">✓</span>
                                <span>Manajemen data petani terintegrasi</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-lg">✓</span>
                                <span>Monitoring komoditas secara real-time</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-lg">✓</span>
                                <span>Penyaluran bantuan yang efektif</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-lg">✓</span>
                                <span>Informasi pasar terkini</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Panel - White Form Area -->
            <div class="w-full lg:w-1/2 bg-white p-10 lg:p-16 flex flex-col justify-center">
                <!-- Logo Container -->
                <div class="text-center mb-8">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-green-500 to-green-700 flex items-center justify-center text-white text-4xl shadow-lg">
                        🌿
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-2">Login Administrator</h3>
                    <p class="text-gray-500 text-sm">Masukkan kredensial Anda untuk mengakses sistem</p>
                </div>

                <!-- Status Message -->
                <div v-if="status" class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    {{ status }}
                </div>

                <!-- Login Form -->
                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Username / Email</label>
                        <div class="flex items-center border-2 border-gray-200 rounded-lg overflow-hidden focus-within:border-green-600 transition-colors">
                            <span class="px-3 text-gray-500">👤</span>
                            <input
                                id="email"
                                type="email"
                                class="flex-1 px-3 py-3 outline-none"
                                placeholder="Masukkan email"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                            />
                        </div>
                        <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="flex items-center border-2 border-gray-200 rounded-lg overflow-hidden focus-within:border-green-600 transition-colors">
                            <span class="px-3 text-gray-500">🔒</span>
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                class="flex-1 px-3 py-3 outline-none"
                                placeholder="Masukkan password"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                            />
                            <button
                                type="button"
                                @click="togglePasswordVisibility"
                                class="px-3 text-gray-500 hover:text-gray-700 transition-colors"
                            >
                                <span v-if="showPassword">👁️‍🗨️</span>
                                <span v-else>👁️</span>
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input
                            id="remember"
                            type="checkbox"
                            class="w-4 h-4 accent-green-600 rounded cursor-pointer"
                            v-model="form.remember"
                        />
                        <label for="remember" class="ml-2 text-sm text-gray-600 cursor-pointer">Ingat saya</label>
                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 mt-6 bg-gradient-to-r from-green-600 to-green-700 text-white font-bold rounded-lg hover:from-green-700 hover:to-green-800 transition-all transform hover:scale-105 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="form.processing" class="inline-block animate-spin mr-2">⏳</span>
                        {{ form.processing ? 'Loading...' : 'Login' }}
                    </button>

                    <!-- Forgot Password Link -->
                    <div class="text-center mt-4">
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-sm text-green-600 hover:text-green-700 hover:underline font-medium"
                        >
                            Lupa Password?
                        </Link>
                    </div>

                    <!-- Footer Links -->
                    <div class="text-center mt-8 space-y-2 text-sm text-gray-600">
                        <p>Belum memiliki akun? <Link href="#" class="text-green-600 hover:underline font-medium">Daftar sebagai petani</Link></p>
                        <p class="text-xs">© 2024 Dinas Pertanian Kabupaten Garut</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
