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
    themeNames,
    themeOptions,
    getThemeNameLabel,
    getThemeOptionLabel,
    isTruthyValue,
} = useTheme()

const optionGroups = computed(() => {
    return Array.isArray(setting?.options) ? setting.options : []
})

const findGroup = (name) => {
    return optionGroups.value.find((group) => group?.name === name) ?? null
}

const getOptionValue = (groupName, optionName, fallback = null) => {
    const group = findGroup(groupName)
    const option = group?.options?.[optionName]

    return option?.value ?? fallback
}

const getBooleanOptionValue = (groupName, optionName, fallback) => {
    const group = findGroup(groupName)
    const option = group?.options?.[optionName]

    return option?.value === null || option?.value === undefined
        ? fallback
        : isTruthyValue(option.value)
}

const form = useForm({
    show_logo_on_header_menu: getBooleanOptionValue(
        themeNames.HEADER_MENU,
        themeOptions.SHOW_LOGO_ON_HEADER_MENU,
        true,
    ),
    show_name_on_header_menu: getBooleanOptionValue(
        themeNames.HEADER_MENU,
        themeOptions.SHOW_NAME_ON_HEADER_MENU,
        true,
    ),

    show_topbar_menu: getBooleanOptionValue(
        themeNames.TOPBAR_FOOTER_MENU,
        themeOptions.SHOW_TOPBAR_MENU,
        true,
    ),
    show_footer_menu: getBooleanOptionValue(
        themeNames.TOPBAR_FOOTER_MENU,
        themeOptions.SHOW_FOOTER_MENU,
        true,
    ),

    fb_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.FB_SOCIAL_LINK,
        '',
    ) ?? '',
    youtube_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.YOUTUBE_SOCIAL_LINK,
        '',
    ) ?? '',
    google_news_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.GOOGLE_NEWS_SOCIAL_LINK,
        '',
    ) ?? '',
    instagram_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.INSTAGRAM_SOCIAL_LINK,
        '',
    ) ?? '',
    x_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.X_SOCIAL_LINK,
        '',
    ) ?? '',
    linkedin_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.LINKEDIN_SOCIAL_LINK,
        '',
    ) ?? '',
    tiktok_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.TIKTOK_SOCIAL_LINK,
        '',
    ) ?? '',
    whatsapp_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.WHATSAPP_SOCIAL_LINK,
        '',
    ) ?? '',
    telegram_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.TELEGRAM_SOCIAL_LINK,
        '',
    ) ?? '',
    pinterest_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.PINTEREST_SOCIAL_LINK,
        '',
    ) ?? '',
    threads_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.THREADS_SOCIAL_LINK,
        '',
    ) ?? '',
    reddit_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.REDDIT_SOCIAL_LINK,
        '',
    ) ?? '',
    snapchat_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.SNAPCHAT_SOCIAL_LINK,
        '',
    ) ?? '',
    discord_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.DISCORD_SOCIAL_LINK,
        '',
    ) ?? '',
    messenger_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.MESSENGER_SOCIAL_LINK,
        '',
    ) ?? '',
    github_social_link: getOptionValue(
        themeNames.SOCIAL_LINK,
        themeOptions.GITHUB_SOCIAL_LINK,
        '',
    ) ?? '',

    show_breaking_news: getBooleanOptionValue(
        themeNames.SITE_EXTRA_FEATURE,
        themeOptions.SHOW_BREAKING_NEWS,
        true,
    ),
    show_trends: getBooleanOptionValue(
        themeNames.SITE_EXTRA_FEATURE,
        themeOptions.SHOW_TRENDS,
        true,
    ),
    show_surveys: getBooleanOptionValue(
        themeNames.SITE_EXTRA_FEATURE,
        themeOptions.SHOW_SURVEYS,
        true,
    ),
    show_quizzes: getBooleanOptionValue(
        themeNames.SITE_EXTRA_FEATURE,
        themeOptions.SHOW_QUIZZES,
        true,
    ),

    google_search_console_header: getOptionValue(
        themeNames.GOOGLE_SEO_SERVICE,
        themeOptions.GOOGLE_SEARCH_CONSOLE_HEADER,
        '',
    ) ?? '',
    google_analytic_header: getOptionValue(
        themeNames.GOOGLE_SEO_SERVICE,
        themeOptions.GOOGLE_ANALYTIC_HEADER,
        '',
    ) ?? '',
    google_tag_manager_header: getOptionValue(
        themeNames.GOOGLE_SEO_SERVICE,
        themeOptions.GOOGLE_TAG_MANAGER_HEADER,
        '',
    ) ?? '',
    google_tag_manager_body: getOptionValue(
        themeNames.GOOGLE_SEO_SERVICE,
        themeOptions.GOOGLE_TAG_MANAGER_BODY,
        '',
    ) ?? '',

    google_ad_enable: getBooleanOptionValue(
        themeNames.GOOGLE_AD,
        themeOptions.GOOGLE_AD_ENABLE,
        false,
    ),
})

const socialLinkFields = computed(() => [
    { key: 'fb_social_link', option: themeOptions.FB_SOCIAL_LINK },
    { key: 'youtube_social_link', option: themeOptions.YOUTUBE_SOCIAL_LINK },
    { key: 'google_news_social_link', option: themeOptions.GOOGLE_NEWS_SOCIAL_LINK },
    { key: 'instagram_social_link', option: themeOptions.INSTAGRAM_SOCIAL_LINK },
    { key: 'x_social_link', option: themeOptions.X_SOCIAL_LINK },
    { key: 'linkedin_social_link', option: themeOptions.LINKEDIN_SOCIAL_LINK },
    { key: 'tiktok_social_link', option: themeOptions.TIKTOK_SOCIAL_LINK },
    { key: 'whatsapp_social_link', option: themeOptions.WHATSAPP_SOCIAL_LINK },
    { key: 'telegram_social_link', option: themeOptions.TELEGRAM_SOCIAL_LINK },
    { key: 'pinterest_social_link', option: themeOptions.PINTEREST_SOCIAL_LINK },
    { key: 'threads_social_link', option: themeOptions.THREADS_SOCIAL_LINK },
    { key: 'reddit_social_link', option: themeOptions.REDDIT_SOCIAL_LINK },
    { key: 'snapchat_social_link', option: themeOptions.SNAPCHAT_SOCIAL_LINK },
    { key: 'discord_social_link', option: themeOptions.DISCORD_SOCIAL_LINK },
    { key: 'messenger_social_link', option: themeOptions.MESSENGER_SOCIAL_LINK },
    { key: 'github_social_link', option: themeOptions.GITHUB_SOCIAL_LINK },
])

const siteFeatureFields = computed(() => [
    { key: 'show_breaking_news', option: themeOptions.SHOW_BREAKING_NEWS },
    { key: 'show_trends', option: themeOptions.SHOW_TRENDS },
    { key: 'show_surveys', option: themeOptions.SHOW_SURVEYS },
    { key: 'show_quizzes', option: themeOptions.SHOW_QUIZZES },
])

const seoFields = computed(() => [
    {
        key: 'google_search_console_header',
        option: themeOptions.GOOGLE_SEARCH_CONSOLE_HEADER,
    },
    {
        key: 'google_analytic_header',
        option: themeOptions.GOOGLE_ANALYTIC_HEADER,
    },
    {
        key: 'google_tag_manager_header',
        option: themeOptions.GOOGLE_TAG_MANAGER_HEADER,
    },
    {
        key: 'google_tag_manager_body',
        option: themeOptions.GOOGLE_TAG_MANAGER_BODY,
    },
])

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
                    {{ getThemeNameLabel(themeNames.HEADER_MENU) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_logo_on_header_menu" type="checkbox"
                        class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionLabel(themeOptions.SHOW_LOGO_ON_HEADER_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_logo_on_header_menu" class="text-sm text-red-600">
                    {{ form.errors.show_logo_on_header_menu }}
                </p>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_name_on_header_menu" type="checkbox"
                        class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionLabel(themeOptions.SHOW_NAME_ON_HEADER_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_name_on_header_menu" class="text-sm text-red-600">
                    {{ form.errors.show_name_on_header_menu }}
                </p>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeNameLabel(themeNames.TOPBAR_FOOTER_MENU) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_topbar_menu" type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionLabel(themeOptions.SHOW_TOPBAR_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_topbar_menu" class="text-sm text-red-600">
                    {{ form.errors.show_topbar_menu }}
                </p>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_footer_menu" type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionLabel(themeOptions.SHOW_FOOTER_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_footer_menu" class="text-sm text-red-600">
                    {{ form.errors.show_footer_menu }}
                </p>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeNameLabel(themeNames.SOCIAL_LINK) }}
                </h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div v-for="field in socialLinkFields" :key="field.key">
                        <label :for="field.key" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionLabel(field.option) }}
                        </label>

                        <input :id="field.key" v-model="form[field.key]" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors[field.key]" class="mt-1 text-sm text-red-600">
                            {{ form.errors[field.key] }}
                        </p>
                    </div>
                </div>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    Site Extra Features
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div v-for="field in siteFeatureFields" :key="field.key"
                        class="rounded-lg border border-gray-100 p-4">
                        <label class="flex items-center gap-3 text-sm text-gray-700">
                            <input :id="field.key" v-model="form[field.key]" type="checkbox"
                                class="h-4 w-4 rounded border-gray-300" />
                            <span>{{ getThemeOptionLabel(field.option) }}</span>
                        </label>

                        <p v-if="form.errors[field.key]" class="mt-2 text-sm text-red-600">
                            {{ form.errors[field.key] }}
                        </p>
                    </div>
                </div>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeNameLabel(themeNames.GOOGLE_SEO_SERVICE) }}
                </h3>

                <div v-for="field in seoFields" :key="field.key">
                    <label :for="field.key" class="mb-1 block text-sm font-medium text-gray-700">
                        {{ getThemeOptionLabel(field.option) }}
                    </label>

                    <textarea :id="field.key" v-model="form[field.key]" rows="4"
                        class="w-full rounded-lg border border-gray-200 px-3 py-2 font-mono text-sm"></textarea>

                    <p v-if="form.errors[field.key]" class="mt-1 text-sm text-red-600">
                        {{ form.errors[field.key] }}
                    </p>
                </div>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeNameLabel(themeNames.GOOGLE_AD) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.google_ad_enable" type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionLabel(themeOptions.GOOGLE_AD_ENABLE) }}</span>
                </label>

                <p v-if="form.errors.google_ad_enable" class="text-sm text-red-600">
                    {{ form.errors.google_ad_enable }}
                </p>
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
