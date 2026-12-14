import { __ } from '@wordpress/i18n';
import { Fragment } from 'react'
import { TabPanel, Panel, PanelBody, ToggleControl, SelectControl, TextControl, ResponsiveWrapper } from '@wordpress/components';
import { AlignmentToolbar, BlockControls, InspectorControls } from '@wordpress/block-editor';
import PanelItem from "../../components/PanelItem/PanelItem.js";
import AdvertiseCard from '../../../../../bpl-tools/ProControls/AdvertiseCard';
import '../../../../../bpl-tools/Components/style.scss';
import BButtonGroup from '../../../../../bpl-tools/Components/BButtonGroup/BButtonGroup';
import { InlineMediaUpload } from '../../../../../bpl-tools/Components/MediaControl/MediaControl';
import Label from '../../../../../bpl-tools/Components/Label/Label';
import Notice from '../../../../../bpl-tools/Components/Notice';
import Style from './Tabs/Style.js';

import compactSkin from './../skins/CompactHorizontal.png';
import glassSkin from './../skins/GlassMorphism.png';
import softSkin from './../skins/Soft.png';
import dashboardSkin from './../skins/DashboardStyle.png';

import NewBadge from '../../components/NewBadge/NewBadge.js';
import LabelWithHelp from '../../components/LabelWithHelp/LabelWithHelp.js';

const Settings = ({ attributes, setAttributes }) => {
  const { source, sourceType, statusText, poster, skin, alignment, isSticky, title, subtitle, lazyLoad, autoplay } = attributes;

  // Built by PHP with admin_url() (Help & Demos for administrators, bplugins.com for other users).
  const pricingURL = (window.h5apEditorLinks && window.h5apEditorLinks.pricingUrl) || 'https://bplugins.com/products/html5-audio-player/pricing';
  // Settings link only for users who can open Settings (admin_url() from PHP); empty for others.
  const whitelistUrl = (window.h5apEditorLinks && window.h5apEditorLinks.whitelistUrl) || '';

  const skins = ["GlassMorphism", "CompactHorizontal", "Soft", "DashboardStyle"];

  return (
    <InspectorControls>
      <TabPanel
        className="bPSS bPlTabPanel"
        activeClass="active-tab activeTab"
        tabs={[
          {
            name: "settings",
            title: "Settings",
            className: "general btTab",
          },
          {
            name: "skins",
            title: "Skins",
            className: "skins btTab",
          },
          {
            name: "style",
            title: "Style",
            className: "style btTab",
          },
        ]}
      >
        {(tab) => {
          return (
            <span>
              {tab.name == "settings" && (
                <span>
                  <Panel>
                    <PanelBody className="bPlPanelBody">
                      <SelectControl
                        Component={SelectControl}
                        labelPosition='left'
                        label={__("Select Skin:", "html5-audio-player")}
                        options={skins.map((item) => ({ label: item, value: item.replace(" ", "-") }))}
                        value={skin}
                        onChange={(skin) => setAttributes({ skin })}
                      />

                      <Label className="label mb5 mt10">{__("Source Type", "html5-audio-player")}</Label>
                      <BButtonGroup p options={[{ label: 'Stream URL', value: 'stream' }, { label: 'Self-Hosted Audio', value: 'self-hosted' }]} label={false} value={sourceType} borderRadius='3px' paddingY='7px' onChange={(sourceType) => setAttributes({ sourceType })} />

                      {sourceType === "stream" ? (
                        <>
                          <TextControl
                            label={__("Stream URL", "html5-audio-player")}
                            value={source}
                            onChange={(source) => setAttributes({ source })}
                            placeholder={__("Enter Stream URL", "html5-audio-player")}
                            className='mt15'
                          />

                          <div
                            style={{
                              marginTop: '10px',
                              padding: '10px 12px',
                              background: '#f0f6fc',
                              borderLeft: '4px solid #2271b1',
                              borderRadius: '4px',
                              fontSize: '13px',
                              lineHeight: '1.5'
                            }}
                          >
                            {whitelistUrl ? (
                              <>
                                {__('Add stream URL to whitelist in', 'html5-audio-player')}{' '}
                                <a
                                  rel="noreferrer"
                                  href={whitelistUrl}
                                  target="_blank"
                                  style={{
                                    fontWeight: '600',
                                    textDecoration: 'none'
                                  }}
                                >
                                  {__('plugin settings', 'html5-audio-player')}
                                </a>{' '}
                                {__('to fetch metadata.', 'html5-audio-player')}
                              </>
                            ) : (
                              __('To show the song title, an administrator adds this stream URL to the whitelist in the plugin settings.', 'html5-audio-player')
                            )}
                          </div>
                        </>
                      ) : (
                        <InlineMediaUpload
                          label={__("Upload Audio File", "html5-audio-player")}
                          types={["audio"]}
                          value={source}
                          onChange={(source) => setAttributes({ source })}
                          placeholder={__("Enter Audio URL or Select File", "html5-audio-player")}
                          className='mt15'
                        />
                      )}


                      {["Fusion", "Wave", "Card-1", "Card-2", "Simple-2", "Player9", "Player10", "Player11"].includes(skin) && (
                        <Fragment>
                          <InlineMediaUpload label={__("Poster/Thumbnail", "html5-audio-player")} value={poster} type={["image"]} onChange={(poster) => setAttributes({ poster })} />
                        </Fragment>
                      )}

                      <PanelItem className='mt15' label={__("Title", "html5-audio-player")} value={title} placeholder={__("Title", "html5-audio-player")} onChange={(title) => setAttributes({ title })} />
                      {skin === "DashboardStyle" && <PanelItem className='mt15' label={__("Sub Title", "html5-audio-player")} value={subtitle} placeholder={__("Sub Title", "html5-audio-player")} onChange={(subtitle) => setAttributes({ subtitle })} />}
                      {sourceType === "stream" && <PanelItem className='mt15' label={__("Status Text", "html5-audio-player")} value={statusText} placeholder={__("Live", "html5-audio-player")}
                        onChange={(statusText) => setAttributes({ statusText })} />}


                      {!isSticky && (
                        <SelectControl
                          className='mt15'
                          label={<LabelWithHelp label={__("Lazy Load", 'html5-audio-player')} help={__("Only load the player and audio resources when it enters the viewport.", "html5-audio-player")} />}
                          value={lazyLoad}
                          options={[
                            { label: __('Inherit (Global Settings)', 'html5-audio-player'), value: 'default' },
                            { label: __('Enable', 'html5-audio-player'), value: 'on' },
                            { label: __('Disable', 'html5-audio-player'), value: 'off' },
                          ]}
                          onChange={(value) => setAttributes({ lazyLoad: value })}
                        />
                      )}

                      <ToggleControl
                        className="mt10"
                        label={<LabelWithHelp label={<span style={{ display: 'flex', alignItems: 'center' }}>
                            {__("Autoplay", "html5-audio-player")}
                            <NewBadge />
                          </span>} help={__("Autoplay behaves differently depending on the browser. Streams will start muted if autoplay is enabled.", "html5-audio-player")} />}
                        checked={autoplay}
                        onChange={() => setAttributes({ autoplay: !autoplay })}
                      />

                      <Notice status='premium' isIcon={true} className="mt15">
                        {__("Multiple Radio Stations (Playlist), Fallback Stream URL, Recently Played Track History, Track History Limit, and more features are available in the Pro version.", "html5-audio-player")}
                      </Notice>

                    </PanelBody>
                  </Panel>
                </span>
              )}
              {tab.name == "skins" && (
                <Panel>
                  <PanelBody className="bPlPanelBody h5ap-radio-player-skins" title={__("Skins", "html5-audio-player")}>
                    <ResponsiveWrapper>
                      <img onClick={() => setAttributes({ skin: 'CompactHorizontal' })} src={compactSkin} />
                    </ResponsiveWrapper>

                    <ResponsiveWrapper>
                      <img onClick={() => setAttributes({ skin: 'GlassMorphism' })} src={glassSkin} />
                    </ResponsiveWrapper>

                    <ResponsiveWrapper >
                      <img onClick={() => setAttributes({ skin: 'Soft' })} src={softSkin} />
                    </ResponsiveWrapper>

                    <ResponsiveWrapper>
                      <img onClick={() => setAttributes({ skin: 'DashboardStyle' })} src={dashboardSkin} />
                    </ResponsiveWrapper>
                  </PanelBody>
                </Panel>
              )}
              {tab.name == "style" && (
                <Style {...{ attributes, setAttributes }} />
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

export default Settings;
