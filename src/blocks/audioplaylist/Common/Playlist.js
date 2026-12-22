import { useMemo, useRef } from "react";
import Playlist1 from "./playlist/playlist1/Playlist1";
import Style from "./Style";
import { cleanStyleAttributes } from '../../../utils/cleanStyle';

const Playlist = ({ attributes: savedAttributes, id }) => {
    const attributes = useMemo(() => cleanStyleAttributes(savedAttributes), [savedAttributes]);
    const { skin } = attributes;
    const skins = { Playlist1 };
    const containerRef = useRef(null);

    const SkinComponent = skins[skin] || null;

    return SkinComponent ? (
        <>
            <Style attributes={attributes} id={id} />
            <SkinComponent attributes={attributes} containerRef={containerRef} />
        </>
    ) : (
        <h2>Audio Playlist</h2>
    );

}


export default Playlist;