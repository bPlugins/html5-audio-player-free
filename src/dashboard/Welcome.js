import { __, sprintf } from '@wordpress/i18n';

import '../../../bpl-tools/Admin/Welcome/style.scss';
import '../../../bpl-tools/Admin/Welcome/ProAds/style.scss';
import { Overview, GettingStarted, Changelog, Info } from '../../../bpl-tools/Admin/Welcome';
import Button from '../../../bpl-tools/Components/Button/Button';
import { checkIcon } from '../../../bpl-tools/Admin/utils/icons';

// The shared Welcome page, with a plain "what Pro adds" box instead of the shared upgrade box.
const ProAds = ({ name, media, proFeatures }) => {
	const { proThumbnail } = media || {};

	return <div className='bPlDashboardWelcomeProAds bPlDashboardCard'>
		<div className='content'>
			<h3>{sprintf(
				/* translators: %s: Plugin name. */
				__('What %s Pro adds', 'html5-audio-player'),
				name
			)}</h3>

			{proFeatures?.length > 0 && <ul>
				{proFeatures.map((f, i) => <li key={i}>
					<span>{checkIcon}</span>
					{f}
				</li>)}
			</ul>}

			<Button href='#pricing'>{__('View Pricing Plan', 'html5-audio-player')}</Button>
		</div>

		{proThumbnail && <figure>
			<img src={proThumbnail} alt={sprintf(
				/* translators: %s: Plugin name. */
				__('%s Pro features', 'html5-audio-player'),
				name
			)} />
		</figure>}
	</div>;
};

const Welcome = (props) => {
	const { isPremium, gettingStarted, pages, changelogsLimit, changelogsReadMoreLabel } = props;
	const hasTabs = gettingStarted?.tabs?.length > 0;

	return <div className='bPlDashboardWelcome'>
		<div className={`heroRow ${hasTabs ? '' : 'singleCol'}`}>
			<Overview {...props} />

			{hasTabs && <GettingStarted {...gettingStarted} pages={pages} />}
		</div>

		<div className='contentRow'>
			<Changelog {...props} limit={changelogsLimit} loadMoreLabel={changelogsReadMoreLabel} />

			{!isPremium ? <ProAds {...props} /> : <Info {...props} />}
		</div>

		{!isPremium && <Info {...props} />}
	</div>;
};
export default Welcome;
