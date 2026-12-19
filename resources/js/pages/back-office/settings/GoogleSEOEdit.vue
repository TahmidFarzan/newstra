<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { computed, nextTick, onMounted } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'

import {
    faArrowLeft,
    faFloppyDisk,
    faRotateLeft,
} from '@fortawesome/free-solid-svg-icons'

import { useTheme } from '@/composables/useSetting'

FontAwesomeLibrary.add(faArrowLeft, faFloppyDisk, faRotateLeft)

defineOptions({ layout: Layout })

const { setting } = defineProps({
    setting: {
        type: Object,
        required: true,
    },
})

const {
    googleSEOOptionInputs,
    getGoogleSEOOptionInputLabel,
    normalizeFlatOptions,
} = useTheme()

const optionValues = computed(() => {
    return normalizeFlatOptions(setting?.options)
})

const getOptionValue = (optionName, fallback = '') => {
    if (
        optionName in optionValues.value &&
        optionValues.value[optionName] !== null &&
        optionValues.value[optionName] !== undefined
    ) {
        return optionValues.value[optionName]
    }

    return fallback
}

const form = useForm({
    [googleSEOOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER]: getOptionValue(
        googleSEOOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER,
    ),
    [googleSEOOptionInputs.GOOGLE_ANALYTIC_HEADER]: getOptionValue(
        googleSEOOptionInputs.GOOGLE_ANALYTIC_HEADER,
    ),
    [googleSEOOptionInputs.GOOGLE_TAG_MANAGER_HEADER]: getOptionValue(
        googleSEOOptionInputs.GOOGLE_TAG_MANAGER_HEADER,
    ),
    [googleSEOOptionInputs.GOOGLE_TAG_MANAGER_BODY]: getOptionValue(
        googleSEOOptionInputs.GOOGLE_TAG_MANAGER_BODY,
    ),
})

const submit = () => {
    form.post(route('back-office.settings.google-seo.save'), {
        preserveScroll: true,
    })
}

const resetForm = () => {
    form.reset()
    form.clearErrors()
}

onMounted(async () => {
    await nextTick()

    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                {
                    text: 'Settings',
                    href: route('back-office.settings.index'),
                },
                {
                    text: 'Edit Google SEO Setting',
                    active: true,
                },
            ],
        }),
    )
})
</script>

<template>

    <Head title="Edit Google SEO Setting" />

    <div class="w-full space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-950">
                    Edit Google SEO Setting
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Update search-engine and Google service options used across the public site.
                </p>
            </div>

            <Link :href="route('back-office.settings.index')"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                <FontAwesomeIcon :icon="faArrowLeft" class="text-xs" />
                <span>Back</span>
            </Link>
        </div>

        <form class="space-y-6" @submit.prevent="submit">
            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    Google SEO
                </h3>

                <div>
                    <label for="google_search_console_header" class="mb-1 block text-sm font-medium text-gray-700">
                        {{ getGoogleSEOOptionInputLabel(googleSEOOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER) }}
                    </label>

                    <textarea id="google_search_console_header"
                        v-model="form[googleSEOOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER]" rows="4"
                        class="w-full rounded-lg border border-gray-200 px-3 py-2 font-mono text-sm"></textarea>

                    <p v-if="form.errors[googleSEOOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER]"
                        class="mt-1 text-sm text-red-600">
                        {{ form.errors[googleSEOOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER] }}
                    </p>
                </div>

                <div>
                    <label for="google_analytic_header" class="mb-1 block text-sm font-medium text-gray-700">
                        {{ getGoogleSEOOptionInputLabel(googleSEOOptionInputs.GOOGLE_ANALYTIC_HEADER) }}
                    </label>

                    <textarea id="google_analytic_header"
                        v-model="form[googleSEOOptionInputs.GOOGLE_ANALYTIC_HEADER]" rows="4"
                        class="w-full rounded-lg border border-gray-200 px-3 py-2 font-mono text-sm"></textarea>

                    <p v-if="form.errors[googleSEOOptionInputs.GOOGLE_ANALYTIC_HEADER]"
                        class="mt-1 text-sm text-red-600">
                        {{ form.errors[googleSEOOptionInputs.GOOGLE_ANALYTIC_HEADER] }}
                    </p>
                </div>

                <div>
                    <label for="google_tag_manager_header" class="mb-1 block text-sm font-medium text-gray-700">
                        {{ getGoogleSEOOptionInputLabel(googleSEOOptionInputs.GOOGLE_TAG_MANAGER_HEADER) }}
                    </label>

                    <textarea id="google_tag_manager_header"
                        v-model="form[googleSEOOptionInputs.GOOGLE_TAG_MANAGER_HEADER]" rows="4"
                        class="w-full rounded-lg border border-gray-200 px-3 py-2 font-mono text-sm"></textarea>

                    <p v-if="form.errors[googleSEOOptionInputs.GOOGLE_TAG_MANAGER_HEADER]"
                        class="mt-1 text-sm text-red-600">
                        {{ form.errors[googleSEOOptionInputs.GOOGLE_TAG_MANAGER_HEADER] }}
                    </p>
                </div>

                <div>
                    <label for="google_tag_manager_body" class="mb-1 block text-sm font-medium text-gray-700">
                        {{ getGoogleSEOOptionInputLabel(googleSEOOptionInputs.GOOGLE_TAG_MANAGER_BODY) }}
                    </label>

                    <textarea id="google_tag_manager_body"
                        v-model="form[googleSEOOptionInputs.GOOGLE_TAG_MANAGER_BODY]" rows="4"
                        class="w-full rounded-lg border border-gray-200 px-3 py-2 font-mono text-sm"></textarea>

                    <p v-if="form.errors[googleSEOOptionInputs.GOOGLE_TAG_MANAGER_BODY]"
                        class="mt-1 text-sm text-red-600">
                        {{ form.errors[googleSEOOptionInputs.GOOGLE_TAG_MANAGER_BODY] }}
                    </p>
                </div>
            </section>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-60"
                    :disabled="form.processing">
                    <FontAwesomeIcon :icon="faFloppyDisk" class="text-xs" />
                    <span>{{ form.processing ? 'Saving...' : 'Save' }}</span>
                </button>

                <button type="button"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    @click="resetForm">
                    <FontAwesomeIcon :icon="faRotateLeft" class="text-xs" />
                    <span>Reset</span>
                </button>
            </div>
        </form>
    </div>
</template>
