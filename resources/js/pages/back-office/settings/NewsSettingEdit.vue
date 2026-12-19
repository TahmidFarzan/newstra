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

import { useSetting } from '@/composables/useSetting'

FontAwesomeLibrary.add(faArrowLeft, faFloppyDisk, faRotateLeft)

defineOptions({ layout: Layout })

const { setting } = defineProps({
    setting: {
        type: Object,
        required: true,
    },
})

const {
    newsSettingOptionInputs,
    getNewsSettingOptionInputLabel,
    isTruthyValue,
    normalizeFlatOptions,
} = useSetting()

const optionValues = computed(() => {
    return normalizeFlatOptions(setting?.options)
})

const getOptionValue = (optionName, fallback = false) => {
    if (optionName in optionValues.value) {
        return optionValues.value[optionName]
    }

    return fallback
}

const form = useForm({
    [newsSettingOptionInputs.SHOW_BREAKING_NEWS]: isTruthyValue(
        getOptionValue(newsSettingOptionInputs.SHOW_BREAKING_NEWS, false),
    ),
    [newsSettingOptionInputs.SHOW_TRENDS]: isTruthyValue(
        getOptionValue(newsSettingOptionInputs.SHOW_TRENDS, false),
    ),
    [newsSettingOptionInputs.SHOW_SURVEYS]: isTruthyValue(
        getOptionValue(newsSettingOptionInputs.SHOW_SURVEYS, false),
    ),
    [newsSettingOptionInputs.SHOW_QUIZZES]: isTruthyValue(
        getOptionValue(newsSettingOptionInputs.SHOW_QUIZZES, false),
    ),
})

const newsFields = [
    newsSettingOptionInputs.SHOW_BREAKING_NEWS,
    newsSettingOptionInputs.SHOW_TRENDS,
    newsSettingOptionInputs.SHOW_SURVEYS,
    newsSettingOptionInputs.SHOW_QUIZZES,
]

const submit = () => {
    form.post(route('back-office.settings.news.save'), {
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
                    text: 'Edit News Setting',
                    active: true,
                },
            ],
        }),
    )
})
</script>

<template>

    <Head title="Edit News Setting" />

    <div class="w-full space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-950">
                    Edit News Setting
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Update news feature options used across the public site.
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
                    News Setting
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div v-for="field in newsFields" :key="field" class="rounded-lg border border-gray-100 p-4">
                        <label class="flex items-center gap-3 text-sm text-gray-700">
                            <input v-model="form[field]" :id="field" type="checkbox"
                                class="h-4 w-4 rounded border-gray-300" />
                            <span>{{ getNewsSettingOptionInputLabel(field) }}</span>
                        </label>

                        <p v-if="form.errors[field]" class="mt-2 text-sm text-red-600">
                            {{ form.errors[field] }}
                        </p>
                    </div>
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
