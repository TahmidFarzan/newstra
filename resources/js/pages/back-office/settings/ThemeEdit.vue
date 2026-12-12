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
    themeGroup,
    themeOptionInputs,
    getThemeGroupLabel,
    getThemeOptionInputLabel,
    isTruthyValue,
} = useTheme()

const optionGroups = computed(() => {
    return setting?.options && typeof setting.options === 'object' && !Array.isArray(setting.options)
        ? setting.options
        : {}
})

const findGroup = (name) => {
    return optionGroups.value?.[name] ?? null
}

const getOptionValue = (groupName, optionName, fallback = null) => {
    const group = findGroup(groupName)

    return group?.[optionName] ?? fallback
}

const getBooleanOptionValue = (groupName, optionName, fallback) => {
    const group = findGroup(groupName)
    const value = group?.[optionName]

    return value === null || value === undefined
        ? fallback
        : isTruthyValue(value)
}

const form = useForm({
    show_logo_on_header_menu: getBooleanOptionValue(
        themeGroup.HEADER_MENU,
        themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU,
        true,
    ),
    show_name_on_header_menu: getBooleanOptionValue(
        themeGroup.HEADER_MENU,
        themeOptionInputs.SHOW_NAME_ON_HEADER_MENU,
        true,
    ),

    show_topbar_menu: getBooleanOptionValue(
        themeGroup.TOPBAR_FOOTER_MENU,
        themeOptionInputs.SHOW_TOPBAR_MENU,
        true,
    ),
    show_footer_menu: getBooleanOptionValue(
        themeGroup.TOPBAR_FOOTER_MENU,
        themeOptionInputs.SHOW_FOOTER_MENU,
        true,
    ),

    fb_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.FB_SOCIAL_LINK,
        '',
    ) ?? '',
    youtube_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.YOUTUBE_SOCIAL_LINK,
        '',
    ) ?? '',
    google_news_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.GOOGLE_NEWS_SOCIAL_LINK,
        '',
    ) ?? '',
    instagram_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.INSTAGRAM_SOCIAL_LINK,
        '',
    ) ?? '',
    x_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.X_SOCIAL_LINK,
        '',
    ) ?? '',
    linkedin_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.LINKEDIN_SOCIAL_LINK,
        '',
    ) ?? '',
    tiktok_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.TIKTOK_SOCIAL_LINK,
        '',
    ) ?? '',
    whatsapp_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.WHATSAPP_SOCIAL_LINK,
        '',
    ) ?? '',
    telegram_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.TELEGRAM_SOCIAL_LINK,
        '',
    ) ?? '',
    pinterest_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.PINTEREST_SOCIAL_LINK,
        '',
    ) ?? '',
    threads_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.THREADS_SOCIAL_LINK,
        '',
    ) ?? '',
    reddit_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.REDDIT_SOCIAL_LINK,
        '',
    ) ?? '',
    snapchat_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.SNAPCHAT_SOCIAL_LINK,
        '',
    ) ?? '',
    discord_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.DISCORD_SOCIAL_LINK,
        '',
    ) ?? '',
    messenger_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.MESSENGER_SOCIAL_LINK,
        '',
    ) ?? '',
    github_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.GITHUB_SOCIAL_LINK,
        '',
    ) ?? '',

    show_breaking_news: getBooleanOptionValue(
        themeGroup.SITE_EXTRA_FEATURE,
        themeOptionInputs.SHOW_BREAKING_NEWS,
        true,
    ),
    show_trends: getBooleanOptionValue(
        themeGroup.SITE_EXTRA_FEATURE,
        themeOptionInputs.SHOW_TRENDS,
        true,
    ),
    show_surveys: getBooleanOptionValue(
        themeGroup.SITE_EXTRA_FEATURE,
        themeOptionInputs.SHOW_SURVEYS,
        true,
    ),
    show_quizzes: getBooleanOptionValue(
        themeGroup.SITE_EXTRA_FEATURE,
        themeOptionInputs.SHOW_QUIZZES,
        true,
    ),

    google_ad_enable: getBooleanOptionValue(
        themeGroup.GOOGLE_AD,
        themeOptionInputs.GOOGLE_AD_ENABLE,
        false,
    ),
})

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
                    {{ getThemeGroupLabel(themeGroup.HEADER_MENU) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_logo_on_header_menu" type="checkbox"
                        class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_logo_on_header_menu" class="text-sm text-red-600">
                    {{ form.errors.show_logo_on_header_menu }}
                </p>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_name_on_header_menu" type="checkbox"
                        class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_NAME_ON_HEADER_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_name_on_header_menu" class="text-sm text-red-600">
                    {{ form.errors.show_name_on_header_menu }}
                </p>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeGroupLabel(themeGroup.TOPBAR_FOOTER_MENU) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_topbar_menu" type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_TOPBAR_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_topbar_menu" class="text-sm text-red-600">
                    {{ form.errors.show_topbar_menu }}
                </p>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.show_footer_menu" type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_FOOTER_MENU) }}</span>
                </label>
                <p v-if="form.errors.show_footer_menu" class="text-sm text-red-600">
                    {{ form.errors.show_footer_menu }}
                </p>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeGroupLabel(themeGroup.SOCIAL_LINK) }}
                </h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="fb_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.FB_SOCIAL_LINK) }}
                        </label>

                        <input id="fb_social_link" v-model="form.fb_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.fb_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.fb_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="youtube_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.YOUTUBE_SOCIAL_LINK) }}
                        </label>

                        <input id="youtube_social_link" v-model="form.youtube_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.youtube_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.youtube_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="google_news_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.GOOGLE_NEWS_SOCIAL_LINK) }}
                        </label>

                        <input id="google_news_social_link" v-model="form.google_news_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.google_news_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.google_news_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="instagram_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.INSTAGRAM_SOCIAL_LINK) }}
                        </label>

                        <input id="instagram_social_link" v-model="form.instagram_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.instagram_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.instagram_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="x_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.X_SOCIAL_LINK) }}
                        </label>

                        <input id="x_social_link" v-model="form.x_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.x_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.x_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="linkedin_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.LINKEDIN_SOCIAL_LINK) }}
                        </label>

                        <input id="linkedin_social_link" v-model="form.linkedin_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.linkedin_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.linkedin_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="tiktok_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.TIKTOK_SOCIAL_LINK) }}
                        </label>

                        <input id="tiktok_social_link" v-model="form.tiktok_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.tiktok_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.tiktok_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="whatsapp_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.WHATSAPP_SOCIAL_LINK) }}
                        </label>

                        <input id="whatsapp_social_link" v-model="form.whatsapp_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.whatsapp_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.whatsapp_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="telegram_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.TELEGRAM_SOCIAL_LINK) }}
                        </label>

                        <input id="telegram_social_link" v-model="form.telegram_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.telegram_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.telegram_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="pinterest_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.PINTEREST_SOCIAL_LINK) }}
                        </label>

                        <input id="pinterest_social_link" v-model="form.pinterest_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.pinterest_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.pinterest_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="threads_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.THREADS_SOCIAL_LINK) }}
                        </label>

                        <input id="threads_social_link" v-model="form.threads_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.threads_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.threads_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="reddit_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.REDDIT_SOCIAL_LINK) }}
                        </label>

                        <input id="reddit_social_link" v-model="form.reddit_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.reddit_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.reddit_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="snapchat_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.SNAPCHAT_SOCIAL_LINK) }}
                        </label>

                        <input id="snapchat_social_link" v-model="form.snapchat_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.snapchat_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.snapchat_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="discord_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.DISCORD_SOCIAL_LINK) }}
                        </label>

                        <input id="discord_social_link" v-model="form.discord_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.discord_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.discord_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="messenger_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.MESSENGER_SOCIAL_LINK) }}
                        </label>

                        <input id="messenger_social_link" v-model="form.messenger_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.messenger_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.messenger_social_link }}
                        </p>
                    </div>

                    <div>
                        <label for="github_social_link" class="mb-1 block text-sm font-medium text-gray-700">
                            {{ getThemeOptionInputLabel(themeOptionInputs.GITHUB_SOCIAL_LINK) }}
                        </label>

                        <input id="github_social_link" v-model="form.github_social_link" type="url"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />

                        <p v-if="form.errors.github_social_link" class="mt-1 text-sm text-red-600">
                            {{ form.errors.github_social_link }}
                        </p>
                    </div>
                </div>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    Site Extra Features
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-gray-100 p-4">
                        <label class="flex items-center gap-3 text-sm text-gray-700">
                            <input id="show_breaking_news" v-model="form.show_breaking_news" type="checkbox"
                                class="h-4 w-4 rounded border-gray-300" />
                            <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_BREAKING_NEWS) }}</span>
                        </label>

                        <p v-if="form.errors.show_breaking_news" class="mt-2 text-sm text-red-600">
                            {{ form.errors.show_breaking_news }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 p-4">
                        <label class="flex items-center gap-3 text-sm text-gray-700">
                            <input id="show_trends" v-model="form.show_trends" type="checkbox"
                                class="h-4 w-4 rounded border-gray-300" />
                            <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_TRENDS) }}</span>
                        </label>

                        <p v-if="form.errors.show_trends" class="mt-2 text-sm text-red-600">
                            {{ form.errors.show_trends }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 p-4">
                        <label class="flex items-center gap-3 text-sm text-gray-700">
                            <input id="show_surveys" v-model="form.show_surveys" type="checkbox"
                                class="h-4 w-4 rounded border-gray-300" />
                            <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_SURVEYS) }}</span>
                        </label>

                        <p v-if="form.errors.show_surveys" class="mt-2 text-sm text-red-600">
                            {{ form.errors.show_surveys }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 p-4">
                        <label class="flex items-center gap-3 text-sm text-gray-700">
                            <input id="show_quizzes" v-model="form.show_quizzes" type="checkbox"
                                class="h-4 w-4 rounded border-gray-300" />
                            <span>{{ getThemeOptionInputLabel(themeOptionInputs.SHOW_QUIZZES) }}</span>
                        </label>

                        <p v-if="form.errors.show_quizzes" class="mt-2 text-sm text-red-600">
                            {{ form.errors.show_quizzes }}
                        </p>
                    </div>
                </div>
            </section>

            <section class="space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-gray-100 pb-2 text-base font-semibold text-gray-950">
                    {{ getThemeGroupLabel(themeGroup.GOOGLE_AD) }}
                </h3>

                <label class="flex items-center gap-3 text-sm text-gray-700">
                    <input v-model="form.google_ad_enable" type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                    <span>{{ getThemeOptionInputLabel(themeOptionInputs.GOOGLE_AD_ENABLE) }}</span>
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
