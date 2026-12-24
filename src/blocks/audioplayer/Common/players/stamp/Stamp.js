import React, { useEffect } from "react";
import { startAutoplay } from '../../../../../utils/autoplay';

import skinStamp from "./skinStamp";
import "./stamp.scss";
import CloseStickyIcon from "../../../Components/CloseStickyIcon";
import fadeOut from "../../../../../utils/fadeOut";
import PlyrExtend from "../../../../../utils/PlyrExtend";
import bindExtraSeekButtons from "../../../../../utils/bindExtraSeekButtons";
import { resolveAudioSrc } from "../../../../../utils/gDriveProxy";
import safeSeconds from "../../../../../utils/safeSeconds";


function Stamp(props) {
    const { attributes, containerRef, className } = props;
    const { source: rawSource, title, repeat, autoplay, muted, preload } = attributes;
    const seekTime = safeSeconds(attributes.seekTime, 10);
    const startTime = safeSeconds(attributes.startTime, 0, 86400);
    const source = resolveAudioSrc(rawSource);
    const isMuted = Boolean(muted === true || muted === 'true');
    // Autoplay starts muted, so browsers allow it. The editor shows Muted as on whenever AutoPlay is on.
    const effectiveMuted = isMuted || !!autoplay;

    useEffect(() => {
        if (!containerRef.current) {
            return;
        }
        const player = new Plyr(containerRef.current.querySelector('audio'), {
            controls: skinStamp(title),
            loop: { active: repeat },
            autoplay,
            muted: effectiveMuted,
            seekTime,
            storage: { enabled: false },
        })
        bindExtraSeekButtons(player);

        player.muted = effectiveMuted;

        new PlyrExtend(player, { source, title: attributes.title, startTime, muted: effectiveMuted });

        if (autoplay) {
            startAutoplay(player);
        }



        return () => {
            player.destroy()
        }
    }, [attributes])

    return <div className={`h5ap-skin_stamp ${className}`} ref={containerRef}>
        <CloseStickyIcon onClick={() => fadeOut(containerRef.current)} />
        <audio preload={preload} src={source} muted={effectiveMuted}></audio>
    </div>
}

export default Stamp;