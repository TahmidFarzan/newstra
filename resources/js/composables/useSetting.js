
export const settings = Object.freeze({
    THEME_SETTING: 'Theme Setting',
    GOOGLE_SEO_SETTING: 'Google SEO Setting',
})

export const themeGroup = Object.freeze({
    HEADER_MENU: 'header-menu',
    GOOGLE_AD: 'google-ad',
    TOPBAR_FOOTER_MENU: 'topbar-footer-menu',
    SOCIAL_LINK: 'social-link',
    SITE_EXTRA_FEATURE: 'site-extra-feature',
})

export const themeGroupLabel = Object.freeze({
    [themeGroup.HEADER_MENU]: 'Header Menu',
    [themeGroup.GOOGLE_AD]: 'Google Ad',
    [themeGroup.TOPBAR_FOOTER_MENU]: 'Topbar & Footer Menu',
    [themeGroup.SOCIAL_LINK]: 'Social Links',
    [themeGroup.SITE_EXTRA_FEATURE]: 'Site Extra Feature',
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

    GOOGLE_AD_ENABLE: 'google_ad_enable',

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

    [themeOptionInputs.GOOGLE_AD_ENABLE]: 'Google ad enable',

    [themeOptionInputs.SHOW_BREAKING_NEWS]: 'Show breaking news',
    [themeOptionInputs.SHOW_TRENDS]: 'Show trends',
    [themeOptionInputs.SHOW_SURVEYS]: 'Show surveys',
    [themeOptionInputs.SHOW_QUIZZES]: 'Show quizzes',
})

export const googleSeoOptionInputs = Object.freeze({
    GOOGLE_SEARCH_CONSOLE_HEADER: 'google_search_console_header',
    GOOGLE_ANALYTIC_HEADER: 'google_analytic_header',
    GOOGLE_TAG_MANAGER_HEADER: 'google_tag_manager_header',
    GOOGLE_TAG_MANAGER_BODY: 'google_tag_manager_body',
})

export const googleSeoOptionInputLabels = Object.freeze({
    [googleSeoOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER]: 'Google Search Console Header',
    [googleSeoOptionInputs.GOOGLE_ANALYTIC_HEADER]: 'Google Analytics Header',
    [googleSeoOptionInputs.GOOGLE_TAG_MANAGER_HEADER]: 'Google Tag Manager Header',
    [googleSeoOptionInputs.GOOGLE_TAG_MANAGER_BODY]: 'Google Tag Manager Body',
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
        return themeGroupLabel[name] || formatLabel(name)
    }

    const getThemeOptionInputLabel = (option) => {
        return themeOptionInputLabels[option] || formatLabel(option)
    }

    const getGoogleSeoOptionInputLabel = (option) => {
        return googleSeoOptionInputLabels[option] || formatLabel(option)
    }

    return {
        themeOptionInputs,
        themeGroup,
        themeGroupLabel,
        themeOptionInputLabels,
        googleSeoOptionInputs,
        googleSeoOptionInputLabels,
        getThemeGroupLabel,
        getThemeOptionInputLabel,
        getGoogleSeoOptionInputLabel,
        isEmpty,
        hasValue,
        isTruthyValue,
        formatThemeValue,
    }
}
