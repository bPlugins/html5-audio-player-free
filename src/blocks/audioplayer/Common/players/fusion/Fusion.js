import React, { useEffect } from "react";
import { startAutoplay } from '../../../../../utils/autoplay';

import skinFusion from "./skinFusion";
import "./fusion.scss";
import CloseStickyIcon from "../../../Components/CloseStickyIcon";
import fadeOut from "../../../../../utils/fadeOut";
import PlyrExtend from "../../../../../utils/PlyrExtend";
import { resolveAudioSrc } from "../../../../../utils/gDriveProxy";
import safeSeconds from "../../../../../utils/safeSeconds";


function Fusion(props) {
    const { attributes, containerRef, className } = props;
    const { source: rawSource, title, poster, hideThumbnail, download, repeat, autoplay, muted, preload, options = {} } = attributes;
    const seekTime = safeSeconds(attributes.seekTime, 10);
    const startTime = safeSeconds(attributes.startTime, 0, 86400);
    const { volume } = options;
    const source = resolveAudioSrc(rawSource);
    const isMuted = Boolean(muted === true || muted === 'true');
    // Autoplay starts muted, so browsers allow it. The editor shows Muted as on whenever AutoPlay is on.
    const effectiveMuted = isMuted || !!autoplay;

    useEffect(() => {
        if (!containerRef.current) {
            return;
        }
        const safeVolume = isNaN(parseFloat(volume)) ? 0.5 : parseFloat(volume);
        const player = new Plyr(containerRef.current.querySelector('audio'), {
            controls: skinFusion(poster, title, source, { download, repeat: true, hideThumbnail }),
            loop: { active: repeat },
            autoplay,
            muted: effectiveMuted,
            seekTime,
            volume: safeVolume,
            storage: { enabled: false },
        })

        player.muted = effectiveMuted;

        new PlyrExtend(player, { source, title: attributes.title, startTime, muted: effectiveMuted });

        if (autoplay) {
            startAutoplay(player);
        }

        player.on('ready', () => {
            const safeVolume = isNaN(parseFloat(volume)) ? 0.5 : parseFloat(volume);
            player.volume = safeVolume;
            player.muted = effectiveMuted;
        });

        return () => {
            player.destroy()
        }
    }, [attributes])

    return <div className={`h5ap-skin_fusion ${className}`} ref={containerRef}>
        <CloseStickyIcon onClick={() => fadeOut(containerRef.current)} />
        <audio preload={preload} src={source} muted={effectiveMuted}></audio>
    </div>
}

export default Fusion;