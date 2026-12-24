import React, { useEffect, useRef } from "react";
import { startAutoplay } from '../../../../../utils/autoplay';

import "./style.scss";
import skinWave from "./skin";
import handleWave from "./handleWave";
import CloseStickyIcon from "../../../Components/CloseStickyIcon";
import fadeOut from "../../../../../utils/fadeOut";
import PlyrExtend from "../../../../../utils/PlyrExtend";
import { resolveAudioSrc } from "../../../../../utils/gDriveProxy";
import safeSeconds from "../../../../../utils/safeSeconds";


function Wave(props) {
    const { attributes, containerRef, className } = props;
    const { source: rawSource, title, poster, artist, bgColor, primaryColor, controlColor, repeat, autoplay, muted, preload, waveType } = attributes;
    const seekTime = safeSeconds(attributes.seekTime, 10);
    const startTime = safeSeconds(attributes.startTime, 0, 86400);
    const source = resolveAudioSrc(rawSource);
    const isMuted = Boolean(muted === true || muted === 'true');
    // Autoplay starts muted, so browsers allow it. The editor shows Muted as on whenever AutoPlay is on.
    const effectiveMuted = isMuted || !!autoplay;

    const playerRef = useRef();

    useEffect(() => {
        if (!containerRef.current) {
            return;
        }
        const player = new Plyr(containerRef.current.querySelector('audio'), {
            controls: skinWave(poster, title, artist),
            loop: { active: repeat },
            autoplay,
            muted: effectiveMuted,
            seekTime,
            storage: { enabled: false },
        });

        player.muted = effectiveMuted;

        new PlyrExtend(player, { source, title: attributes.title, startTime, muted: effectiveMuted });

        if (autoplay) {
            startAutoplay(player);
        }

        playerRef.current = player;
        const activeWaveType = waveType || 'equalizer';
        const cleanupWave = handleWave(containerRef.current, playerRef.current, controlColor, bgColor, activeWaveType, source);

        return () => {
            if (cleanupWave) {
                cleanupWave();
            }
            player.destroy()
        }
    }, [attributes]);

    return <div className={`h5ap-skin_wave ${className}`} id="" ref={containerRef}>
        <CloseStickyIcon onClick={() => fadeOut(containerRef.current)} />
        <audio preload={preload} src={source} muted={effectiveMuted} crossOrigin="anonymous"></audio>
    </div>
}

export default Wave;