import { __ } from '@wordpress/i18n';

import OverviewBase from '../../../bpl-tools/Admin/Welcome/Overview/Base';
import { arrowRightIcon } from '../../../bpl-tools/Admin/utils/icons';

// The shared free Overview (bpl-tools Admin/Welcome/Overview/Free) without the crown icon on the Pricing link.
const Overview = (props) => <OverviewBase
	{...props}
	planBadge={<span className='planBadge isFree'>{__('Free Plan', 'html5-audio-player')}</span>}
	upgradeLink={<a className='ghostBtn' href='#pricing'>
		{__('Upgrade to Pro', 'html5-audio-player')}
		{arrowRightIcon}
	</a>}
/>;
export default Overview;
