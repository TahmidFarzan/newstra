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
    themeGroups,
    themeOptionInputs,
    getThemeGroupLabel,
    getThemeOptionInputLabel,
    isTruthyValue,
    normalizeGroupOptions,
} = useTheme()

const optionGroups = computed(() => {
    return normalizeGroupOptions(setting?.options)
})

const getBooleanOptionValue = (groupName, optionName) => {
    const group = optionGroups.value[groupName] ?? null

    if (group && optionName in group) {
        return isTruthyValue(group[optionName])
    }

    return false
}

const getOptionValue = (groupName, optionName) => {
    const group = optionGroups.value[groupName] ?? null

    if (
        group &&
        optionName in group &&
        group[optionName] !== null &&
        group[optionName] !== undefined
    ) {
        return group[optionName]
    }

    return ''
}

const form = useForm({
    [themeGroups.HEADER_MENU]: {
        [themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU]: getBooleanOptionValue(
            themeGroups.HEADER_MENU,
            themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU,
        ),
        [themeOptionInputs.SHOW_NAME_ON_HEADER_MENU]: getBooleanOptionValue(
            themeGroups.HEADER_MENU,
            themeOptionInputs.SHOW_NAME_ON_HEADER_MENU,
        ),
    },
    [themeGroups.TOPBAR_FOOTER_MENU]: {
        [themeOptionInputs.SHOW_TOPBAR_MENU]: getBooleanOptionValue(
            themeGroups.TOPBAR_FOOTER_MENU,
            themeOptionInputs.SHOW_TOPBAR_MENU,
        ),
        [themeOptionInputs.SHOW_FOOTER_MENU]: getBooleanOptionValue(
            themeGroups.TOPBAR_FOOTER_MENU,
            themeOptionInputs.SHOW_FOOTER_MENU,
        ),
    },
    [themeGroups.SOCIAL_LINK]: {
        [themeOptionInputs.FB_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.FB_SOCIAL_LINK),
        [themeOptionInputs.YOUTUBE_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.YOUTUBE_SOCIAL_LINK),
        [themeOptionInputs.GOOGLE_NEWS_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.GOOGLE_NEWS_SOCIAL_LINK),
        [themeOptionInputs.INSTAGRAM_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.INSTAGRAM_SOCIAL_LINK),
        [themeOptionInputs.X_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.X_SOCIAL_LINK),
        [themeOptionInputs.LINKEDIN_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.LINKEDIN_SOCIAL_LINK),
        [themeOptionInputs.TIKTOK_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.TIKTOK_SOCIAL_LINK),
        [themeOptionInputs.WHATSAPP_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.WHATSAPP_SOCIAL_LINK),
        [themeOptionInputs.TELEGRAM_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.TELEGRAM_SOCIAL_LINK),
        [themeOptionInputs.PINTEREST_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.PINTEREST_SOCIAL_LINK),
        [themeOptionInputs.THREADS_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.THREADS_SOCIAL_LINK),
        [themeOptionInputs.REDDIT_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.REDDIT_SOCIAL_LINK),
        [themeOptionInputs.SNAPCHAT_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.SNAPCHAT_SOCIAL_LINK),
        [themeOptionInputs.DISCORD_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.DISCORD_SOCIAL_LINK),
        [themeOptionInputs.MESSENGER_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.MESSENGER_SOCIAL_LINK),
        [themeOptionInputs.GITHUB_SOCIAL_LINK]: getOptionValue(themeGroups.SOCIAL_LINK, themeOptionInputs.GITHUB_SOCIAL_LINK),
    },
})

const socialFields = [
    themeOptionInputs.FB_SOCIAL_LINK,
    themeOptionInputs.YOUTUBE_SOCIAL_LINK,
    themeOptionInputs.GOOGLE_NEWS_SOCIAL_LINK,
    themeOptionInputs.INSTAGRAM_SOCIAL_LINK,
    themeOptionInputs.X_SOCIAL_LINK,
    themeOptionInputs.LINKEDIN_SOCIAL_LINK,
    themeOptionInputs.TIKTOK_SOCIAL_LINK,
    themeOptionInputs.WHATSAPP_SOCIAL_LINK,
    themeOptionInputs.TELEGRAM_SOCIAL_LINK,
    themeOptionInputs.PINTEREST_SOCIAL_LINK,
    themeOptionInputs.THREADS_SOCIAL_LINK,
    themeOptionInputs.REDDIT_SOCIAL_LINK,
    themeOptionInputs.SNAPCHAT_SOCIAL_LINK,
    themeOptionInputs.DISCORD_SOCIAL_LINK,
    themeOptionInputs.MESSENGER_SOCIAL_LINK,
    themeOptionInputs.GITHUB_SOCIAL_LINK,
]

const errorFor = (group, field) => {
    return form.errors[`${group}.${field}`]
}

const submit = () => {
    form.post(route('back-office.settings.theme.save'), {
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
                    text: 'Edit Theme Setting',
                    active: true,
                },
            ],
        }),
    )
})
</script>

<template>

    <Head title="Edit Theme Setting" />

    <div class="w-full space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-950">
                    Edit Theme Setting
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Update theme options used across the public site.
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
                    {{ getThemeGroupLabel(themeGroups.HEADER_MENU) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form[themeGroups.HEADER_MENU][themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU]"
                        type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU) }}</span>
                </label>
                <p v-if="errorFor(themeGroups.HEADER_MENU, themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU)"
                    class="text-sm text-red-600">
                    {{ errorFor(themeGroups.HEADER_MENU, themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU) }}
                </p>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form[themeGroups.HEADER_MENU][themeOptionInputs.SHOW_NAME_ON_HEADER_MENU]"
                        type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_NAME_ON_HEADER_MENU) }}</span>
                </label>
                <p v-if="errorFor(themeGroups.HEADER_MENU, themeOptionInputs.SHOW_NAME_ON_HEADER_MENU)"
                    class="text-sm text-red-600">
                    {{ errorFor(themeGroups.HEADER_MENU, themeOptionInputs.SHOW_NAME_ON_HEADER_MENU) }}
                </p>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeGroupLabel(themeGroups.TOPBAR_FOOTER_MENU) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form[themeGroups.TOPBAR_FOOTER_MENU][themeOptionInputs.SHOW_TOPBAR_MENU]"
                        type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_TOPBAR_MENU) }}</span>
                </label>
                <p v-if="errorFor(themeGroups.TOPBAR_FOOTER_MENU, themeOptionInputs.SHOW_TOPBAR_MENU)"
                    class="text-sm text-red-600">
                    {{ errorFor(themeGroups.TOPBAR_FOOTER_MENU, themeOptionInputs.SHOW_TOPBAR_MENU) }}
                </p>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form[themeGroups.TOPBAR_FOOTER_MENU][themeOptionInputs.SHOW_FOOTER_MENU]"
                        type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_FOOTER_MENU) }}</span>
                </label>
                <p v-if="errorFor(themeGroups.TOPBAR_FOOTER_MENU, themeOptionInputs.SHOW_FOOTER_MENU)"
                    class="text-sm text-red-600">
                    {{ errorFor(themeGroups.TOPBAR_FOOTER_MENU, themeOptionInputs.SHOW_FOOTER_MENU) }}
                </p>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeGroupLabel(themeGroups.SOCIAL_LINK) }}
                </h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div v-for="field in socialFields" :key="field">
                        <label :for="field" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(field) }}
                        </label>

                        <input :id="field" v-model="form[themeGroups.SOCIAL_LINK][field]" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="errorFor(themeGroups.SOCIAL_LINK, field)" class="mt-1 text-sm text-red-600">
                            {{ errorFor(themeGroups.SOCIAL_LINK, field) }}
                        </p>
                    </div>
                </div>
            </section>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60"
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
