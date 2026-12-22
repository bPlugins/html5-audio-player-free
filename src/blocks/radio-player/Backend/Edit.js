import { Fragment, useEffect, useMemo, useRef } from 'react'
import { cleanStyleAttributes } from '../../../utils/cleanStyle';
import { useBlockProps } from '@wordpress/block-editor';
import { withSelect } from '@wordpress/data';

import Settings from "./Settings";
import RadioPlayer from '../Common/RadioPlayer';
import OnlyBackend from '../../components/OnlyBackend';
import ShortCode from './ShortCode/ShortCode';

const Edit = (props) => {
  const { attributes: savedAttributes, setAttributes, clientId, postType, postId } = props;
  // Unsafe style values are emptied for the preview and the settings (the saved content is not changed).
  const attributes = useMemo(() => cleanStyleAttributes(savedAttributes), [savedAttributes]);
  const { skin, defaultValue, uniqueId } = attributes;
  const containerRef = useRef(null);
  const isSkinMounted = useRef(false);

  useEffect(() => {
    if (!uniqueId) {
      setAttributes({ uniqueId: "h5ap" + clientId.substr(0, 8) });
    }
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

  const blockProps = useBlockProps();

  return (
    <Fragment>
      <Settings {...props} />

      {postType == "radioplayer" && (
        <ShortCode shortCode={`[h5ap_radio_player id=${postId}]`} />
      )}

      <div {...blockProps}>
        <OnlyBackend />
        <RadioPlayer {...{ attributes, containerRef, id: `block-${clientId}`, nonce: window.wpApiSettings?.nonce }} />
      </div>
    </Fragment>
  );
};


export default withSelect((select) => {
  // The Widgets and Site editors have no core/editor store.
  const editor = select("core/editor");
  return {
    isSaving: editor?.isSavingPost?.() || false,
    isSavingPost: editor?.isSavingPost,
    postType: editor?.getCurrentPostType?.(),
    postId: editor?.getCurrentPostId?.(),
  }
})(Edit);
