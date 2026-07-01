import { Outlet, useLocation } from 'react-router-dom';
import { AnimatePresence, motion } from 'framer-motion';
import Navbar from './Navbar';
import Footer from './Footer';
import PromoBar from './PromoBar';
import { SITE_BG_IMAGE } from '../constants/brand';

export default function Layout() {
    const location = useLocation();
    const hidePromo = ['/login', '/signup', '/forgot-password'].includes(location.pathname);

    return (
        <div className="app-shell" style={{ '--site-bg': `url('${SITE_BG_IMAGE}')` }}>
            <div className="app-shell__bg" aria-hidden="true" />
            {!hidePromo && <PromoBar />}
            <Navbar />
            <AnimatePresence mode="wait">
                <motion.main
                    key={location.pathname}
                    initial={{ opacity: 0, y: 8 }}
                    animate={{ opacity: 1, y: 0 }}
                    exit={{ opacity: 0 }}
                    transition={{ duration: 0.25 }}
                >
                    <Outlet />
                </motion.main>
            </AnimatePresence>
            <Footer />
        </div>
    );
}
