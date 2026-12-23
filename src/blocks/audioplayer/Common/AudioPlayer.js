import { useEffect, useMemo, useRef, useState } from 'react';

import Wave from "./players/wave/Wave";
import Default from "./players/default/Default";
import Fusion from "./players/fusion/Fusion";
import Stamp from "./players/stamp/Stamp";

import Style from "./Style";
import { resolveAudioSrc } from "../../../utils/gDriveProxy";
import { cleanStyleAttributes } from '../../../utils/cleanStyle';

const AudioPlayer = ({ attributes, id, isBackend = false }) => {
    const containerRef = useRef(null);
    const skins = { Default, Fusion, Stamp, Wave };

    // Kept the same object between renders: the skins rebuild the player when it changes, which would restart the audio
    // (for example when the bar docks or undocks on scroll).
    const resolvedAttributes = useMemo(() => ({
        ...cleanStyleAttributes(attributes),
        source: resolveAudioSrc(attributes.source),
        preload: (attributes.lazyLoad && !isBackend) ? 'none' : attributes.preload
    }), [attributes, isBackend]);
    const { isSticky, skin, width, multiple_audio, stickyAfterScroll } = resolvedAttributes;

    // A skin that is not in the free plugin (from a Pro player) shows the Default skin instead of nothing.
    const SkinComponent = skins[skin] || skins.Default || null;

    // Only these skins can be sticky. In the editor the bar is always docked. On the site, the Sticky Player type
    // (stickyAfterScroll: false) is docked from the start; Enable Sticky docks once the visitor scrolls past the player.
    const canSticky = Boolean(isSticky) && ['Default', 'Fusion', 'Stamp', 'Wave'].includes(skin);
    const afterScroll = stickyAfterScroll !== false;
    const [stuck, setStuck] = useState(false);
    const stickyActive = canSticky && (isBackend || !afterScroll || stuck);

    useEffect(() => {
        if (!canSticky || isBackend || !afterScroll) {
            return undefined;
        }
        let limit = null;
        const check = () => {
            if (limit === null) {
                const holder = containerRef.current && containerRef.current.parentElement;
                if (!holder) {
                    return;
                }
                const rect = holder.getBoundingClientRect();
                // Document position of the player's bottom edge, taken while the player is still in the page flow.
                limit = rect.bottom + window.pageYOffset;
                holder.style.minHeight = rect.height + 'px';
            }
            setStuck(window.pageYOffset > limit);
        };
        const remeasure = () => {
            limit = null;
            check();
        };
        window.addEventListener('scroll', check, { passive: true });
        window.addEventListener('resize', remeasure);
        check();
        return () => {
            window.removeEventListener('scroll', check);
            window.removeEventListener('resize', remeasure);
        };
    }, [canSticky, isBackend, afterScroll]);

    useEffect(() => {
        if (!multiple_audio) {
            const audios = document.querySelectorAll('audio');
            audios.forEach(item => {
                item.addEventListener('play', () => {
                    audios.forEach(audio => {
                        if (audio !== item) {
                            audio.pause();
                        }
                    })
                })
            })
        }
    }, [])


    const playerRef = useRef(null);

    return SkinComponent ? (
        <>
            <Style attributes={resolvedAttributes} id={id} />
            <SkinComponent attributes={resolvedAttributes} containerRef={containerRef} playerRef={playerRef} className={`h5ap_skin ${stickyActive ? `h5ap-sticky${width === '100%' ? ' h5ap-full-width' : ''}` : ''} `} />
        </>
    ) : (
        <h2>Audio Player</h2>
    );
};

export default AudioPlayer;