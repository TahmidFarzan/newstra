
export const settings = Object.freeze({
    THEME_SETTING: 'Theme Setting',
})

export const optionValueTypes = Object.freeze({
    TEXT: 'text',
    STRING: 'string',
    BOOLEAN: 'boolean',
    INTEGER: 'integer',
    FLOAT: 'float',
    DECIMAL: 'decimal',
    JSON: 'json',
    ARRAY: 'array',
    URL: 'url',
    COLOR: 'color',
})

export const themeNames = Object.freeze({
    HEADER_MENU: 'header-menu',
    GOOGLE_AD: 'google-ad',
    TOPBAR_FOOTER_MENU: 'topbar-footer-menu',
    SOCIAL_LINK: 'social-link',
    SITE_EXTRA_FEATURE: 'site-extra-feature',
})

export const themeNameLabels = Object.freeze({
    [themeNames.HEADER_MENU]: 'Header Menu',
    [themeNames.GOOGLE_AD]: 'Google Ad',
    [themeNames.TOPBAR_FOOTER_MENU]: 'Topbar & Footer Menu',
    [themeNames.SOCIAL_LINK]: 'Social Links',
    [themeNames.SITE_EXTRA_FEATURE]: 'Site Extra Feature',
})

export const themeOptions = Object.freeze({
    SHOW_FOOTER_MENU: 'show-footer-menu',
    SHOW_TOPBAR_MENU: 'show-topbar-menu',

    FB_SOCIAL_LINK: 'fb-social-link',
    YOUTUBE_SOCIAL_LINK: 'youtube-social-link',
    GOOGLE_NEWS_SOCIAL_LINK: 'google-news-social-link',
    INSTAGRAM_SOCIAL_LINK: 'instagram-social-link',
    X_SOCIAL_LINK: 'x-social-link',
    LINKEDIN_SOCIAL_LINK: 'linkedin-social-link',
    TIKTOK_SOCIAL_LINK: 'tiktok-social-link',
    WHATSAPP_SOCIAL_LINK: 'whatsapp-social-link',
    TELEGRAM_SOCIAL_LINK: 'telegram-social-link',
    PINTEREST_SOCIAL_LINK: 'pinterest-social-link',
    THREADS_SOCIAL_LINK: 'threads-social-link',
    REDDIT_SOCIAL_LINK: 'reddit-social-link',
    SNAPCHAT_SOCIAL_LINK: 'snapchat-social-link',
    DISCORD_SOCIAL_LINK: 'discord-social-link',
    MESSENGER_SOCIAL_LINK: 'messenger-social-link',
    GITHUB_SOCIAL_LINK: 'github-social-link',

    SHOW_LOGO_ON_HEADER_MENU: 'show-logo-on-header-menu',
    SHOW_NAME_ON_HEADER_MENU: 'show-name-on-header-menu',

    GOOGLE_AD_ENABLE: 'google-ad-enable',

    SHOW_BREAKING_NEWS: 'show-breaking-news',
    SHOW_TRENDS: 'show-trends',
    SHOW_SURVEYS: 'show-surveys',
    SHOW_QUIZZES: 'show-quizzes',
})

export const themeOptionLabels = Object.freeze({
    [themeOptions.SHOW_FOOTER_MENU]: 'Show footer menu',
    [themeOptions.SHOW_TOPBAR_MENU]: 'Show topbar menu',

    [themeOptions.FB_SOCIAL_LINK]: 'Facebook',
    [themeOptions.YOUTUBE_SOCIAL_LINK]: 'YouTube',
    [themeOptions.GOOGLE_NEWS_SOCIAL_LINK]: 'Google News',
    [themeOptions.INSTAGRAM_SOCIAL_LINK]: 'Instagram',
    [themeOptions.X_SOCIAL_LINK]: 'X',
    [themeOptions.LINKEDIN_SOCIAL_LINK]: 'LinkedIn',
    [themeOptions.TIKTOK_SOCIAL_LINK]: 'TikTok',
    [themeOptions.WHATSAPP_SOCIAL_LINK]: 'WhatsApp',
    [themeOptions.TELEGRAM_SOCIAL_LINK]: 'Telegram',
    [themeOptions.PINTEREST_SOCIAL_LINK]: 'Pinterest',
    [themeOptions.THREADS_SOCIAL_LINK]: 'Threads',
    [themeOptions.REDDIT_SOCIAL_LINK]: 'Reddit',
    [themeOptions.SNAPCHAT_SOCIAL_LINK]: 'Snapchat',
    [themeOptions.DISCORD_SOCIAL_LINK]: 'Discord',
    [themeOptions.MESSENGER_SOCIAL_LINK]: 'Messenger',
    [themeOptions.GITHUB_SOCIAL_LINK]: 'GitHub',

    [themeOptions.SHOW_LOGO_ON_HEADER_MENU]: 'Show logo on header menu',
    [themeOptions.SHOW_NAME_ON_HEADER_MENU]: 'Show name on header menu',

    [themeOptions.GOOGLE_AD_ENABLE]: 'Google ad enable',

    [themeOptions.SHOW_BREAKING_NEWS]: 'Show breaking news',
    [themeOptions.SHOW_TRENDS]: 'Show trends',
    [themeOptions.SHOW_SURVEYS]: 'Show surveys',
    [themeOptions.SHOW_QUIZZES]: 'Show quizzes',
})

export const googleSEOOptions = Object.freeze({
    GOOGLE_SEARCH_CONSOLE_HEADER: 'google-search-console-header',
    GOOGLE_ANALYTIC_HEADER: 'google-analytic-header',
    GOOGLE_TAG_MANAGER_HEADER: 'google-tag-manager-header',
    GOOGLE_TAG_MANAGER_BODY: 'google-tag-manager-body',
})

export const googleSEOOptionLabels = Object.freeze({
    [googleSEOOptions.GOOGLE_SEARCH_CONSOLE_HEADER]: 'Google Search Console Header',
    [googleSEOOptions.GOOGLE_ANALYTIC_HEADER]: 'Google Analytics Header',
    [googleSEOOptions.GOOGLE_TAG_MANAGER_HEADER]: 'Google Tag Manager Header',
    [googleSEOOptions.GOOGLE_TAG_MANAGER_BODY]: 'Google Tag Manager Body',
})

export const formatThemeValue = (value) => {
    if (value === null || value === undefined) {
        return ''
    }

    if (typeof value !== 'object') {
        return String(value)
    }

    return JSON.stringify(value, null, 2)
}

export function useTheme() {
    const optionValueTypeOptions = Object.values(optionValueTypes)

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

    const getDefaultValueByType = (type) => {
        if (type === optionValueTypes.BOOLEAN) {
            return false
        }

        if (type === optionValueTypes.ARRAY) {
            return []
        }

        if (type === optionValueTypes.JSON) {
            return {}
        }

        if (type === optionValueTypes.COLOR) {
            return '#000000'
        }

        return null
    }

    const formatLabel = (value) => {
        return String(value || '')
            .replace(/[-_]+/g, ' ')
            .replace(/\b\w/g, (character) => character.toUpperCase())
    }

    const getThemeNameLabel = (name) => {
        return themeNameLabels[name] || formatLabel(name)
    }

    const getThemeOptionLabel = (option) => {
        return themeOptionLabels[option] || formatLabel(option)
    }

    const getGoogleSEOOptionLabel = (option) => {
        return googleSEOOptionLabels[option] || formatLabel(option)
    }

    return {
        optionValueTypes,
        optionValueTypeOptions,
        themeOptions,
        themeNames,
        themeNameLabels,
        themeOptionLabels,
        googleSEOOptions,
        googleSEOOptionLabels,
        getThemeNameLabel,
        getThemeOptionLabel,
        getGoogleSEOOptionLabel,
        isEmpty,
        hasValue,
        isTruthyValue,
        getDefaultValueByType,
        formatThemeValue,
    }
}
