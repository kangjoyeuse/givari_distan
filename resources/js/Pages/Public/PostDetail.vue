<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
import { Head } from '@inertiajs/vue3'

defineProps({
    post: Object
})
</script>

<template>
    <Head :title="post.title" />
    <PublicLayout>
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="text-sm mb-6 text-gray-600">
                <inertia-link :href="route('public.home')" class="hover:text-green-700">Beranda</inertia-link>
                <span class="mx-2">›</span>
                <span>{{ post.title }}</span>
            </nav>

            <!-- Article Header -->
            <div class="bg-white rounded-xl shadow-sm border p-8 mb-8">
                <div class="mb-4">
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                        📰 Berita
                    </span>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    {{ post.title }}
                </h1>
                <div class="flex items-center text-gray-600 text-sm">
                    <span>📅 {{ new Date(post.published_at).toLocaleDateString('id-ID', { dateStyle: 'full' }) }}</span>
                    <span class="mx-3">•</span>
                    <span>👤 {{ post.author?.name || 'Admin' }}</span>
                </div>
            </div>

            <!-- Article Content -->
            <div class="bg-white rounded-xl shadow-sm border p-8">
                <div class="prose max-w-none" v-html="post.content"></div>
            </div>

            <!-- Back Button -->
            <div class="mt-8 text-center">
                <inertia-link 
                    :href="route('public.home')" 
                    class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                >
                    ← Kembali ke Beranda
                </inertia-link>
            </div>
        </div>
    </PublicLayout>
</template>

<style scoped>
.prose {
    @apply text-gray-700 leading-relaxed;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    @apply text-gray-900 font-bold;
}

.prose h1 { @apply text-2xl mb-4 mt-6; }
.prose h2 { @apply text-xl mb-3 mt-5; }
.prose h3 { @apply text-lg mb-3 mt-4; }

.prose p {
    @apply mb-4;
}

.prose ul, .prose ol {
    @apply mb-4 pl-6;
}

.prose li {
    @apply mb-2;
}

.prose a {
    @apply text-green-600 hover:text-green-700 underline;
}

.prose blockquote {
    @apply border-l-4 border-green-300 pl-4 italic text-gray-600 my-4;
}

.prose img {
    @apply rounded-lg shadow-sm my-6;
}
</style>