<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg mb-6"
                >
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">Welcome to BDJobs Crawler</h3>
                        <p class="text-gray-600 mb-4">
                            This application crawls job listings from BDJobs for the following roles:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 mb-6 space-y-1">
                            <li>PHP Laravel Developer</li>
                            <li>PHP Developer</li>
                            <li>Software Engineer</li>
                            <li>PHP Programmer</li>
                            <li>Senior Programmer</li>
                        </ul>
                        <div class="flex gap-4">
                            <Link
                                :href="route('admin.jobs.index')"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                            >
                                Manage Job Listings
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
