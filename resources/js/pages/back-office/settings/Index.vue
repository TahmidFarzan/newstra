<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { computed, nextTick, onMounted, ref } from 'vue'
import { Head } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'

import {
    faAtom,
    faBroom,
    faBullhorn,
    faCalendarDays,
    faCheck,
    faClock,
    faCopy,
    faFileCode,
    faGlobe,
    faMagnifyingGlass,
    faNewspaper,
    faPenToSquare,
    faPlay,
    faRotateRight,
    faRss,
    faShieldHalved,
    faSitemap,
    faStop,
    faTrashCan,
    faTriangleExclamation,
} from '@fortawesome/free-solid-svg-icons'

import { fetchFromApi } from '@/composables/useApiClient'
import { apiCacheKey, apiCacheTTL } from '@/composables/useApiCache'
import { useTheme } from '@/composables/useSetting'


FontAwesomeLibrary.add(
    faAtom,
    faBroom,
    faBullhorn,
    faCalendarDays,
    faCheck,
    faClock,
    faCopy,
    faFileCode,
    faGlobe,
    faMagnifyingGlass,
    faNewspaper,
    faPenToSquare,
    faPlay,
    faRotateRight,
    faRss,
    faShieldHalved,
    faSitemap,
    faStop,
    faTrashCan,
    faTriangleExclamation,
)

defineOptions({ layout: Layout })

const { themeSetting, googleSEOSetting, googleADSetting, newsSetting } = defineProps({
    themeSetting: {
        type: Object,
        default: null,
    },
    googleSEOSetting: {
        type: Object,
        default: null,
    },
    googleADSetting: {
        type: Object,
        default: null,
    },
    newsSetting: {
        type: Object,
        default: null,
    },
})

const {
    getThemeGroupLabel,
    getThemeOptionInputLabel,
    getGoogleSEOOptionInputLabel,
    getGoogleADOptionInputLabel,
    getNewsSettingOptionInputLabel,
    isTruthyValue,
    normalizeFlatOptions,
    normalizeGroupOptions,
} = useTheme()

const appUrl = String(import.meta.env.VITE_APP_URL || '').replace(/\/$/, '')

const activeTab = ref(null)
const copiedKey = ref(null)

const siteLanguages = ref([])
const defaultLanguage = ref(null)

const tabs = computed(() => [
    {
        key: 'queue',
        label: 'Queue',
        icon: faClock,
    },
    {
        key: 'schedule',
        label: 'Schedule',
        icon: faCalendarDays,
    },
    {
        key: 'sitemap',
        label: 'Sitemap',
        icon: faSitemap,
    },
    {
        key: 'feeds_rss',
        label: 'Feeds & RSS',
        icon: faRss,
    },
    {
        key: 'robots_txt',
        label: 'Robots.txt',
        icon: faGlobe,
    },
    {
        key: 'ads_txt',
        label: 'Ads.txt',
        icon: faFileCode,
    },
    {
        key: 'theme',
        label: 'Theme',
        icon: faPenToSquare,
    },
    {
        key: 'google_seo',
        label: 'Google SEO',
        icon: faMagnifyingGlass,
    },
    {
        key: 'google_ad',
        label: 'Google Ad',
        icon: faBullhorn,
    },
    {
        key: 'news',
        label: 'News Setting',
        icon: faNewspaper,
    },
])

const activeTabKey = computed(() => {
    return activeTab.value ?? tabs.value[0]?.key ?? null
})

const queueActions = computed(() => [
    {
        key: 'queue_start',
        title: 'Start Queue',
        url: route('back-office.settings.queue.start'),
        icon: faPlay,
    },
    {
        key: 'queue_restart',
        title: 'Restart Queue',
        url: route('back-office.settings.queue.restart'),
        icon: faRotateRight,
    },
    {
        key: 'queue_clear',
        title: 'Clear Queue',
        url: route('back-office.settings.queue.clear'),
        icon: faBroom,
    },
    {
        key: 'queue_flush',
        title: 'Flush Queue',
        url: route('back-office.settings.queue.flush'),
        icon: faTrashCan,
    },
    {
        key: 'queue_monitor_stale',
        title: 'Monitor Stale Jobs',
        url: route('back-office.settings.queue.monitor.stale'),
        icon: faTriangleExclamation,
    },
    {
        key: 'queue_monitor_purge',
        title: 'Purge Monitor',
        url: route('back-office.settings.queue.monitor.purge'),
        icon: faShieldHalved,
    },
])

const scheduleActions = computed(() => [
    {
        key: 'schedule_start',
        title: 'Start Schedule',
        url: route('back-office.settings.schedule.start'),
        icon: faPlay,
    },
    {
        key: 'schedule_stop',
        title: 'Stop Schedule',
        url: route('back-office.settings.schedule.stop'),
        icon: faStop,
    },
])

const robotsTxtAction = computed(() => ({
    key: 'robots_txt_edit',
    title: 'Edit Robots.txt',
    url: route('back-office.settings.robots-txt.edit'),
    icon: faPenToSquare,
}))

const adsTxtAction = computed(() => ({
    key: 'ads_txt_edit',
    title: 'Edit Ads.txt',
    url: route('back-office.settings.ads-txt.edit'),
    icon: faPenToSquare,
}))

const themeAction = computed(() => ({
    key: 'theme_edit',
    title: 'Edit Theme Setting',
    url: route('back-office.settings.theme.edit'),
    icon: faPenToSquare,
}))

const googleSEOAction = computed(() => ({
    key: 'google_seo_edit',
    title: 'Edit Google SEO Setting',
    url: route('back-office.settings.google-seo.edit'),
    icon: faPenToSquare,
}))

const googleADAction = computed(() => ({
    key: 'google_ad_edit',
    title: 'Edit Google Ad Setting',
    url: route('back-office.settings.google-ad.edit'),
    icon: faPenToSquare,
}))

const newsSettingAction = computed(() => ({
    key: 'news_setting_edit',
    title: 'Edit News Setting',
    url: route('back-office.settings.news.edit'),
    icon: faPenToSquare,
}))

const themeSections = computed(() => {
    return Object.entries(normalizeGroupOptions(themeSetting?.options)).map(([name, groupOptions]) => ({
        key: name,
        title: getThemeGroupLabel(name),
        options: Object.entries(groupOptions).map(([key, value]) => ({
            key,
            label: getThemeOptionInputLabel(key),
            value,
        })),
    }))
})

const buildFlatSections = (setting, title, getOptionLabel) => {
    const entries = Object.entries(normalizeFlatOptions(setting?.options))

    if (!entries.length) {
        return []
    }

    return [
        {
            key: title.toLowerCase().replace(/\s+/g, '-'),
            title,
            options: entries.map(([key, value]) => ({
                key,
                label: getOptionLabel(key),
                value,
            })),
        },
    ]
}

const googleSEOSections = computed(() => {
    return buildFlatSections(googleSEOSetting, 'Google SEO', getGoogleSEOOptionInputLabel)
})

const googleADSections = computed(() => {
    return buildFlatSections(googleADSetting, 'Google Ad', getGoogleADOptionInputLabel)
})

const newsSettingSections = computed(() => {
    return buildFlatSections(newsSetting, 'News Setting', getNewsSettingOptionInputLabel)
})

const isBooleanValue = (value) => {
    return typeof value === 'boolean'
}

const displayThemeValue = (option) => {
    if (isBooleanValue(option.value)) {
        return isTruthyValue(option.value) ? 'Yes' : 'No'
    }

    if (
        option.value === null ||
        option.value === undefined ||
        option.value === ''
    ) {
        return 'Not set'
    }

    if (typeof option.value === 'object') {
        return JSON.stringify(option.value, null, 2)
    }

    return String(option.value)
}

const isUrlValue = (option) => {
    if (typeof option.value !== 'string' || !option.value) {
        return false
    }

    try {
        const url = new URL(option.value)
        return ['http:', 'https:'].includes(url.protocol)
    } catch {
        return false
    }
}

const sitemapPatterns = [
    {
        key: 'sitemaps_index',
        title: () => 'Sitemap Index',
        path: '/sitemaps.xml',
    },
    {
        key: 'sitemaps_categories',
        title: () => 'Categories Sitemap',
        path: '/sitemaps/categories.xml',
    },
    {
        key: 'sitemaps_tags',
        title: () => 'Tags Sitemap',
        path: '/sitemaps/tags.xml',
    },
    {
        key: 'sitemaps_events',
        title: () => 'Events Sitemap',
        path: '/sitemaps/events.xml',
    },
    {
        key: 'sitemaps_contributors',
        title: () => 'Contributors Sitemap',
        path: '/sitemaps/contributors.xml',
    },
    {
        key: 'sitemaps_news',
        title: () => 'News Sitemap',
        path: '/sitemaps/news.xml',
    },
    {
        key: 'sitemaps_latest_news',
        title: () => 'Latest News Sitemap',
        path: '/sitemaps/latest-news.xml',
    },
    {
        key: 'dynamic_categories_news',
        title: () => 'Category News Sitemap Pattern',
        path: '/categories/{slugTree}/news.xml',
    },
    {
        key: 'dynamic_locations_news',
        title: () => 'Location News Sitemap Pattern',
        path: '/locations/{slugTree}/news.xml',
    },
    {
        key: 'dynamic_events_news',
        title: () => 'Event News Sitemap Pattern',
        path: '/events/{slug}/news.xml',
    },
    {
        key: 'dynamic_tags_news',
        title: () => 'Tag News Sitemap Pattern',
        path: '/tags/{slug}/news.xml',
    },
    {
        key: 'dynamic_contributors_news',
        title: () => 'Contributor News Sitemap Pattern',
        path: '/contributors/{slug}/news.xml',
    },
]

const sitemapLinks = computed(() => {
    return siteLanguages.value.flatMap((language) => {
        const prefix = getLanguagePrefix(language)

        return sitemapPatterns.map((item) => ({
            key: `${language.code}_${item.key}`,
            language: language.name,
            title: item.title(),
            text: `${appUrl}${prefix}${item.path}`,
            copyable: true,
        }))
    })
})

const feedTypes = [
    {
        key: 'rss',
        title: () => 'RSS Feeds',
        icon: faRss,
    },
    {
        key: 'atom',
        title: () => 'Atom Feeds',
        icon: faAtom,
    },
]

const feedPatterns = [
    {
        key: 'news',
        title: () => 'News Feed Pattern',
        path: '/feeds/{type}/news.xml',
    },
    {
        key: 'latest_news',
        title: () => 'Latest News Feed Pattern',
        path: '/feeds/{type}/latest-news.xml',
    },
    {
        key: 'category_news',
        title: () => 'Category News Feed Pattern',
        path: '/feeds/{type}/categories/{slugTree}/news.xml',
    },
    {
        key: 'location_news',
        title: () => 'Location News Feed Pattern',
        path: '/feeds/{type}/locations/{slugTree}/news.xml',
    },
    {
        key: 'event_news',
        title: () => 'Event News Feed Pattern',
        path: '/feeds/{type}/events/{slug}/news.xml',
    },
    {
        key: 'tag_news',
        title: () => 'Tag News Feed Pattern',
        path: '/feeds/{type}/tags/{slug}/news.xml',
    },
    {
        key: 'contributor_news',
        title: () => 'Contributor News Feed Pattern',
        path: '/feeds/{type}/contributors/{slug}/news.xml',
    },
]

const feedGroups = computed(() => {
    return siteLanguages.value.flatMap((language) => {
        const prefix = getLanguagePrefix(language)

        return feedTypes.map((feedType) => ({
            key: `${language.code}_${feedType.key}`,
            language: language.name,
            title: `${feedType.title()} (${language.code.toUpperCase()})`,
            icon: feedType.icon,
            links: feedPatterns.map((pattern) => ({
                key: `${language.code}_${feedType.key}_${pattern.key}`,
                title: pattern.title(),
                text: `${appUrl}${prefix}${pattern.path.replace('{type}', feedType.key)}`,
                copyable: true,
            })),
        }))
    })
})

const loadLanguages = async () => {
    const apiUrl = route('site.languages')

    const response = await fetchFromApi(
        apiUrl,
        {},
        {
            key: `${apiCacheKey.API_LAYOUT_THEME}:${apiUrl}`,
            ttl: apiCacheTTL.SYSTEM_LONG,
        },
    )

    siteLanguages.value = response.items || []
}

const loadDefaultLanguage = async () => {
    const apiUrl = route('site.default-language')

    const response = await fetchFromApi(
        apiUrl,
        {},
        {
            key: `${apiCacheKey.API_LAYOUT_THEME}:${apiUrl}`,
            ttl: apiCacheTTL.SYSTEM_LONG,
        },
    )

    defaultLanguage.value = response
}

const copyToClipboard = async (item) => {
    if (!item?.copyable || !item?.text) return

    try {
        if (navigator?.clipboard?.writeText) {
            await navigator.clipboard.writeText(item.text)
        } else {
            const textarea = document.createElement('textarea')

            textarea.value = item.text
            textarea.setAttribute('readonly', '')
            textarea.style.position = 'absolute'
            textarea.style.left = '-9999px'

            document.body.appendChild(textarea)
            textarea.select()
            document.execCommand('copy')
            document.body.removeChild(textarea)
        }

        copiedKey.value = item.key

        setTimeout(() => {
            if (copiedKey.value === item.key) {
                copiedKey.value = null
            }
        }, 1500)
    } catch (error) {
        console.error('Copy failed:', error)
    }
}

const getLanguagePrefix = (language) => {
    if (!language || !defaultLanguage.value) {
        return ''
    }

    return language.code === defaultLanguage.value.code
        ? ''
        : `/${language.code}`
}

onMounted(async () => {
    await Promise.all([
        loadLanguages(),
        loadDefaultLanguage(),
    ])

    await nextTick()

    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                {
                    text: 'Setting',
                    active: true,
                },
            ],
        }),
    )
})
</script>

<template>

    <Head title="Setting" />

    <div class="w-full space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-950">
                Setting
            </h2>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-4">
                <nav class="-mb-px flex flex-wrap gap-1">
                    <button v-for="tab in tabs" :key="tab.key" type="button"
                        class="inline-flex items-center gap-2 border-b-2 px-4 py-3 text-sm font-medium transition"
                        :class="activeTabKey === tab.key
                            ? 'border-red-600 text-red-600'
                            : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
                            " @click="activeTab = tab.key">
                        <FontAwesomeIcon :icon="tab.icon" class="text-xs" />
                        <span>{{ tab.label }}</span>
                    </button>
                </nav>
            </div>

            <div class="p-4 sm:p-6">
                <div v-if="activeTabKey === 'queue'" class="space-y-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950">
                            Queue Actions
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Run queue management actions from here.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <a v-for="item in queueActions" :key="item.key" :href="item.url"
                            class="group flex items-center justify-between rounded-xl border border-gray-200 bg-white p-4 transition hover:border-red-200 hover:bg-red-50">
                            <div class="flex min-w-0 items-center gap-3">
                                <span
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-red-50 text-red-600 transition group-hover:bg-white">
                                    <FontAwesomeIcon :icon="item.icon" class="text-sm" />
                                </span>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-gray-950">
                                        {{ item.title }}
                                    </p>

                                    <p class="mt-1 truncate font-mono text-xs text-gray-500">
                                        {{ item.url }}
                                    </p>
                                </div>
                            </div>

                            <span class="text-xs font-semibold text-red-600">
                                Run
                            </span>
                        </a>
                    </div>
                </div>

                <div v-else-if="activeTabKey === 'schedule'" class="space-y-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950">
                            Schedule Actions
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Run schedule management actions from here.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <a v-for="item in scheduleActions" :key="item.key" :href="item.url"
                            class="group flex items-center justify-between rounded-xl border border-gray-200 bg-white p-4 transition hover:border-red-200 hover:bg-red-50">
                            <div class="flex min-w-0 items-center gap-3">
                                <span
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-red-50 text-red-600 transition group-hover:bg-white">
                                    <FontAwesomeIcon :icon="item.icon" class="text-sm" />
                                </span>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-gray-950">
                                        {{ item.title }}
                                    </p>

                                    <p class="mt-1 truncate font-mono text-xs text-gray-500">
                                        {{ item.url }}
                                    </p>
                                </div>
                            </div>

                            <span class="text-xs font-semibold text-red-600">
                                Run
                            </span>
                        </a>
                    </div>
                </div>

                <div v-else-if="activeTabKey === 'sitemap'" class="space-y-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950">
                            Sitemap Links
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Click copy button to copy sitemap URL.
                        </p>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-gray-200">
                        <div v-for="item in sitemapLinks" :key="item.key"
                            class="grid grid-cols-1 gap-3 border-b border-gray-100 p-4 last:border-b-0 md:grid-cols-12 md:items-center">
                            <div class="md:col-span-4">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600">
                                        <FontAwesomeIcon :icon="faSitemap" class="text-xs" />
                                    </span>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-gray-950">
                                            {{ item.title }}
                                        </p>

                                        <p class="mt-1 text-xs text-blue-600">
                                            {{ item.language }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="md:col-span-6">
                                <p
                                    class="truncate rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 font-mono text-xs text-gray-700">
                                    {{ item.text }}
                                </p>
                            </div>

                            <div class="flex justify-end md:col-span-2">
                                <button type="button"
                                    class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700"
                                    @click="copyToClipboard(item)">
                                    <FontAwesomeIcon :icon="copiedKey === item.key ? faCheck : faCopy"
                                        class="text-xs" />

                                    <span>
                                        {{
                                            copiedKey === item.key
                                                ? 'Copied'
                                                : 'Copy'
                                        }}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else-if="activeTabKey === 'feeds_rss'" class="space-y-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950">
                            Feeds & RSS Links
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            These feed URLs are dynamic patterns. Replace placeholders with real values before using them.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div v-for="feedGroup in feedGroups" :key="feedGroup.key"
                            class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                            <div class="border-b border-gray-100 p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-red-50 text-red-600">
                                            <FontAwesomeIcon :icon="feedGroup.icon" class="text-sm" />
                                        </span>

                                        <div>
                                            <h4 class="font-semibold text-gray-900">
                                                {{ feedGroup.title }}
                                            </h4>

                                            <p class="text-xs text-blue-600">
                                                {{ feedGroup.language }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div v-for="item in feedGroup.links" :key="item.key"
                                    class="border-b border-gray-100 p-4 last:border-b-0">
                                    <div class="space-y-3">
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ item.title }}
                                        </p>

                                        <p
                                            class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 font-mono text-xs text-gray-700 break-all">
                                            {{ item.text }}
                                        </p>

                                        <button type="button"
                                            class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700"
                                            @click="copyToClipboard(item)">
                                            <FontAwesomeIcon :icon="copiedKey === item.key ? faCheck : faCopy"
                                                class="text-xs" />

                                            <span>
                                                {{
                                                    copiedKey === item.key
                                                        ? 'Copied'
                                                        : 'Copy'
                                                }}
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else-if="activeTabKey === 'robots_txt'" class="space-y-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950">
                            Robots.txt
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Edit your Robots.txt file from here.
                        </p>
                    </div>

                    <a :href="robotsTxtAction.url"
                        class="group inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                        <FontAwesomeIcon :icon="robotsTxtAction.icon" class="text-xs" />

                        <span>
                            Edit
                        </span>
                    </a>
                </div>

                <div v-else-if="activeTabKey === 'ads_txt'" class="space-y-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-950">
                            Ads.txt
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Edit your Ads.txt file from here.
                        </p>
                    </div>

                    <a :href="adsTxtAction.url"
                        class="group inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                        <FontAwesomeIcon :icon="adsTxtAction.icon" class="text-xs" />

                        <span>
                            Edit
                        </span>
                    </a>
                </div>

                <div v-else-if="activeTabKey === 'theme'" class="space-y-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-950">Theme Setting</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                View theme-related options used by the public site.
                            </p>
                        </div>

                        <a :href="themeAction.url"
                            class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 sm:self-auto">
                            <FontAwesomeIcon :icon="themeAction.icon" class="text-xs" />
                            <span>Edit</span>
                        </a>
                    </div>

                    <div v-if="themeSections.length" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <section v-for="section in themeSections" :key="section.key"
                            class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white">
                            <div class="border-b border-gray-100 bg-gray-50 px-4 py-3">
                                <h4 class="text-sm font-semibold text-gray-900">
                                    {{ section.title }}
                                </h4>
                            </div>

                            <div class="divide-y divide-gray-100">
                                <div v-for="option in section.options" :key="option.key"
                                    class="flex min-w-0 flex-col gap-2 px-4 py-3 sm:flex-row sm:items-start sm:justify-between">
                                    <p class="min-w-0 text-sm text-gray-600">
                                        {{ option.label }}
                                    </p>

                                    <div class="min-w-0 text-sm font-medium sm:max-w-[55%] sm:text-right">
                                        <span v-if="isBooleanValue(option.value)"
                                            class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="isTruthyValue(option.value)
                                                ? 'bg-green-50 text-green-700'
                                                : 'bg-gray-100 text-gray-600'">
                                            {{ displayThemeValue(option) }}
                                        </span>

                                        <a v-else-if="isUrlValue(option)" :href="option.value" target="_blank"
                                            rel="noopener noreferrer"
                                            class="break-all text-red-600 underline decoration-red-200 underline-offset-2 hover:text-red-700">
                                            {{ option.value }}
                                        </a>

                                        <span v-else class="whitespace-pre-wrap break-words" :class="option.value === null || option.value === undefined || option.value === ''
                                            ? 'font-normal italic text-gray-400'
                                            : 'text-gray-900'">
                                            {{ displayThemeValue(option) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div v-else class="rounded-xl border border-dashed border-gray-300 px-4 py-10 text-center">
                        <p class="text-sm font-medium text-gray-700">No theme settings available.</p>
                        <p class="mt-1 text-sm text-gray-500">
                            Add theme options to display them here.
                        </p>
                    </div>
                </div>

                <div v-else-if="activeTabKey === 'google_seo'" class="space-y-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-950">Google SEO Setting</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                View Google SEO and search-engine options used by the public site.
                            </p>
                        </div>

                        <a :href="googleSEOAction.url"
                            class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 sm:self-auto">
                            <FontAwesomeIcon :icon="googleSEOAction.icon" class="text-xs" />
                            <span>Edit</span>
                        </a>
                    </div>

                    <div v-if="googleSEOSections.length" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <section v-for="section in googleSEOSections" :key="section.key"
                            class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white">
                            <div class="border-b border-gray-100 bg-gray-50 px-4 py-3">
                                <h4 class="text-sm font-semibold text-gray-900">
                                    {{ section.title }}
                                </h4>
                            </div>

                            <div class="divide-y divide-gray-100">
                                <div v-for="option in section.options" :key="option.key"
                                    class="flex min-w-0 flex-col gap-2 px-4 py-3 sm:flex-row sm:items-start sm:justify-between">
                                    <p class="min-w-0 text-sm text-gray-600">
                                        {{ option.label }}
                                    </p>

                                    <div class="min-w-0 text-sm font-medium sm:max-w-[55%] sm:text-right">
                                        <span v-if="isBooleanValue(option.value)"
                                            class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="isTruthyValue(option.value)
                                                ? 'bg-green-50 text-green-700'
                                                : 'bg-gray-100 text-gray-600'">
                                            {{ displayThemeValue(option) }}
                                        </span>

                                        <a v-else-if="isUrlValue(option)" :href="option.value" target="_blank"
                                            rel="noopener noreferrer"
                                            class="break-all text-red-600 underline decoration-red-200 underline-offset-2 hover:text-red-700">
                                            {{ option.value }}
                                        </a>

                                        <span v-else class="whitespace-pre-wrap break-words" :class="option.value === null || option.value === undefined || option.value === ''
                                            ? 'font-normal italic text-gray-400'
                                            : 'text-gray-900'">
                                            {{ displayThemeValue(option) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div v-else class="rounded-xl border border-dashed border-gray-300 px-4 py-10 text-center">
                        <p class="text-sm font-medium text-gray-700">No Google SEO settings available.</p>
                        <p class="mt-1 text-sm text-gray-500">
                            Add Google SEO options to display them here.
                        </p>
                    </div>
                </div>

                <div v-else-if="activeTabKey === 'google_ad'" class="space-y-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-950">Google Ad Setting</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                View Google Ad options used by the public site.
                            </p>
                        </div>

                        <a :href="googleADAction.url"
                            class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 sm:self-auto">
                            <FontAwesomeIcon :icon="googleADAction.icon" class="text-xs" />
                            <span>Edit</span>
                        </a>
                    </div>

                    <div v-if="googleADSections.length" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <section v-for="section in googleADSections" :key="section.key"
                            class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white">
                            <div class="border-b border-gray-100 bg-gray-50 px-4 py-3">
                                <h4 class="text-sm font-semibold text-gray-900">
                                    {{ section.title }}
                                </h4>
                            </div>

                            <div class="divide-y divide-gray-100">
                                <div v-for="option in section.options" :key="option.key"
                                    class="flex min-w-0 flex-col gap-2 px-4 py-3 sm:flex-row sm:items-start sm:justify-between">
                                    <p class="min-w-0 text-sm text-gray-600">
                                        {{ option.label }}
                                    </p>

                                    <div class="min-w-0 text-sm font-medium sm:max-w-[55%] sm:text-right">
                                        <span v-if="isBooleanValue(option.value)"
                                            class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="isTruthyValue(option.value)
                                                ? 'bg-green-50 text-green-700'
                                                : 'bg-gray-100 text-gray-600'">
                                            {{ displayThemeValue(option) }}
                                        </span>

                                        <a v-else-if="isUrlValue(option)" :href="option.value" target="_blank"
                                            rel="noopener noreferrer"
                                            class="break-all text-red-600 underline decoration-red-200 underline-offset-2 hover:text-red-700">
                                            {{ option.value }}
                                        </a>

                                        <span v-else class="whitespace-pre-wrap break-words" :class="option.value === null || option.value === undefined || option.value === ''
                                            ? 'font-normal italic text-gray-400'
                                            : 'text-gray-900'">
                                            {{ displayThemeValue(option) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div v-else class="rounded-xl border border-dashed border-gray-300 px-4 py-10 text-center">
                        <p class="text-sm font-medium text-gray-700">No Google Ad settings available.</p>
                        <p class="mt-1 text-sm text-gray-500">
                            Add Google Ad options to display them here.
                        </p>
                    </div>
                </div>

                <div v-else-if="activeTabKey === 'news'" class="space-y-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-950">News Setting</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                View news feature options used by the public site.
                            </p>
                        </div>

                        <a :href="newsSettingAction.url"
                            class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 sm:self-auto">
                            <FontAwesomeIcon :icon="newsSettingAction.icon" class="text-xs" />
                            <span>Edit</span>
                        </a>
                    </div>

                    <div v-if="newsSettingSections.length" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <section v-for="section in newsSettingSections" :key="section.key"
                            class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white">
                            <div class="border-b border-gray-100 bg-gray-50 px-4 py-3">
                                <h4 class="text-sm font-semibold text-gray-900">
                                    {{ section.title }}
                                </h4>
                            </div>

                            <div class="divide-y divide-gray-100">
                                <div v-for="option in section.options" :key="option.key"
                                    class="flex min-w-0 flex-col gap-2 px-4 py-3 sm:flex-row sm:items-start sm:justify-between">
                                    <p class="min-w-0 text-sm text-gray-600">
                                        {{ option.label }}
                                    </p>

                                    <div class="min-w-0 text-sm font-medium sm:max-w-[55%] sm:text-right">
                                        <span v-if="isBooleanValue(option.value)"
                                            class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="isTruthyValue(option.value)
                                                ? 'bg-green-50 text-green-700'
                                                : 'bg-gray-100 text-gray-600'">
                                            {{ displayThemeValue(option) }}
                                        </span>

                                        <a v-else-if="isUrlValue(option)" :href="option.value" target="_blank"
                                            rel="noopener noreferrer"
                                            class="break-all text-red-600 underline decoration-red-200 underline-offset-2 hover:text-red-700">
                                            {{ option.value }}
                                        </a>

                                        <span v-else class="whitespace-pre-wrap break-words" :class="option.value === null || option.value === undefined || option.value === ''
                                            ? 'font-normal italic text-gray-400'
                                            : 'text-gray-900'">
                                            {{ displayThemeValue(option) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div v-else class="rounded-xl border border-dashed border-gray-300 px-4 py-10 text-center">
                        <p class="text-sm font-medium text-gray-700">No News Setting options available.</p>
                        <p class="mt-1 text-sm text-gray-500">
                            Add News Setting options to display them here.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
