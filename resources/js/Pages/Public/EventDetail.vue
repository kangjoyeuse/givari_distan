<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
import { Head } from '@inertiajs/vue3'

defineProps({
    event: Object
})
</script>

<template>
    <Head :title="event.title" />
    <PublicLayout>
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="text-sm mb-6 text-gray-600">
                <inertia-link :href="route('public.home')" class="hover:text-green-700">Beranda</inertia-link>
                <span class="mx-2">›</span>
                <span>{{ event.title }}</span>
            </nav>

            <!-- Event Header -->
            <div class="bg-white rounded-xl shadow-sm border p-8 mb-8">
                <div class="mb-4">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                        🎪 Kegiatan
                    </span>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    {{ event.title }}
                </h1>
                <div class="flex flex-wrap items-center gap-4 text-gray-600 text-sm">
                    <span>📅 {{ new Date(event.published_at).toLocaleDateString('id-ID', { dateStyle: 'full' }) }}</span>
                    <span v-if="event.event_date">📍 {{ new Date(event.event_date).toLocaleDateString('id-ID', { dateStyle: 'full' }) }}</span>
                    <span v-if="event.location">🏢 {{ event.location }}</span>
                </div>
            </div>

            <!-- Event Content -->
            <div class="bg-white rounded-xl shadow-sm border p-8">
                <div class="prose max-w-none" v-html="event.content"></div>
            </div>

            <!-- Back Button -->
            <div class="mt-8 text-center">
                <inertia-link 
                    :href="route('public.home')" 
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                >
                    ← Kembali ke Beranda
                </inertia-link>
            </div>
        </div>
    </PublicLayout>
</template>

<style scoped>
.prose {
    color: #374151;
    line-height: 1.75;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    color: #111827;
    font-weight: bold;
}

.prose h1 { 
    font-size: 1.5rem;
    margin-bottom: 1rem;
    margin-top: 1.5rem;
}

.prose h2 { 
    font-size: 1.25rem;
    margin-bottom: 0.75rem;
    margin-top: 1.25rem;
}

.prose h3 { 
    font-size: 1.125rem;
    margin-bottom: 0.75rem;
    margin-top: 1rem;
}

.prose p {
    margin-bottom: 1rem;
}

.prose ul, .prose ol {
    margin-bottom: 1rem;
    padding-left: 1.5rem;
}

.prose li {
    margin-bottom: 0.5rem;
}

.prose a {
    color: #059669;
    text-decoration: underline;
}

.prose a:hover {
    color: #047857;
}

.prose blockquote {
    border-left: 4px solid #d1fae5;
    padding-left: 1rem;
    font-style: italic;
    color: #6b7280;
    margin: 1rem 0;
}

.prose img {
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
    margin: 1.5rem 0;
}
</style>