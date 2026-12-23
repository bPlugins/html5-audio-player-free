import { __ } from '@wordpress/i18n';
import React, { useEffect, useState } from "react";

import skin from "./skin";
import "./style.scss";
import "../../../style.scss";
import PlyrPlaylist from "../../../../../utils/PlyrPlaylist";
import { safeURL } from "../../../../../utils/escape";


function Playlist1(props) {
    const { attributes, containerRef } = props;
    // Episode search, filter, sort, pagination, skip buttons, speed menu, shuffle and hiding the download link are Pro features: they are not part of the free plugin.
    const { audios = [], multiple_audio } = attributes;

    const [expandedItems, setExpandedItems] = useState({});
    const [isSubscribeOpen, setIsSubscribeOpen] = useState(false);
    const hasSubLinks = attributes.spotifyUrl || attributes.applePodcastsUrl || attributes.amazonMusicUrl || attributes.youtubePodcastsUrl || attributes.rssFeedUrl;
    const subLinkStyle = {
        display: 'flex',
        alignItems: 'center',
        gap: '8px',
        padding: '7px 10px',
        borderRadius: '6px',
        fontSize: '12px',
        fontWeight: '600',
        color: '#334155',
        textDecoration: 'none',
        background: '#f8fafc',
        transition: 'all 0.15s ease'
    };

    const itemsToDisplay = audios;

    const firstSource = safeURL(itemsToDisplay[0]?.source || '');

    useEffect(() => {
        const container = containerRef.current;
        if (!container) return;

        const audioElement = container.querySelector('audio');
        if (!audioElement) return;

        const player = new Plyr(audioElement, {
            volume: 1,
            muted: false,
            storage: { enabled: false },
            controls: skin(itemsToDisplay, {
                sourceType: attributes.sourceType,
                podcastDate: attributes.podcastDate,
                podcastDesc: attributes.podcastDesc,
                expandedItems,
                isLoading: attributes._podcastLoading === true
            }),
        });

        new PlyrPlaylist(player, itemsToDisplay, { multipleAudio: multiple_audio, container: containerRef.current });

        const expandBtns = container.querySelectorAll('[data-h5ap-expand]');
        expandBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const idx = parseInt(btn.getAttribute('data-h5ap-expand'));
                setExpandedItems(prev => ({
                    ...prev,
                    [idx]: !prev[idx]
                }));
            });
        });

        return () => {
            try {
                player?.destroy();
            } catch (e) {
                // Suppress DOM unmount warning
            }
        };
    }, [audios, attributes.sourceType, attributes.podcastDate, attributes.podcastDesc, expandedItems]);

    useEffect(() => {
        const handleOutsideSubClick = (e) => {
            if (!e.target.closest('.h5ap-subscribe-btn')) {
                setIsSubscribeOpen(false);
            }
        };
        document.addEventListener('click', handleOutsideSubClick);
        return () => {
            document.removeEventListener('click', handleOutsideSubClick);
        };
    }, []);

    return (
        <div className="h5ap-skin_playlist1 h5ap_skin h5ap-w-full h5ap-max-w-xl h5ap-rounded-2xl h5ap-shadow-xl h5ap-p-6" ref={containerRef}>
            {attributes.enableSubscribe === true && (
                <div className="h5ap-podcast-controls-row" style={{ display: 'flex', gap: '10px', marginBottom: '16px', width: '100%', alignItems: 'center', justifyContent: 'space-between', flexWrap: 'wrap' }}>

                    {attributes.enableSubscribe === true && (
                        <div className="h5ap-subscribe-wrapper" style={{ position: 'relative', flexShrink: 0, marginLeft: 'auto' }}>
                            <button
                                type="button"
                                className="h5ap-subscribe-btn"
                                onClick={() => setIsSubscribeOpen(prev => !prev)}
                                style={{
                                    display: 'inline-flex',
                                    alignItems: 'center',
                                    gap: '6px',
                                    height: '35px',
                                    padding: '0 14px',
                                    borderRadius: '18px',
                                    background: attributes.primaryColor || 'var(--plyr-color-main, #00b2ff)',
                                    color: '#ffffff',
                                    fontSize: '12.5px',
                                    fontWeight: '600',
                                    border: 'none',
                                    cursor: 'pointer',
                                    boxShadow: '0 2px 6px rgba(0,0,0,0.15)',
                                    transition: 'all 0.2s ease'
                                }}
                            >
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor">
                                    <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                                </svg>
                                <span>{attributes.subscribeTitle || __('Subscribe', 'html5-audio-player')}</span>
                            </button>

                            {isSubscribeOpen && (
                                <div
                                    className="h5ap-subscribe-modal"
                                    style={{
                                        position: 'absolute',
                                        top: 'calc(100% + 6px)',
                                        right: 0,
                                        background: '#ffffff',
                                        color: '#0f172a',
                                        borderRadius: '10px',
                                        padding: '12px',
                                        boxShadow: '0 10px 25px rgba(0,0,0,0.25)',
                                        minWidth: '180px',
                                        zIndex: 99999,
                                        display: 'flex',
                                        flexDirection: 'column',
                                        gap: '6px'
                                    }}
                                >
                                    <div style={{ fontSize: '10px', fontWeight: '700', textTransform: 'uppercase', color: '#64748b', letterSpacing: '0.5px', marginBottom: '2px' }}>
                                        Listen On
                                    </div>
                                    {attributes.spotifyUrl && (
                                        <a href={safeURL(attributes.spotifyUrl)} target="_blank" rel="noopener noreferrer" style={subLinkStyle} onClick={() => setIsSubscribeOpen(false)}>
                                            🎵 Spotify
                                        </a>
                                    )}
                                    {attributes.applePodcastsUrl && (
                                        <a href={safeURL(attributes.applePodcastsUrl)} target="_blank" rel="noopener noreferrer" style={subLinkStyle} onClick={() => setIsSubscribeOpen(false)}>
                                            🍏 Apple Podcasts
                                        </a>
                                    )}
                                    {attributes.amazonMusicUrl && (
                                        <a href={safeURL(attributes.amazonMusicUrl)} target="_blank" rel="noopener noreferrer" style={subLinkStyle} onClick={() => setIsSubscribeOpen(false)}>
                                            📦 Amazon Music
                                        </a>
                                    )}
                                    {attributes.youtubePodcastsUrl && (
                                        <a href={safeURL(attributes.youtubePodcastsUrl)} target="_blank" rel="noopener noreferrer" style={subLinkStyle} onClick={() => setIsSubscribeOpen(false)}>
                                            ▶️ YouTube
                                        </a>
                                    )}
                                    {attributes.rssFeedUrl && (
                                        <a href={safeURL(attributes.rssFeedUrl)} target="_blank" rel="noopener noreferrer" style={subLinkStyle} onClick={() => setIsSubscribeOpen(false)}>
                                            📡 RSS Feed
                                        </a>
                                    )}
                                    {!hasSubLinks && (
                                        <span style={{ fontSize: '11px', color: '#94a3b8', fontStyle: 'italic', padding: '4px' }}>
                                            No links set in settings
                                        </span>
                                    )}
                                </div>
                            )}
                        </div>
                    )}
                </div>
            )}
            <div className="h5ap-audio-element-container">
                <audio src={firstSource}></audio>
            </div>
        </div>
    );
}

export default Playlist1;