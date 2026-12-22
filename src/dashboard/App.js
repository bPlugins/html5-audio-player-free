import { __ } from '@wordpress/i18n';
import { HashRouter as Router, Routes, Route, Navigate } from 'react-router-dom';

import Welcome from './Welcome';
import Demos from '../../../bpl-tools/Admin/Demos';
import PricingBase from '../../../bpl-tools/Admin/Pricing/Base';
import FeatureCompareBase from '../../../bpl-tools/Admin/FeatureCompare/Base';

import Settings from './Settings';
import Layout from './Layout';
// import Welcome from './Welcome';

import { demoInfo, pricingInfo, productInfo, welcomeInfo } from './utils/data';

const App = (props) => {
	const { adminUrl, isElementorActive } = props;

	return <Router>
		<Routes>
			<Route path='/' element={<Layout {...props} />}>
				{/* <Route index element={<Welcome {...props} />} />

				<Route path='welcome' element={<Welcome {...props} />} /> */}

				<Route index element={<Welcome {...props} {...welcomeInfo(adminUrl, isElementorActive)} />} />

				<Route path='welcome' element={<Welcome {...props} {...welcomeInfo(adminUrl, isElementorActive)} />} />

				<Route path='demos' element={<Demos demoInfo={demoInfo} {...props} />} />

				<Route path='pricing' element={<PricingBase pricingInfo={pricingInfo} options={{}} product={productInfo} {...props} />} />

				<Route path='feature-comparison' element={<FeatureCompareBase plans={['free', 'pro']} product={productInfo} {...props} hero={{ description: __('See what the Pro version adds to the free plugin.', 'html5-audio-player') }} ctaBanner={{ title: __('Want the Pro features?', 'html5-audio-player') }} />} />

				<Route path='settings' element={<Settings {...props} />} />


				<Route path='*' element={<Navigate to='/welcome' replace />} />
			</Route>
		</Routes>
	</Router>
}
export default App;