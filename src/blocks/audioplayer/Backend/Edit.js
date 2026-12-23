import { Fragment, useEffect, useMemo, useRef } from 'react';
import { cleanStyleAttributes } from '../../../utils/cleanStyle';
import { needsUniqueId } from '../../../utils/uniqueId';
import { useBlockProps } from '@wordpress/block-editor';

import Settings from "./settings";
import AudioPlayer from '../Common/AudioPlayer';
import OnlyBackend from '../../components/OnlyBackend';
import TranscriptPreview from './TranscriptPreview';

const Edit = (props) => {
  const { attributes: savedAttributes, setAttributes, clientId } = props;
  // Unsafe style values are emptied for the preview and the settings (the saved content is not changed).
  const attributes = useMemo(() => cleanStyleAttributes(savedAttributes), [savedAttributes]);
  const { skin, defaultValue } = attributes;
  const containerRef = useRef(null);
  const isSkinMounted = useRef(false);

  // Only a new or duplicated block is changed when it opens. A new block also gets the colours from Settings.
  useEffect(() => {
    if (!needsUniqueId(clientId, savedAttributes.uniqueId)) {
      return;
    }
    const isNew = !savedAttributes.uniqueId || savedAttributes.uniqueId === 'uniqueId';
    const update = { uniqueId: "h5ap" + clientId.substr(0, 8) };
    if (isNew && !savedAttributes.primaryColor) {
      update.primaryColor = window.h5apEditor?.color?.primary;
      if (!savedAttributes.bgColor) {
        update.bgColor = window.h5apEditor?.color?.bg;
      }
    }
    setAttributes(update);
  }, []);

  useEffect(() => {
    if (!isSkinMounted.current) {
      isSkinMounted.current = true;
      return;
    }
    if (defaultValue[skin]) {
      setAttributes(defaultValue[skin])
    }
  }, [skin])

  const hasTranscript = attributes.showTranscript && attributes.transcript?.length > 0;

  // The player wrapper is a flex row; let the transcript preview wrap onto its own line.
  const blockProps = useBlockProps({ className: 'wp-block-h5ap-tailwind', style: hasTranscript ? { flexWrap: 'wrap' } : undefined });

  return (
    <Fragment>
      <Settings {...{ attributes, setAttributes }} />
      <div {...blockProps}>
        <OnlyBackend />
        <AudioPlayer {...{ attributes, containerRef, id: `block-${clientId}`, isBackend: true }} />
        {hasTranscript && (
          // Own full-width line under the player; the box sits on the same side as the player.
          <div style={{ flex: '0 0 100%', display: 'flex', justifyContent: ['right', 'end', 'flex-end'].includes(attributes.alignment) ? 'flex-end' : attributes.alignment === 'center' ? 'center' : 'flex-start' }}>
            <TranscriptPreview attributes={attributes} />
          </div>
        )}
      </div>
    </Fragment>
  );
};

export default Edit;
