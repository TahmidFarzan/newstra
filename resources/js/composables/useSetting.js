export const settings = Object.freeze({
    THEME_SETTING: 'Theme Setting',
    GOOGLE_SEO_SETTING: 'Google SEO Setting',
    GOOGLE_AD_SETTING: 'Google Ad Setting',
    NEWS_SETTING: 'News Setting',
})

export const themeGroups = Object.freeze({
    HEADER_MENU: 'header-menu',
    TOPBAR_FOOTER_MENU: 'topbar-footer-menu',
    SOCIAL_LINK: 'social-link',
    SITE_EXTRA_FEATURE: 'site-extra-feature',
})

export const themeGroupLabels = Object.freeze({
    [themeGroups.HEADER_MENU]: 'Header Menu',
    [themeGroups.TOPBAR_FOOTER_MENU]: 'Topbar & Footer Menu',
    [themeGroups.SOCIAL_LINK]: 'Social Links',
    [themeGroups.SITE_EXTRA_FEATURE]: 'News Setting',
})

export const themeOptionInputs = Object.freeze({
    SHOW_FOOTER_MENU: 'show_footer_menu',
    SHOW_TOPBAR_MENU: 'show_topbar_menu',

    FB_SOCIAL_LINK: 'fb_social_link',
    YOUTUBE_SOCIAL_LINK: 'youtube_social_link',
    GOOGLE_NEWS_SOCIAL_LINK: 'google_news_social_link',
    INSTAGRAM_SOCIAL_LINK: 'instagram_social_link',
    X_SOCIAL_LINK: 'x_social_link',
    LINKEDIN_SOCIAL_LINK: 'linkedin_social_link',
    TIKTOK_SOCIAL_LINK: 'tiktok_social_link',
    WHATSAPP_SOCIAL_LINK: 'whatsapp_social_link',
    TELEGRAM_SOCIAL_LINK: 'telegram_social_link',
    PINTEREST_SOCIAL_LINK: 'pinterest_social_link',
    THREADS_SOCIAL_LINK: 'threads_social_link',
    REDDIT_SOCIAL_LINK: 'reddit_social_link',
    SNAPCHAT_SOCIAL_LINK: 'snapchat_social_link',
    DISCORD_SOCIAL_LINK: 'discord_social_link',
    MESSENGER_SOCIAL_LINK: 'messenger_social_link',
    GITHUB_SOCIAL_LINK: 'github_social_link',

    SHOW_LOGO_ON_HEADER_MENU: 'show_logo_on_header_menu',
    SHOW_NAME_ON_HEADER_MENU: 'show_name_on_header_menu',

    SHOW_BREAKING_NEWS: 'show_breaking_news',
    SHOW_TRENDS: 'show_trends',
    SHOW_SURVEYS: 'show_surveys',
    SHOW_QUIZZES: 'show_quizzes',
})

export const themeOptionInputLabels = Object.freeze({
    [themeOptionInputs.SHOW_FOOTER_MENU]: 'Show footer menu',
    [themeOptionInputs.SHOW_TOPBAR_MENU]: 'Show topbar menu',

    [themeOptionInputs.FB_SOCIAL_LINK]: 'Facebook',
    [themeOptionInputs.YOUTUBE_SOCIAL_LINK]: 'YouTube',
    [themeOptionInputs.GOOGLE_NEWS_SOCIAL_LINK]: 'Google News',
    [themeOptionInputs.INSTAGRAM_SOCIAL_LINK]: 'Instagram',
    [themeOptionInputs.X_SOCIAL_LINK]: 'X',
    [themeOptionInputs.LINKEDIN_SOCIAL_LINK]: 'LinkedIn',
    [themeOptionInputs.TIKTOK_SOCIAL_LINK]: 'TikTok',
    [themeOptionInputs.WHATSAPP_SOCIAL_LINK]: 'WhatsApp',
    [themeOptionInputs.TELEGRAM_SOCIAL_LINK]: 'Telegram',
    [themeOptionInputs.PINTEREST_SOCIAL_LINK]: 'Pinterest',
    [themeOptionInputs.THREADS_SOCIAL_LINK]: 'Threads',
    [themeOptionInputs.REDDIT_SOCIAL_LINK]: 'Reddit',
    [themeOptionInputs.SNAPCHAT_SOCIAL_LINK]: 'Snapchat',
    [themeOptionInputs.DISCORD_SOCIAL_LINK]: 'Discord',
    [themeOptionInputs.MESSENGER_SOCIAL_LINK]: 'Messenger',
    [themeOptionInputs.GITHUB_SOCIAL_LINK]: 'GitHub',

    [themeOptionInputs.SHOW_LOGO_ON_HEADER_MENU]: 'Show logo on header menu',
    [themeOptionInputs.SHOW_NAME_ON_HEADER_MENU]: 'Show name on header menu',

    [themeOptionInputs.SHOW_BREAKING_NEWS]: 'Show breaking news',
    [themeOptionInputs.SHOW_TRENDS]: 'Show trends',
    [themeOptionInputs.SHOW_SURVEYS]: 'Show surveys',
    [themeOptionInputs.SHOW_QUIZZES]: 'Show quizzes',
})

export const googleSEOOptionInputs = Object.freeze({
    GOOGLE_SEARCH_CONSOLE_HEADER: 'google_search_console_header',
    GOOGLE_ANALYTIC_HEADER: 'google_analytic_header',
    GOOGLE_TAG_MANAGER_HEADER: 'google_tag_manager_header',
    GOOGLE_TAG_MANAGER_BODY: 'google_tag_manager_body',
})

export const googleSEOOptionInputLabels = Object.freeze({
    [googleSEOOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER]: 'Google Search Console Header',
    [googleSEOOptionInputs.GOOGLE_ANALYTIC_HEADER]: 'Google Analytics Header',
    [googleSEOOptionInputs.GOOGLE_TAG_MANAGER_HEADER]: 'Google Tag Manager Header',
    [googleSEOOptionInputs.GOOGLE_TAG_MANAGER_BODY]: 'Google Tag Manager Body',
})

export const googleADOptionInputs = Object.freeze({
    GOOGLE_AD_ENABLE: 'google_ad_enable',
})

export const googleADOptionInputLabels = Object.freeze({
    [googleADOptionInputs.GOOGLE_AD_ENABLE]: 'Google ad enable',
})

export const newsSettingOptionInputs = Object.freeze({
    SHOW_BREAKING_NEWS: themeOptionInputs.SHOW_BREAKING_NEWS,
    SHOW_TRENDS: themeOptionInputs.SHOW_TRENDS,
    SHOW_SURVEYS: themeOptionInputs.SHOW_SURVEYS,
    SHOW_QUIZZES: themeOptionInputs.SHOW_QUIZZES,
})

export const newsSettingOptionInputLabels = Object.freeze({
    [newsSettingOptionInputs.SHOW_BREAKING_NEWS]: 'Show breaking news',
    [newsSettingOptionInputs.SHOW_TRENDS]: 'Show trends',
    [newsSettingOptionInputs.SHOW_SURVEYS]: 'Show surveys',
    [newsSettingOptionInputs.SHOW_QUIZZES]: 'Show quizzes',
})

const normalizeOptionValue = (option) => {
    if (
        option &&
        typeof option === 'object' &&
        !Array.isArray(option) &&
        Object.keys(option).length === 1 &&
        'value' in option
    ) {
        return option.value
    }

    return option
}

const normalizeOptionName = (optionName) => {
    return String(optionName).replace(/-/g, '_')
}

const normalizeOptionsMap = (options) => {
    if (!options || typeof options !== 'object' || Array.isArray(options)) {
        return {}
    }

    return Object.fromEntries(
        Object.entries(options).map(([optionName, option]) => [
            normalizeOptionName(optionName),
            normalizeOptionValue(option),
        ]),
    )
}

export const normalizeGroupOptions = (options, optionGroups = {}) => {
    if (!options || typeof options !== 'object') {
        return {}
    }

    const groups = {}

    if (Array.isArray(options)) {
        options.forEach((group) => {
            if (
                !group ||
                typeof group !== 'object' ||
                typeof group.name !== 'string'
            ) {
                return
            }

            groups[group.name] = normalizeOptionsMap(group.options)
        })

        return groups
    }

    Object.entries(options).forEach(([name, value]) => {
        const isGroup =
            value &&
            typeof value === 'object' &&
            !Array.isArray(value) &&
            !('value' in value)

        if (isGroup) {
            groups[name] = normalizeOptionsMap(value)
            return
        }

        const groupName =
            optionGroups[normalizeOptionName(name)] ?? optionGroups[name] ?? name

        if (!groups[groupName]) {
            groups[groupName] = {}
        }

        groups[groupName][normalizeOptionName(name)] = normalizeOptionValue(value)
    })

    return groups
}

export const normalizeFlatOptions = (options) => {
    if (!Array.isArray(options)) {
        return normalizeOptionsMap(options)
    }

    return options.reduce((flatOptions, group) => {
        if (!group || typeof group !== 'object') {
            return flatOptions
        }

        Object.entries(group.options ?? {}).forEach(([optionName, optionValue]) => {
            flatOptions[normalizeOptionName(optionName)] = normalizeOptionValue(optionValue)
        })

        return flatOptions
    }, {})
}

export const formatThemeValue = (value) => {
    if (value === null || value === undefined) {
        return ''
    }

    if (typeof value !== 'object') {
        return String(value)
    }

    return JSON.stringify(value, null, 2)
}

export function useSetting() {
    const isEmpty = (value) => {
        return value === null ||
            value === undefined ||
            (typeof value === 'string' && value.trim() === '')
    }

    const hasValue = (value) => {
        return value !== null &&
            value !== undefined &&
            value !== ''
    }

    const isTruthyValue = (value) => {
        return value === true ||
            value === 1 ||
            value === '1' ||
            String(value).toLowerCase() === 'true' ||
            String(value).toLowerCase() === 'yes' ||
            String(value).toLowerCase() === 'on'
    }

    const formatLabel = (value) => {
        return String(value || '')
            .replace(/[-_]+/g, ' ')
            .replace(/\b\w/g, (character) => character.toUpperCase())
    }

    const getThemeGroupLabel = (name) => {
        return themeGroupLabels[name] || formatLabel(name)
    }

    const getThemeOptionInputLabel = (option) => {
        return themeOptionInputLabels[option] || formatLabel(option)
    }

    const getGoogleSEOOptionInputLabel = (option) => {
        return googleSEOOptionInputLabels[option] || formatLabel(option)
    }

    const getGoogleADOptionInputLabel = (option) => {
        return googleADOptionInputLabels[option] || formatLabel(option)
    }

    const getNewsSettingOptionInputLabel = (option) => {
        return newsSettingOptionInputLabels[option] || formatLabel(option)
    }

    return {
        themeOptionInputs,
        themeGroups,
        themeGroupLabels,
        themeOptionInputLabels,
        googleSEOOptionInputs,
        googleSEOOptionInputLabels,
        googleADOptionInputs,
        googleADOptionInputLabels,
        newsSettingOptionInputs,
        newsSettingOptionInputLabels,
        getThemeGroupLabel,
        getThemeOptionInputLabel,
        getGoogleSEOOptionInputLabel,
        getGoogleADOptionInputLabel,
        getNewsSettingOptionInputLabel,
        normalizeGroupOptions,
        normalizeFlatOptions,
        isEmpty,
        hasValue,
        isTruthyValue,
        formatThemeValue,
    }
}

export const useTheme = useSetting
