<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

interface Job {
    id: number;
    job_title: string;
    company_name: string | null;
    location: string | null;
    job_category: string;
    status: 'active' | 'inactive' | 'expired';
    posted_date: string;
    deadline: string | null;
    job_url: string;
}

interface Props {
    jobs: {
        data: Job[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
    categories: string[];
    filters: {
        search?: string;
        category?: string;
        status?: string;
    };
}

const props = defineProps<Props>();
const page = usePage();

const searchQuery = ref(props.filters.search || '');
const selectedCategory = ref(props.filters.category || '');
const selectedStatus = ref(props.filters.status || '');
const processing = ref(false);

const applyFilters = () => {
    router.get(
        route('admin.jobs.index'),
        {
            search: searchQuery.value,
            category: selectedCategory.value,
            status: selectedStatus.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const resetFilters = () => {
    searchQuery.value = '';
    selectedCategory.value = '';
    selectedStatus.value = '';
    router.get(route('admin.jobs.index'));
};

const triggerCrawl = () => {
    if (confirm('This will start crawling BDJobs. Continue?')) {
        processing.value = true;
        router.post(
            route('admin.jobs.crawl'),
            {},
            {
                onFinish: () => {
                    processing.value = false;
                },
            }
        );
    }
};

const deleteJob = (jobId: number) => {
    if (confirm('Are you sure you want to delete this job?')) {
        router.delete(route('admin.jobs.destroy', jobId));
    }
};

const updateStatus = (jobId: number, status: string) => {
    router.patch(route('admin.jobs.update', jobId), { status });
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'active':
            return 'bg-green-100 text-green-800';
        case 'inactive':
            return 'bg-gray-100 text-gray-800';
        case 'expired':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};
</script>

<template>
    <Head title="Job Listings" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Job Listings Management
                </h2>
                <button
                    @click="triggerCrawl"
                    :disabled="processing"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
                >
                    {{ processing ? 'Crawling...' : 'Crawl BDJobs' }}
                </button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Success Message -->
                <div
                    v-if="page.props.flash?.success"
                    class="mb-4 p-4 bg-green-100 text-green-700 rounded-md"
                >
                    {{ page.props.flash.success }}
                </div>

                <!-- Filters -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <input
                                    v-model="searchQuery"
                                    type="text"
                                    placeholder="Search jobs..."
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    @keyup.enter="applyFilters"
                                />
                            </div>
                            <div>
                                <select
                                    v-model="selectedCategory"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">All Categories</option>
                                    <option
                                        v-for="category in categories"
                                        :key="category"
                                        :value="category"
                                    >
                                        {{ category }}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <select
                                    v-model="selectedStatus"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="expired">Expired</option>
                                </select>
                            </div>
                            <div class="flex gap-2">
                                <button
                                    @click="applyFilters"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                                >
                                    Filter
                                </button>
                                <button
                                    @click="resetFilters"
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
                                >
                                    Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="text-sm text-gray-600">
                            Showing {{ jobs.data.length }} of {{ jobs.total }} jobs
                        </div>
                    </div>
                </div>

                <!-- Jobs Table -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Job Title
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Company
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Category
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Location
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="job in jobs.data" :key="job.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <Link
                                            :href="route('admin.jobs.show', job.id)"
                                            class="text-indigo-600 hover:text-indigo-900 font-medium"
                                        >
                                            {{ job.job_title }}
                                        </Link>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ job.company_name || 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ job.job_category }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ job.location || 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <select
                                            :value="job.status"
                                            @change="(e) => updateStatus(job.id, (e.target as HTMLSelectElement).value)"
                                            :class="getStatusColor(job.status)"
                                            class="text-xs font-semibold px-2 py-1 rounded-full border-0"
                                        >
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                            <option value="expired">Expired</option>
                                        </select>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium space-x-2">
                                        <a
                                            :href="job.job_url"
                                            target="_blank"
                                            class="text-blue-600 hover:text-blue-900"
                                        >
                                            View
                                        </a>
                                        <button
                                            @click="deleteJob(job.id)"
                                            class="text-red-600 hover:text-red-900"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="jobs.data.length === 0">
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No jobs found. Try crawling BDJobs to fetch new listings.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="jobs.links" class="px-6 py-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="flex gap-2">
                                <Link
                                    v-for="link in jobs.links"
                                    :key="link.label"
                                    :href="link.url || ''"
                                    :class="{
                                        'bg-indigo-600 text-white': link.active,
                                        'bg-white text-gray-700': !link.active,
                                        'opacity-50 cursor-not-allowed': !link.url,
                                    }"
                                    class="px-3 py-2 border rounded-md hover:bg-gray-50"
                                    :preserve-state="true"
                                    :preserve-scroll="true"
                                    v-html="link.label"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
