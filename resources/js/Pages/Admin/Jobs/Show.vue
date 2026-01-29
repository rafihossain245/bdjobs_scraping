<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

interface Job {
    id: number;
    job_title: string;
    job_description: string | null;
    company_name: string | null;
    location: string | null;
    salary: string | null;
    employment_type: string | null;
    deadline: string | null;
    requirements: string | null;
    responsibilities: string | null;
    experience: string | null;
    education: string | null;
    job_url: string;
    job_category: string;
    status: string;
    posted_date: string;
    created_at: string;
}

interface Props {
    job: Job;
}

defineProps<Props>();

const formatDate = (dateString: string | null) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <Head :title="job.job_title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Job Details
                </h2>
                <Link
                    :href="route('admin.jobs.index')"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
                >
                    Back to List
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Job Title and Category -->
                        <div class="mb-6">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                                {{ job.job_title }}
                            </h1>
                            <div class="flex items-center gap-4 text-sm text-gray-600">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full">
                                    {{ job.job_category }}
                                </span>
                                <span
                                    :class="{
                                        'bg-green-100 text-green-800': job.status === 'active',
                                        'bg-gray-100 text-gray-800': job.status === 'inactive',
                                        'bg-red-100 text-red-800': job.status === 'expired',
                                    }"
                                    class="px-3 py-1 rounded-full capitalize"
                                >
                                    {{ job.status }}
                                </span>
                            </div>
                        </div>

                        <!-- Company Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pb-6 border-b">
                            <div v-if="job.company_name">
                                <h3 class="text-sm font-medium text-gray-500">Company</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ job.company_name }}</p>
                            </div>
                            <div v-if="job.location">
                                <h3 class="text-sm font-medium text-gray-500">Location</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ job.location }}</p>
                            </div>
                            <div v-if="job.salary">
                                <h3 class="text-sm font-medium text-gray-500">Salary</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ job.salary }}</p>
                            </div>
                            <div v-if="job.employment_type">
                                <h3 class="text-sm font-medium text-gray-500">Employment Type</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ job.employment_type }}</p>
                            </div>
                            <div v-if="job.experience">
                                <h3 class="text-sm font-medium text-gray-500">Experience</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ job.experience }}</p>
                            </div>
                            <div v-if="job.education">
                                <h3 class="text-sm font-medium text-gray-500">Education</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ job.education }}</p>
                            </div>
                            <div v-if="job.deadline">
                                <h3 class="text-sm font-medium text-gray-500">Application Deadline</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ formatDate(job.deadline) }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Posted Date</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ formatDate(job.posted_date) }}</p>
                            </div>
                        </div>

                        <!-- Job Description -->
                        <div v-if="job.job_description" class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Job Description</h3>
                            <div class="prose max-w-none text-gray-700 whitespace-pre-wrap">
                                {{ job.job_description }}
                            </div>
                        </div>

                        <!-- Responsibilities -->
                        <div v-if="job.responsibilities" class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Responsibilities</h3>
                            <div class="prose max-w-none text-gray-700 whitespace-pre-wrap">
                                {{ job.responsibilities }}
                            </div>
                        </div>

                        <!-- Requirements -->
                        <div v-if="job.requirements" class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Requirements</h3>
                            <div class="prose max-w-none text-gray-700 whitespace-pre-wrap">
                                {{ job.requirements }}
                            </div>
                        </div>

                        <!-- Original Job URL -->
                        <div class="mt-8 pt-6 border-t">
                            <a
                                :href="job.job_url"
                                target="_blank"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                            >
                                View Original Job Posting
                                <svg
                                    class="w-4 h-4 ml-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                                    />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
