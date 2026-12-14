import { gutenbergTabIcon, shortcodeTabIcon, elementorTabIcon } from "./icons";

const slug = 'html5-audio-player';

// Images ship with the plugin, so the dashboard loads nothing from other servers.
const localImage = (file) => `${window.h5apDashboard?.dir || ''}assets/images/dashboard/${file}`;

export const dashboardInfo = (info) => {
    const { version, deleteDataOnUninstall, uninstallNonce, adminUrl = '', isElementorActive } = info;

    return {
        name: `HTML5 Audio Player`,
        displayName: `HTML5 Audio Player - Podcast & MP3 Player`,
        description:
            "HTML5 Audio Player is a powerful, highly customizable audio player plugin that allows you to embed single audio tracks, playlists, podcasts, and radio streams into any page or post.",
        slug,
        version,
        deleteDataOnUninstall,
        uninstallNonce,
        adminUrl,
        isElementorActive,
        displayOurPlugins: false,
        media: {
            logo: localImage('icon-128x128.png'),
            banner: localImage('banner-772x250.png'),
            thumbnail: localImage('thumbnail.png'),
            video: 'https://www.youtube.com/watch?v=jR1IS1OLmIA',
            isYoutube: true
        },
        pages: {
            org: `https://wordpress.org/plugins/${slug}/`,
            landing: `https://bplugins.com/products/${slug}/`,
            docs: `https://bplugins.com/docs/${slug}/`,
            pricing: `https://bplugins.com/products/${slug}/pricing`,
            tutorial: 'https://www.youtube.com/watch?v=jR1IS1OLmIA',
			featureRequest: `https://bplugins.com/products/${slug}/roadmap-and-ideas/`
        },
        freemius: {
            product_id: 14260,
            plan_id: 23850,
            public_key: 'pk_ea4da01be073820a5edf59346b675'
        },
        startButton: {
            label: 'Start Now',
            url: `${adminUrl}post-new.php?post_type=audioplayer`
        }
    }
}

export const demoInfo = {
    allInOneLabel: 'See All Demos',
    allInOneLink: 'https://audioplayerwp.com/all-demos-in-one-place/',
    demos: [
        {
            "title": "Default Player",
            "description": "Clean player with basic controls.",
            "url": "https://audioplayerwp.com/demo/deme-1-default/",
            "icon": <svg
                xmlns="http://www.w3.org/2000/svg"
                width={18}
                height={18}
                viewBox="0 0 512 512"
            >
                <path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM188.3 147.1c-7.6 4.2-12.3 12.3-12.3 20.9V344c0 8.7 4.7 16.7 12.3 20.9s16.8 4.1 24.3-.5l144-88c7.1-4.4 11.5-12.1 11.5-20.5s-4.4-16.1-11.5-20.5l-144-88c-7.4-4.5-16.7-4.7-24.3-.5z" />
            </svg>,
        },
        {
            "title": "Muted & Autoplay",
            "description": "Starts muted and plays automatically.",
            "url": "https://audioplayerwp.com/demo/demo-2-muted-and-autoplay/",
            "icon": (
                <svg xmlns="http://www.w3.org/2000/svg" width={18} height={18} viewBox="0 0 576 512">
                    <path d="M301.1 34.8C312.6 40 320 51.4 320 64V448c0 12.6-7.4 24-18.9 29.2s-25 3.1-34.4-5.3L131.8 352H64c-35.3 0-64-28.7-64-64V224c0-35.3 28.7-64 64-64h67.8L266.7 40.1c9.4-8.4 22.9-10.4 34.4-5.3zM425 167l55 55 55-55c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-55 55 55 55c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-55-55-55 55c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l55-55-55-55c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0z" />
                </svg>
            ),
        },
        {
            "title": "Custom Size",
            "description": "Resize player to fit your layout.",
            "url": "https://audioplayerwp.com/demo/demo-3-custom-size/",
            "icon": (
                <svg xmlns="http://www.w3.org/2000/svg" width={18} height={18} viewBox="0 0 512 512">
                    <path d="M406.6 374.6l96-96c12.5-12.5 12.5-32.8 0-45.3l-96-96c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L402.7 224l-293.5 0 41.4-41.4c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-96 96c-12.5 12.5-12.5 32.8 0 45.3l96 96c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 288l293.5 0-41.4 41.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0z" />
                </svg>
            ),
        },
        {
            "title": "All Controls",
            "description": "Shows every available control option.",
            "url": "https://audioplayerwp.com/demo/demo-4-enable-all-controls/",
            "icon": (
                <svg width={15} height={15} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M0 416c0 17.7 14.3 32 32 32l54.7 0c12.3 28.3 40.5 48 73.3 48s61-19.7 73.3-48L480 448c17.7 0 32-14.3 32-32s-14.3-32-32-32l-246.7 0c-12.3-28.3-40.5-48-73.3-48s-61 19.7-73.3 48L32 384c-17.7 0-32 14.3-32 32zm128 0a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zM320 256a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm32-80c-32.8 0-61 19.7-73.3 48L32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l246.7 0c12.3 28.3 40.5 48 73.3 48s61-19.7 73.3-48l54.7 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-54.7 0c-12.3-28.3-40.5-48-73.3-48zM192 128a32 32 0 1 1 0-64 32 32 0 1 1 0 64zm73.3-64C253 35.7 224.8 16 192 16s-61 19.7-73.3 48L32 64C14.3 64 0 78.3 0 96s14.3 32 32 32l86.7 0c12.3 28.3 40.5 48 73.3 48s61-19.7 73.3-48L480 128c17.7 0 32-14.3 32-32s-14.3-32-32-32L265.3 64z"></path></svg>
            ),
        },
        {
            "title": "Seek & Preload",
            "description": "Skip 2s and set preload behavior.",
            "url": "https://audioplayerwp.com/demo/demo-5-seek-time-2s-and-preload-none/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M52.5 440.6c-9.5 7.9-22.8 9.7-34.1 4.4S0 428.4 0 416V96C0 83.6 7.2 72.3 18.4 67s24.5-3.6 34.1 4.4L224 214.3V256v41.7L52.5 440.6zM256 352V256 128 96c0-12.4 7.2-23.7 18.4-29s24.5-3.6 34.1 4.4l192 160c7.3 6.1 11.5 15.1 11.5 24.6s-4.2 18.5-11.5 24.6l-192 160c-9.5 7.9-22.8 9.7-34.1 4.4s-18.4-16.6-18.4-29V352z"></path></svg>
            ),
        },
        {
            "title": "Repeat Mode",
            "description": "Loop tracks endlessly when enabled.",
            "url": "https://audioplayerwp.com/demo/demo-6-enable-repeat/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="repeat"><path d="M11 5.466V4H5a4 4 0 0 0-3.584 5.777.5.5 0 1 1-.896.446A5 5 0 0 1 5 3h6V1.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384l-2.36 1.966a.25.25 0 0 1-.41-.192m3.81.086a.5.5 0 0 1 .67.225A5 5 0 0 1 11 13H5v1.466a.25.25 0 0 1-.41.192l-2.36-1.966a.25.25 0 0 1 0-.384l2.36-1.966a.25.25 0 0 1 .41.192V12h6a4 4 0 0 0 3.585-5.777.5.5 0 0 1 .225-.67Z"></path></svg>
            ),
        },
        {
            "title": "Fusion Skin",
            "description": "Sleek modern Fusion skin design.",
            "url": "https://audioplayerwp.com/demo/demo-7-fusion-skin/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M512 256c0 .9 0 1.8 0 2.7c-.4 36.5-33.6 61.3-70.1 61.3H344c-26.5 0-48 21.5-48 48c0 3.4 .4 6.7 1 9.9c2.1 10.2 6.5 20 10.8 29.9c6.1 13.8 12.1 27.5 12.1 42c0 31.8-21.6 60.7-53.4 62c-3.5 .1-7 .2-10.6 .2C114.6 512 0 397.4 0 256S114.6 0 256 0S512 114.6 512 256zM128 288a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm0-96a32 32 0 1 0 0-64 32 32 0 1 0 0 64zM288 96a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm96 96a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></svg>
            ),
        },
        {
            "title": "Poster & Radius",
            "description": "Poster image with rounded corners in Fusion skin.",
            "url": "https://audioplayerwp.com/demo/demo-8-poster-and-border-radius-in-fusion-skin/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M512 256c0 .9 0 1.8 0 2.7c-.4 36.5-33.6 61.3-70.1 61.3H344c-26.5 0-48 21.5-48 48c0 3.4 .4 6.7 1 9.9c2.1 10.2 6.5 20 10.8 29.9c6.1 13.8 12.1 27.5 12.1 42c0 31.8-21.6 60.7-53.4 62c-3.5 .1-7 .2-10.6 .2C114.6 512 0 397.4 0 256S114.6 0 256 0S512 114.6 512 256zM128 288a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm0-96a32 32 0 1 0 0-64 32 32 0 1 0 0 64zM288 96a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm96 96a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></svg>
            ),
        },
        {
            "title": "Stamp Skin",
            "description": "Creative stamp-style player skin.",
            "url": "https://audioplayerwp.com/demo/demo-9-stamp-skin/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="cassette-fill"><path d="M1.5 2A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h.191l1.862-3.724A.5.5 0 0 1 4 10h8a.5.5 0 0 1 .447.276L14.31 14h.191a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2zM4 7a1 1 0 1 1 0-2 1 1 0 0 1 0 2m8 0a1 1 0 1 1 0-2 1 1 0 0 1 0 2M6 6a1 1 0 0 1 1-1h2a1 1 0 0 1 0 2H7a1 1 0 0 1-1-1"></path><path d="m13.191 14-1.5-3H4.309l-1.5 3z"></path></svg>
            ),
        },
        {
            "title": "Playlist Autoplay",
            "description": "Autoplay-enabled playlist player.",
            "url": "https://audioplayerwp.com/demo/demo-10-playlist-player-autoplay/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M499.1 6.3c8.1 6 12.9 15.6 12.9 25.7v72V368c0 44.2-43 80-96 80s-96-35.8-96-80s43-80 96-80c11.2 0 22 1.6 32 4.6V147L192 223.8V432c0 44.2-43 80-96 80s-96-35.8-96-80s43-80 96-80c11.2 0 22 1.6 32 4.6V200 128c0-14.1 9.3-26.6 22.8-30.7l320-96c9.7-2.9 20.2-1.1 28.3 5z"></path></svg>
            ),
        },
        {
            "title": "Playlist Extended",
            "description": "Large playlist with extra controls.",
            "url": "https://audioplayerwp.com/demo/demo-11-playlist-player-extensive-skin-and-custom-size/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="layout-text-sidebar"><path d="M3.5 3a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zM3 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1z"></path><path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm12-1v14h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zm-1 0H2a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h9z"></path></svg>
            ),
        },
        {
            "title": "Light Theme",
            "description": "Minimal and clean light playlist.",
            "url": "https://audioplayerwp.com/demo/demo-12-playlist-player-light-theme/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="brightness-high"><path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6m0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8M8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0m0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13m8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5M3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8m10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0m-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0m9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707M4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708"></path></svg>
            ),
        },
        {
            "title": "Sticky Player",
            "description": "Player stays fixed while scrolling.",
            "url": "https://audioplayerwp.com/demo/demo-13-sticky-player/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path d="M32 32C32 14.3 46.3 0 64 0H320c17.7 0 32 14.3 32 32s-14.3 32-32 32H290.5l11.4 148.2c36.7 19.9 65.7 53.2 79.5 94.7l1 3c3.3 9.8 1.6 20.5-4.4 28.8s-15.7 13.3-26 13.3H32c-10.3 0-19.9-4.9-26-13.3s-7.7-19.1-4.4-28.8l1-3c13.8-41.5 42.8-74.8 79.5-94.7L93.5 64H64C46.3 64 32 49.7 32 32zM160 384h64v96c0 17.7-14.3 32-32 32s-32-14.3-32-32V384z"></path></svg>
            ),
        },
        {
            "title": "Single Button",
            "description": "Simple one-button audio player.",
            "url": "https://audioplayerwp.com/demo/demo-14-single-play-button/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM188.3 147.1c-7.6 4.2-12.3 12.3-12.3 20.9V344c0 8.7 4.7 16.7 12.3 20.9s16.8 4.1 24.3-.5l144-88c7.1-4.4 11.5-12.1 11.5-20.5s-4.4-16.1-11.5-20.5l-144-88c-7.4-4.5-16.7-4.7-24.3-.5z"></path></svg>
            ),
        },
        {
            "url": "https://audioplayerwp.com/demo/audio-player-section-design-1/",
            "title": "Audio Player Section 1",
            "description": "Section-style player layout",
            "icon": (<svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="card-heading"><path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2z"></path><path d="M3 8.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5m0-5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"></path></svg>),
        },
        {
            "url": "https://audioplayerwp.com/demo/card-player-design-2/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="card-heading"><path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2z"></path><path d="M3 8.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5m0-5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"></path></svg>
            ),
            "description": "Audio player with card wrapper",
            "title": "Card Player Design 2",
        },
        {
            "url": "https://audioplayerwp.com/demo/simple-player-design-1/",
            "title": "Simple Player Design 1",
            "description": "Minimalist simple player",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M256 80C149.9 80 62.4 159.4 49.6 262c9.4-3.8 19.6-6 30.4-6c26.5 0 48 21.5 48 48V432c0 26.5-21.5 48-48 48c-44.2 0-80-35.8-80-80V384 336 288C0 146.6 114.6 32 256 32s256 114.6 256 256v48 48 16c0 44.2-35.8 80-80 80c-26.5 0-48-21.5-48-48V304c0-26.5 21.5-48 48-48c10.8 0 21 2.1 30.4 6C449.6 159.4 362.1 80 256 80z"></path></svg>
            ),
        },
        {
            "url": "https://audioplayerwp.com/demo/simple-player-design-2/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M256 80C149.9 80 62.4 159.4 49.6 262c9.4-3.8 19.6-6 30.4-6c26.5 0 48 21.5 48 48V432c0 26.5-21.5 48-48 48c-44.2 0-80-35.8-80-80V384 336 288C0 146.6 114.6 32 256 32s256 114.6 256 256v48 48 16c0 44.2-35.8 80-80 80c-26.5 0-48-21.5-48-48V304c0-26.5 21.5-48 48-48c10.8 0 21 2.1 30.4 6C449.6 159.4 362.1 80 256 80z"></path></svg>
            ),
            "description": "Clean basic player layout",
            "title": "Simple Player Design 2",
        },
        {
            "url": "https://audioplayerwp.com/demo/styled-player-1/",
            "title": "Styled Player 1",
            "description": "Styled player with decoration",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="music-player-fill"><path d="M8 12a1 1 0 1 0 0-2 1 1 0 0 0 0 2"></path><path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm1 2h6a1 1 0 0 1 1 1v2.5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1m3 12a3 3 0 1 1 0-6 3 3 0 0 1 0 6"></path></svg>
            ),
        },
        {
            "url": "https://audioplayerwp.com/demo/styled-player-2/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="music-player-fill"><path d="M8 12a1 1 0 1 0 0-2 1 1 0 0 0 0 2"></path><path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm1 2h6a1 1 0 0 1 1 1v2.5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1m3 12a3 3 0 1 1 0-6 3 3 0 0 1 0 6"></path></svg>
            ),
            "title": "Styled Player 2",
            "description": "Decorated styled variant",
        },
        {
            "url": "https://audioplayerwp.com/demo/styled-player-3/",
            "icon": (
                <svg width={18} height={18} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" id="music-player-fill"><path d="M8 12a1 1 0 1 0 0-2 1 1 0 0 0 0 2"></path><path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm1 2h6a1 1 0 0 1 1 1v2.5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1m3 12a3 3 0 1 1 0-6 3 3 0 0 1 0 6"></path></svg>
            ),
            "title": "Styled Player 3",
            "description": "Third styled design with flair",
        }
    ]
}

export const welcomeInfo = (adminUrl, isElementorActive) => ({
    keywords: ['Audio Player', 'Transcript', 'Gutenberg Block', 'Shortcode', 'Playlist', 'Podcast', 'Radio Player'],
    keywordsLabel: 'Features',
    gettingStarted: {
        tabs: [
            {
                key: 'gutenberg',
                label: 'Gutenberg',
                icon: gutenbergTabIcon,
                video: 'https://youtu.be/jR1IS1OLmIA?si=wD9YUqYZT-yaxzus',
                steps: [
                    {
                        num: 1,
                        title: 'Add the Audio Player Block',
                        body: 'Open the block editor on any page or post. Click the <strong>+</strong> icon in the top-left corner or type <strong>/Audio Player</strong> to search for and insert the <strong>HTML5 Audio Player</strong> block.',
                        link: { url: `${adminUrl}post-new.php?post_type=page`, label: 'Open Editor' }
                    },
                    {
                        num: 2,
                        title: 'Select Audio Source',
                        body: 'Choose your audio source inside the block settings. You can upload an audio file, select one from your Media Library, or use an external URL (like Google Drive or SoundCloud).'
                    },
                    {
                        num: 3,
                        title: 'Configure Styles & Publish',
                        body: 'Customize player skins (Default, Fusion, Wave, etc.), colors, autoplay, repeat, and controls in the sidebar settings. Save and publish your post/page.'
                    }
                ]
            },
            {
                key: 'shortcode',
                label: 'Shortcode',
                icon: shortcodeTabIcon,
                steps: [
                    {
                        num: 1,
                        title: 'Create a New Player',
                        body: 'Navigate to <strong>HTML5 Audio Player -> Add Audio Player</strong>. Give your player a title and configure your audio tracks and options.',
                        link: { url: `${adminUrl}post-new.php?post_type=audioplayer`, label: 'Add New Player' }
                    },
                    {
                        num: 2,
                        title: 'Configure Settings',
                        body: 'Choose the player type and skin, colours, controls, autoplay, repeat and preload. Click <strong>Publish</strong> to save the player.'
                    },
                    {
                        num: 3,
                        title: 'Copy & Paste Shortcode',
                        body: 'Copy the generated shortcode (e.g. <code>[h5ap_player id="123"]</code>) from the player editing screen or the player list, and paste it into any page, post, or widget.'
                    }
                ]
            },
            isElementorActive ? {
                key: 'elementor',
                label: 'Elementor',
                icon: elementorTabIcon,
                steps: [
                    {
                        num: 1,
                        title: 'Create a Page & Launch Elementor',
                        body: 'Click the button below to create a new page, then click the blue <strong>Edit with Elementor</strong> button at the top of the editor to launch the Elementor page builder.',
                        link: { url: `${adminUrl}post-new.php?post_type=page`, label: 'Create New Page' }
                    },
                    {
                        num: 2,
                        title: 'Drag & Drop Audio Player Widget',
                        body: 'Once inside the Elementor editor, search for the <strong>HTML5 Audio Player</strong> widget in the sidebar widget list, and drag and drop it into your page layout.'
                    },
                    {
                        num: 3,
                        title: 'Configure Settings & Save',
                        body: 'In the widget settings, select your audio source (Media Library or URL), choose your preferred player layout skin, set width and colours, and click <strong>Update</strong> to save.'
                    }
                ]
            } : {
                key: 'elementor',
                label: 'Elementor',
                icon: elementorTabIcon,
                steps: [
                    {
                        num: 1,
                        title: 'Elementor is Not Active',
                        body: `<div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 16px; margin: 10px 0; border-radius: 4px; color: #856404; font-size: 14px; line-height: 1.5;">
                            <strong>Notice:</strong> Elementor Page Builder plugin is either not installed or not active. Please install and activate Elementor to use the HTML5 Audio Player Elementor widgets.
                            <br/>
                            <a href="${adminUrl}plugin-install.php?tab=search&s=elementor" style="color: #0073aa; text-decoration: underline; font-weight: bold; display: inline-block; margin-top: 8px;">Install & Activate Elementor →</a>
                        </div>`
                    }
                ]
            }
        ]
    },
    changelogs: [
        {
            version: '2.11.2 - 14 December, 2026',
            type: 'enhancement',
            list: [
                '<strong>Security:</strong> The settings framework (Codestar) searches select options only for its built-in option types, and the search text is matched as plain text.',
                '<strong>Security:</strong> Player and settings text in the admin is escaped, and the Duplicate link is escaped.',
                '<strong>Security:</strong> Saved player fields (audio URL, poster, title, author) are sanitized when saved.',
                '<strong>Security:</strong> Podcast previews, Google Drive checks and SoundCloud lookups for unsigned URLs are no longer stored in the database. The SoundCloud stream only redirects to SoundCloud hosts.',
                '<strong>Security:</strong> Analytics counts new tracks only for audio shown by a player on the site. The listen route is closed while Analytics is off.',
                '<strong>Improvement:</strong> Radio now-playing titles are read with the WordPress HTTP API first.',
                '<strong>Improvement:</strong> The admin menu style loads only on the plugin\'s own screens.',
                '<strong>Improvement:</strong> The copy buttons and docs use the prefixed [h5ap_player] shortcode. The old [player] and [audio_player] keep working, unless another plugin already uses those names.',
                '<strong>Fix:</strong> The upgrade and whitelist links in the block editor work for Editors too (no "undefined" link).',
                '<strong>Fix:</strong> The Feature Comparison and readme show the free playlist colours and download link correctly.',
                '<strong>Removed:</strong> Unused code from the free build: the single play button script, the "apply to all audios" script, the ?bps= search page, the Video Player helpers and an admin test cookie.',
            ]
        },
        {
            version: '2.11.1 - 12 December, 2026',
            type: 'enhancement',
            list: [
                '<strong>Security:</strong> Block colours, sizes and alignment cannot add other CSS to the page.',
                '<strong>Security:</strong> The radio "now playing" lookup checks a signature of the stream address instead of a nonce, so players on cached pages keep showing the song title.',
                '<strong>Security:</strong> Image and link addresses on the player settings screen are escaped.',
                '<strong>Privacy:</strong> Player icons, fonts and images come from the plugin, and demos, videos and checkout open in a new tab. Other connections are listed under External Services.',
                '<strong>Privacy:</strong> The Pricing and Feature Compare pages show the plans saved in the plugin, so the dashboard makes no request to another server for them.',
                '<strong>Fix:</strong> Sites that already used Analytics keep counting, keep their history and their retention setting after updating.',
                '<strong>Fix:</strong> A player with a transcript no longer leaves an open container in the page.',
                '<strong>Fix:</strong> Saving an old player or the settings keeps the values saved by earlier versions. Players of the old Playlist type are no longer set back to draft.',
                '<strong>Fix:</strong> The "HTML5 Audio Player - Insert" block of older versions works in the editor again. A player skin that is not in the free plugin shows the Default skin.',
                '<strong>Fix:</strong> With Delete Data on uninstall, only the categories and tags of the audio players are removed.',
                '<strong>Fix:</strong> Google Drive audio is checked once with the WordPress HTTP API and then played from Google, instead of being streamed through your server with cURL.',
                '<strong>Fix:</strong> Analytics keeps listen records for the number of days set in Settings &gt; Analytics (30 to 730, 90 by default) as in 2.9.0, and shows Today and the last 7, 30 and 90 days.',
                '<strong>Fix:</strong> The broken-audio alert lists the files that failed to play, with "Mark as fixed" for each file.',
                '<strong>Fix:</strong> Uninstall removes the player categories and tags correctly, and keeps all data while the Pro version is installed.',
                '<strong>Fix:</strong> Analytics stays off until it is turned on in the settings. The Elementor control is registered once, each Elementor player has its own audio id, and Duplicate shows no PHP notice.',
                '<strong>Improvement:</strong> More texts can be translated.',
                '<strong>Improvement:</strong> Updated bpl-tools, the shared admin library, to 2.3.0.',
                '<strong>Improvement:</strong> New [h5ap_audio_player] shortcode (same as [audio_player], which still works). The classic editor button and the player icons use prefixed names.',
                '<strong>Improvement:</strong> Posts that still contain the Pro shortcodes [single_button] or [h5ap_search_form] show nothing instead of the shortcode text when Pro is not active.',
                '<strong>Improvement:</strong> Only the admin menu style loads on other admin screens. The Analytics "New" badge shows only in the settings of this plugin, and the player icons are added only on its own screens.',
                '<strong>Improvement:</strong> Feature Compare, the readme and the settings screen list what the free version includes, and say "Pro adds" instead of "Unlock".',
                '<strong>Improvement:</strong> [h5ap_inline_player], a Pro shortcode, shows nothing instead of the raw text when Pro is not active.',
                '<strong>Removed:</strong> The "Our Plugins" dashboard page, which could install and activate other plugins.',
                '<strong>Removed:</strong> Pro-only styles and skin code (Card, Simple and the Simple sticky skin) that the free player never used.',
            ]
        },
        {
            version: '2.11.0 - 9 December, 2026',
            type: 'enhancement',
            list: [
                '<strong>Security:</strong> Google Drive and SoundCloud proxies play only links made by the plugin. Using a page cache? Clear it once after updating.',
                '<strong>Security:</strong> Admin actions check the user role and nonce. SoundCloud links must be on soundcloud.com.',
                '<strong>Security:</strong> Safer radio "now playing" lookup: allowed hosts only, no local addresses, cached and rate limited.',
                '<strong>Security:</strong> Analytics counting is rate limited, and [audio_player id] reads only posts the visitor can see.',
                '<strong>Privacy:</strong> Audio Analytics is off on new installs and stores only plays and listening time.',
                '<strong>Privacy:</strong> Nothing loads from other websites: icons, fonts and images come from the plugin, videos and checkout open in a new tab.',
                '<strong>Improvement:</strong> Removed Pro-only code and locked controls from the free version. Old players keep working with the free defaults.',
                '<strong>Improvement:</strong> Shorter plugin name: HTML5 Audio Player - Podcast &amp; MP3 Player.',
                '<strong>Improvement:</strong> New [h5ap_player] shortcode (same as [player], which still works).',
                '<strong>Improvement:</strong> All texts can be translated.',
                '<strong>Improvement:</strong> Readme links to the source code on GitHub and lists the third-party libraries, external services and privacy details.',
                '<strong>Improvement:</strong> Updated Plyr to 3.8.5 and bpl-tools to 2.0.2. Cleaner code and removed unused files.',
                '<strong>Improvement:</strong> Analytics chart values always visible, with a dot on every day with plays.',
                '<strong>Improvement:</strong> One green colour for player settings, plain menu links and no affiliate notice.',
                '<strong>Fix:</strong> A player cannot be published without an audio source (saved as draft).',
                '<strong>Fix:</strong> Autoplay starts muted, and Muted stays on while AutoPlay is on.',
                '<strong>Fix:</strong> A Standard player with Enable Sticky becomes sticky only after you scroll past it, keeps playing from the same point when it docks or undocks, and shows its transcript below the player until then. The Sticky Player type is sticky from the start.',
                '<strong>Fix:</strong> The Transcript box follows the player alignment and width, also in the Audio Playlist block.',
                '<strong>Fix:</strong> Plugin dashboard pages no longer hide WordPress notices.',
                '<strong>Fix:</strong> No PHP 8.5 deprecation notices and no Google Drive proxy notice with WP_DEBUG.',
            ]
        }
    ],
    changelogsLimit: 2,
    changelogsReadMoreLabel: 'View More Changelogs',
    proFeatures: [
        'AI Transcript Generator (Whisper AI, runs in your browser, no API key)',
        'AI Transcripts for Every Playlist Track',
        'Transcript Download (.vtt / .txt)',
        'Advanced Audio Analytics (Custom Date Range & Comparison)',
        'Avg. Listen Time, Completion Rate & Unique Listeners',
        'Per-Track Listen Depth & Per-Player Analytics Reports',
        'Advanced Playlist Skins (Narrow & Extensive Layouts)',
        'Podcast Episode Search & Filter',
        'Numbered Pagination & Load More Episodes',
        'Multiple Radio Stations Playlist',
        'Backup Stream URL & Recently Played History',
        '7+ Additional Premium Player Skins',
        'Track Title & Artist Typography Controls (Narrow & Extensive)',
        'More Colour & Style Options',
        'Custom Audio Playback Speed Control'
    ]
})

export const pricingInfo = {
    logo: localImage('icon-128x128.png'), // Optional
    pluginId: 14260,
    planId: 23850,
    licenses: [
        1,
        3,
        null
    ],
    button: {
        label: 'Buy Now ➜'
    },
    featured: {
        selected: 3, // choose from licenses item
    }
}

/**
 * Copy of https://api.bplugins.com/wp-json/bpl/v1/products/14260 with only what the Pricing and Feature Compare
 * pages read. It is bundled so the pages need no request to another server. Refresh it when plans or prices change.
 * The checkout always shows the real price.
 */
export const productInfo = {
    "id": "14260",
    "plans": [
        {
            "id": "23849",
            "name": "free",
            "title": "Free",
            "description": null,
            "features": [
                {
                    "title": "Standard or Sticky Player types"
                },
                {
                    "title": "Default, Fusion, Stamp, Wave skins"
                },
                {
                    "title": "Fusion sticky player skin"
                },
                {
                    "title": "ShortCode to use Audio Player anywhere"
                },
                {
                    "title": "Responsive &amp; lightweight on all devices"
                },
                {
                    "title": "Adjust width, radius &amp; poster images"
                },
                {
                    "title": "Display audio title and author name"
                },
                {
                    "title": "Autoplay, preload &amp; mute on load"
                },
                {
                    "title": "Loop audio seamlessly with repeat"
                },
                {
                    "title": "Great for podcasts &amp; audio courses"
                },
                {
                    "title": "Auto-loads MP3 or OGG by device"
                },
                {
                    "title": "Works on Chrome, Firefox, Safari, Edge"
                },
                {
                    "title": "Audio Playlist block with Podcast RSS feeds"
                },
                {
                    "title": "Primary, background &amp; text colours (Audio Playlist block, Elementor widget)"
                },
                {
                    "title": "Download link on Audio Playlist tracks"
                },
                {
                    "title": "Radio player with the now-playing song"
                },
                {
                    "title": "Transcripts: import SRT/VTT or type, search &amp; click to jump"
                },
                {
                    "title": "SoundCloud-style waveform in the Wave skin"
                },
                {
                    "title": "Audio Analytics: plays &amp; listening time (Today, 7, 30 &amp; 90 days)"
                }
            ]
        },
        {
            "id": "23850",
            "name": "pro",
            "title": "Pro",
            "description": null,
            "pricing": [
                {
                    "licenses": 1,
                    "monthly": 4.99,
                    "annual": 47.88,
                    "lifetime": 149.99
                },
                {
                    "licenses": 3,
                    "monthly": 8.99,
                    "annual": 83.88,
                    "lifetime": 259.99
                },
                {
                    "licenses": 5,
                    "monthly": 12.99,
                    "annual": 119.88,
                    "lifetime": 359.99
                },
                {
                    "licenses": null,
                    "monthly": 33.99,
                    "annual": 323.88,
                    "lifetime": 499.99
                }
            ],
            "features": [
                {
                    "title": "Standard or Sticky Player types"
                },
                {
                    "title": "Default, Fusion, Stamp, Wave skins"
                },
                {
                    "title": "Fusion sticky player skin"
                },
                {
                    "title": "ShortCode to use Audio Player anywhere"
                },
                {
                    "title": "Responsive &amp; lightweight on all devices"
                },
                {
                    "title": "Adjust width, radius &amp; poster images"
                },
                {
                    "title": "Display audio title and author name"
                },
                {
                    "title": "Autoplay, preload &amp; mute on load"
                },
                {
                    "title": "Loop audio seamlessly with repeat"
                },
                {
                    "title": "Great for podcasts &amp; audio courses"
                },
                {
                    "title": "Auto-loads MP3 or OGG by device"
                },
                {
                    "title": "Works on Chrome, Firefox, Safari, Edge"
                },
                {
                    "title": "Audio Playlist block with Podcast RSS feeds"
                },
                {
                    "title": "Radio player with the now-playing song"
                },
                {
                    "title": "Transcripts: import SRT/VTT or type, search &amp; click to jump"
                },
                {
                    "title": "SoundCloud-style waveform in the Wave skin"
                },
                {
                    "title": "Audio Analytics: plays &amp; listening time (Today, 7, 30 &amp; 90 days)"
                },
                {
                    "title": "Podcast: Episode Search, Numbered Pagination &amp; Load More"
                },
                {
                    "title": "Radio: Multi-Station Switcher &amp; Backup Stream URL"
                },
                {
                    "title": "Live Recently Played Song History"
                },
                {
                    "title": "Start &amp; End Time in the player settings (play a clip)"
                },
                {
                    "title": "Playlist Player: Narrow & Extensive Views"
                },
                {
                    "title": "Simple sticky player skin"
                },
                {
                    "title": "7+ Exclusive Premium Player Skins"
                },
                {
                    "title": "Shuffle Playlist, Hide the Playlist Download Link & Download Button on Other Players"
                },
                {
                    "title": "More colours: hover, active &amp; alternating rows, and primary/background colours for the Audio Player block and saved players"
                },
                {
                    "title": "Advanced Seek Controls & Save State (Resume playback)"
                },
                {
                    "title": "Single Button Player + 100% Ad-Free Experience"
                }
            ]
        }
    ]
};
