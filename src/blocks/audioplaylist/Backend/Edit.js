import { Fragment, useEffect, useMemo, useState } from 'react';
import { cleanStyleAttributes } from '../../../utils/cleanStyle';
import { needsUniqueId } from '../../../utils/uniqueId';
import { useBlockProps } from '@wordpress/block-editor';
import Settings from "./settings";
import Playlist from '../Common/Playlist';
import OnlyBackend from '../../components/OnlyBackend';
import PlaylistTranscriptPreview from '../../components/Transcript/PlaylistTranscriptPreview.js';


const Edit = (props) => {
  const { attributes: savedAttributes, setAttributes, clientId } = props;
  // Unsafe style values are emptied for the preview and the settings (the saved content is not changed).
  const attributes = useMemo(() => cleanStyleAttributes(savedAttributes), [savedAttributes]);
  const [podcastAudios, setPodcastAudios] = useState([]);
  const [isFetchingPodcast, setIsFetchingPodcast] = useState(false);

  // Only a new or duplicated block is changed when it opens, so opening a post does not mark it as changed.
  useEffect(() => {
    if (needsUniqueId(clientId, savedAttributes.uniqueId)) {
      setAttributes({ uniqueId: "h5ap" + clientId.substr(0, 9) });
    }
  }, []);

  useEffect(() => {
    if (attributes.sourceType !== 'podcast' || !attributes.podcastRssUrl) {
      setPodcastAudios([]);
      return;
    }

    setIsFetchingPodcast(true);

    const formData = new FormData();
    formData.append('action', 'h5ap_parse_podcast_feed');
    formData.append('url', attributes.podcastRssUrl);
    formData.append('limit', attributes.podcastLimit || 0);
    formData.append('nonce', window.h5apPlayer?.podcastNonce || '');

    fetch(ajaxurl, {
      method: 'POST',
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success && Array.isArray(data.data)) {
          setPodcastAudios(data.data);
        } else {
          setPodcastAudios([]);
        }
      })
      .catch((err) => {
        console.error('Error fetching podcast feed:', err);
        setPodcastAudios([]);
      })
      .finally(() => {
        setIsFetchingPodcast(false);
      });
  }, [attributes.sourceType, attributes.podcastRssUrl, attributes.podcastLimit]);

  // The player wrapper is a flex row; let the transcript preview wrap onto its own line.
  const hasTranscript = !!attributes.showTranscript && Array.isArray(attributes.audios) && attributes.audios.some((audio) => audio?.transcript?.length > 0);
  const blockProps = useBlockProps({
    className: 'wp-block-h5ap-tailwind',
    id: `block-${clientId}`,
    style: hasTranscript ? { flexWrap: 'wrap' } : undefined
  });

  const effectiveAttributes = {
    ...attributes,
    audios: attributes.sourceType === 'podcast' ? podcastAudios : attributes.audios,
    _podcastLoading: attributes.sourceType === 'podcast' && isFetchingPodcast,
  };

  return (
    <Fragment>
      <Settings {...props} attributes={attributes} />
      <div {...blockProps}>
        <OnlyBackend />
        <Playlist {...{ attributes: effectiveAttributes, id: `block-${clientId}` }} />
        <div style={{ flex: '0 0 100%', display: 'flex', justifyContent: attributes.alignment === 'right' ? 'flex-end' : attributes.alignment === 'left' ? 'flex-start' : 'center' }}>
          <PlaylistTranscriptPreview attributes={attributes} />
        </div>
      </div>
    </Fragment>
  );
};

export default Edit;
