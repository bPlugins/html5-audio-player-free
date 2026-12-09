import { HashRouter as Router, Routes, Route, Navigate } from 'react-router-dom';

import Welcome from '../../../bpl-tools/Admin/Welcome';
import Demos from '../../../bpl-tools/Admin/Demos';
import Pricing from '../../../bpl-tools/Admin/Pricing';
import FeatureCompare from '../../../bpl-tools/Admin/FeatureCompare';
import OurPlugins from '../../../bpl-tools/Admin/OurPlugins';

import LoadOnClick from './LoadOnClick';
import Settings from './Settings';
import Layout from './Layout';
// import Welcome from './Welcome';

import { demoInfo, pricingInfo, welcomeInfo } from './utils/data';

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

				<Route path='pricing' element={<LoadOnClick><Pricing pricingInfo={pricingInfo} options={{}} {...props} /></LoadOnClick>} />

				<Route path='feature-comparison' element={<LoadOnClick><FeatureCompare plans={['free', 'pro']} {...props} /></LoadOnClick>} />

				<Route path='settings' element={<Settings {...props} />} />


				<Route path='our-plugins' element={<OurPlugins {...props} />} />

				<Route path='*' element={<Navigate to='/welcome' replace />} />
			</Route>
		</Routes>
	</Router>
}
export default App;