const { __ } = wp.i18n;
import { TabPanel, Panel, PanelBody, RangeControl, PanelRow, __experimentalUnitControl as UnitControl, TextControl, ToggleControl, SelectControl } from '@wordpress/components';
import { AlignmentToolbar, BlockControls, InspectorControls } from '@wordpress/block-editor';
import { useState } from "react";
import { withSelect } from '@wordpress/data';
import { compose } from '@wordpress/compose';

import './../../../../../bpl-tools/Components/style.scss';
import { ColorControl } from './../../../../../bpl-tools/Components/ColorControl/ColorControl';
import { InlineMediaUpload } from './../../../../../bpl-tools/Components/MediaControl/MediaControl';
import ItemsPanel from './../../../../../bpl-tools/Components/ItemsPanel/ItemsPanel';
import Notice from './../../../../../bpl-tools/Components/Notice';
import AdvertiseCard from './../../../../../bpl-tools/ProControls/AdvertiseCard';
import NewBadge from '../../components/NewBadge/NewBadge.js';
import { produce } from 'immer';
import LabelWithHelp from '../../components/LabelWithHelp/LabelWithHelp.js';
import PlaylistTranscriptPanel, { TranscriptStylePanel } from '../../components/Transcript/PlaylistTranscriptPanel.js';
import TrackTranscript from '../../components/Transcript/TrackTranscript.js';

const Settings = (props) => {
  const { attributes, setAttributes, clientId, siteUrl } = props;
  const { width, alignment, lazyLoad } = attributes;
  const { activeIndex, setActiveIndex } = useState(0);
  const pricingURL = siteUrl ? `${siteUrl}/wp-admin/admin.php?page=html5-audio-player-help-demo#/pricing` : 'https://bplugins.com/products/html5-audio-player/pricing';

  const tabController = () => {
    setTimeout(() => {
      const panelBodies = document.querySelectorAll(".components-panel__body-title button");
      panelBodies.forEach((item) => {
        item.addEventListener("click", clickEveryItem);
      });

      function clickEveryItem() {
        this.removeEventListener("click", clickEveryItem);
        panelBodies.forEach((item) => {
          if (item.getAttribute("aria-expanded") === "true" && !item.isEqualNode(this)) {
            item.click();
          }
        });
        setTimeout(() => {
          this.addEventListener("click", clickEveryItem);
        }, 500);
      }
    }, 500);
  };

  return (
    <InspectorControls style={{ marginBottom: "40px" }}>
      <TabPanel
        className="bPSS bPlTabPanel"
        activeClass="active-tab activeTab"
        onSelect={tabController}
        tabs={[
          {
            name: "content",
            title: "Content",
            className: "content btTab",
          },
          {
            name: "style",
            title: "Style",
            className: "settings btTab",
          },
        ]}
      >
        {(tab) => {
          return (
            <span>
              {tab.name == "content" && (
                <span>
                  <Panel>
                    <PanelBody className="bPlPanelBody" title={__("Tracks", 'html5-audio-player')}>
                      <SelectControl
                        label={<LabelWithHelp label={<span style={{ display: 'flex', alignItems: 'center' }}>
                            {__("Source Type", 'html5-audio-player')}
                            <NewBadge />
                          </span>} help={__("Choose 'Self-Hosted Audio (Default)' for custom audio tracks or 'Podcast RSS Feed (NEW)' to automatically import episodes from an RSS feed.", 'html5-audio-player')} />}
                        value={attributes.sourceType || 'self-hosted'}
                        options={[
                          { label: __('Self-Hosted Audio (Default)', 'html5-audio-player'), value: 'self-hosted' },
                          { label: __('Podcast RSS Feed (NEW)', 'html5-audio-player'), value: 'podcast' },
                        ]}
                        onChange={(sourceType) => {
                          if (sourceType === 'self-hosted' && (!Array.isArray(attributes.audios) || attributes.audios.length === 0)) {
                            setAttributes({ sourceType, audios: [{ title: 'Audio Title', artist: 'Artist Name', source: '' }] });
                          } else {
                            setAttributes({ sourceType });
                          }
                        }}
                      />

                      {(attributes.sourceType === 'podcast') ? (
                        <>
                          <TextControl
                            className="mt10"
                            label={
                              <span style={{ display: 'flex', alignItems: 'center' }}>
                                {__("Podcast RSS Feed URL", 'html5-audio-player')}
                                <NewBadge />
                              </span>
                            }
                            value={attributes.podcastRssUrl || ''}
                            onChange={(podcastRssUrl) => setAttributes({ podcastRssUrl })}
                            placeholder={__("Enter podcast RSS feed URL...", 'html5-audio-player')}
                          />
                          <ToggleControl
                            className="mt10"
                            label={
                              <span style={{ display: 'flex', alignItems: 'center' }}>
                                {__("Show Episode Date", 'html5-audio-player')}
                                <NewBadge />
                              </span>
                            }
                            checked={attributes.podcastDate !== false}
                            onChange={(podcastDate) => setAttributes({ podcastDate })}
                          />
                          <ToggleControl
                            className="mt10"
                            label={
                              <span style={{ display: 'flex', alignItems: 'center' }}>
                                {__("Show Episode Description", 'html5-audio-player')}
                                <NewBadge />
                              </span>
                            }
                            checked={attributes.podcastDesc !== false}
                            onChange={(podcastDesc) => setAttributes({ podcastDesc })}
                          />
                          <TextControl
                            className="mt10"
                            label={<LabelWithHelp label={<span style={{ display: 'flex', alignItems: 'center' }}>
                                {__("Episode Fetch Limit", 'html5-audio-player')}
                                <NewBadge />
                              </span>} help={__("Set to 0 to load all episodes.", 'html5-audio-player')} />}
                            type="number"
                            value={attributes.podcastLimit || 0}
                            onChange={(podcastLimit) => setAttributes({ podcastLimit: parseInt(podcastLimit) || 0 })}
                          />
                          <div className="mt15" style={{ fontSize: '12.5px', color: '#b26a00', background: '#fff8e5', padding: '12px 14px', borderRadius: '6px', borderLeft: '4px solid #f59e0b', margin: '15px 0 0', lineHeight: '1.5' }}>
                            <strong>{__('Unlock Podcast Pro Features:', 'html5-audio-player')}</strong>
                            <ul style={{ margin: '8px 0 0 16px', padding: 0, listStyleType: 'disc' }}>
                              <li>{__('Enable Episode Search bar', 'html5-audio-player')}</li>
                              <li>{__('Enable Episode Filter & Sort', 'html5-audio-player')}</li>
                              <li>{__('Pagination & Load More settings', 'html5-audio-player')}</li>
                            </ul>
                            <p style={{ margin: '10px 0 0' }}>
                              <a href={pricingURL} target="_blank" rel="noreferrer" style={{ color: '#d97706', fontWeight: 'bold', textDecoration: 'none' }}>
                                {__('Upgrade to Pro →', 'html5-audio-player')}
                              </a>
                            </p>
                          </div>
                        </>
                      ) : (
                        <ItemsPanel {...{ attributes, setAttributes, clientId, arrKey: 'audios', newItem: { source: '' }, ItemSettings, itemLabel: 'Item', activeIndex, setActiveIndex, design: 'sortable', }} />
                      )}
                    </PanelBody>
                    {attributes.sourceType !== 'podcast' && (
                      <PlaylistTranscriptPanel {...{ attributes, setAttributes }} />
                    )}


                    {attributes.sourceType === 'podcast' && (
                      <PanelBody
                        title={
                          <span style={{ display: 'inline-flex', alignItems: 'center' }}>
                            {__("Subscribe Links", "html5-audio-player")}
                            <NewBadge />
                          </span>
                        }
                        className='bPlPanelBody customSubscribePanel'
                        initialOpen={false}
                      >
                        <ToggleControl
                          className='mt10'
                          label={<LabelWithHelp label={__("Enable Subscribe Button", 'html5-audio-player')} help={__("Show subscribe button on player to let users listen on Spotify, Apple Podcasts, etc.", 'html5-audio-player')} />}
                          checked={attributes.enableSubscribe === true}
                          onChange={(enableSubscribe) => setAttributes({ enableSubscribe })}
                        />
                        {attributes.enableSubscribe && (
                          <>
                            <TextControl
                              className="mt10"
                              label={__("Button Title", 'html5-audio-player')}
                              value={attributes.subscribeTitle || 'Subscribe'}
                              onChange={(subscribeTitle) => setAttributes({ subscribeTitle })}
                            />
                            <TextControl
                              className="mt10"
                              label={__("Apple Podcasts URL", 'html5-audio-player')}
                              placeholder="https://podcasts.apple.com/..."
                              value={attributes.applePodcastsUrl || ''}
                              onChange={(applePodcastsUrl) => setAttributes({ applePodcastsUrl })}
                            />
                            <TextControl
                              className="mt10"
                              label={__("Spotify URL", 'html5-audio-player')}
                              placeholder="https://open.spotify.com/show/..."
                              value={attributes.spotifyUrl || ''}
                              onChange={(spotifyUrl) => setAttributes({ spotifyUrl })}
                            />
                            <TextControl
                              className="mt10"
                              label={__("Amazon Music URL", 'html5-audio-player')}
                              placeholder="https://music.amazon.com/..."
                              value={attributes.amazonMusicUrl || ''}
                              onChange={(amazonMusicUrl) => setAttributes({ amazonMusicUrl })}
                            />
                            <TextControl
                              className="mt10"
                              label={__("YouTube Podcasts URL", 'html5-audio-player')}
                              placeholder="https://youtube.com/..."
                              value={attributes.youtubePodcastsUrl || ''}
                              onChange={(youtubePodcastsUrl) => setAttributes({ youtubePodcastsUrl })}
                            />
                            <TextControl
                              className="mt10"
                              label={__("RSS Feed URL", 'html5-audio-player')}
                              placeholder="https://example.com/feed.xml"
                              value={attributes.rssFeedUrl || ''}
                              onChange={(rssFeedUrl) => setAttributes({ rssFeedUrl })}
                            />
                          </>
                        )}
                      </PanelBody>
                    )}

                    <PanelBody title={__("Options", "html5-audio-player")} className='bPlPanelBody' initialOpen={false}>
                      <SelectControl
                        className='mt10'
                        label={<LabelWithHelp label={__("Lazy Load", 'html5-audio-player')} help={__("Only load the player and audio resources when it enters the viewport.", "html5-audio-player")} />}
                        value={lazyLoad}
                        options={[
                          { label: __('Inherit (Global Settings)', 'html5-audio-player'), value: 'default' },
                          { label: __('Enable', 'html5-audio-player'), value: 'on' },
                          { label: __('Disable', 'html5-audio-player'), value: 'off' },
                        ]}
                        onChange={(value) => setAttributes({ lazyLoad: value })}
                      />
                      <Notice status='premium' isIcon={true} className="mt15">
                        {__("Playback Speed, Skip Forward/Rewind buttons, Hide Download Icon, Shuffle Playlist and more features are available in the Pro version.", "html5-audio-player")}
                      </Notice>
                    </PanelBody>
                  </Panel>
                </span>
              )}
              {tab.name == "style" && (
                <span>
                  <Panel>
                    <PanelBody className="bPlPanelBody">
                      <PanelRow>
                        <UnitControl
                          label={__("Width", 'html5-audio-player')}
                          labelPosition="side"
                          units={[
                            { value: "px", label: "px", default: 500 },
                            { value: "%", label: "%", default: 100 },
                          ]}
                          onChange={(width) => setAttributes({ width })}
                          value={typeof width === "object" ? `${width.number}${width.unit}` : width}
                          isResetValueOnUnitChange={true}
                        />
                      </PanelRow>
                      <ColorControl
                        label={__("Primary Color", 'html5-audio-player')}
                        onChange={(color) => setAttributes({ primaryColor: color })}
                        value={attributes.primaryColor}
                        defaultColor="rgb(245, 158, 11, var(--tw-bg-opacity, 1))"
                      />
                      <ColorControl
                        label={__("Background Color", 'html5-audio-player')}
                        onChange={(color) => setAttributes({ bgColor: color })}
                        value={attributes.bgColor}
                        defaultColor="rgb(245, 158, 11, var(--tw-bg-opacity, 1))"
                      />
                      <ColorControl
                        label={__("Text Color", 'html5-audio-player')}
                        onChange={(color) => setAttributes({ textColor: color })}
                        value={attributes.textColor}
                        defaultColor="rgb(245, 158, 11, var(--tw-bg-opacity, 1))"
                      />
                    </PanelBody>
                    <TranscriptStylePanel {...{ attributes, setAttributes }} />
                  </Panel>
                </span>
              )}
            </span>
          );
        }}
      </TabPanel>
      <BlockControls>
        <AlignmentToolbar value={alignment} onChange={val => setAttributes({ alignment: val })} describedBy={__('Alignment', 'html5-audio-player')} alignmentControls={[
          { title: __('Left', 'html5-audio-player'), align: 'left', icon: 'align-left' },
          { title: __('Center', 'html5-audio-player'), align: 'center', icon: 'align-center' },
          { title: __('Right', 'html5-audio-player'), align: 'right', icon: 'align-right' }
        ]} />
      </BlockControls>
      <AdvertiseCard planLink={pricingURL || 'https://bplugins.com/products/html5-audio-player/pricing'} />
    </InspectorControls>
  );
};

export default compose(
  withSelect((select) => {
    return {
      siteUrl: select('core').getSite()?.url,
    };
  })
)(Settings);


export const ItemSettings = ({ attributes, arrKey, index, setAttributes }) => {
  const currentItem = attributes[arrKey]?.[index] || {};
  const { source = '', poster = '', title = '', artist = '' } = currentItem;

  const handleList = (property, value, index) => {
    const list = Array.isArray(attributes[arrKey]) ? attributes[arrKey] : [];
    const newAudios = produce(list, (draft) => {
      if (draft[index]) {
        draft[index][property] = value;
      }
    });
    setAttributes({ audios: newAudios });
  };

  return <>
    <InlineMediaUpload
      onChange={(audio) => handleList("source", audio, index)}
      value={source}
      types={["audio"]}
      placeholder={__("Audio Source", 'html5-audio-player')}
      label={__("Audio Source", 'html5-audio-player')}
      className="mb-0"
    />

    <InlineMediaUpload
      className="mt5"
      onChange={(poster) => handleList("poster", poster, index)}
      value={poster}
      types={["image"]}
      placeholder={__("Thumbnail", 'html5-audio-player')}
      label={__("Thumbnail", 'html5-audio-player')}
    />

    <PanelRow>
      <TextControl label={__("Title", 'html5-audio-player')} placeholder={__("Title", 'html5-audio-player')} value={title} onChange={(title) => handleList("title", title, index)} />
    </PanelRow>
    <PanelRow>
      <TextControl label={__("Artist", 'html5-audio-player')} placeholder={__("Artist", 'html5-audio-player')} value={artist} onChange={(artist) => handleList("artist", artist, index)} />
    </PanelRow>
    <TrackTranscript transcript={attributes[arrKey]?.[index]?.transcript} source={attributes[arrKey]?.[index]?.source} onChange={(cues) => handleList('transcript', cues, index)} />
  </>
}
