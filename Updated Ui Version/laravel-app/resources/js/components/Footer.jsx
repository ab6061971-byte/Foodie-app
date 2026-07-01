import { Link } from 'react-router-dom';
import { Instagram, Facebook, Twitter, Mail, Phone, MapPin } from 'lucide-react';
import Button from './ui/Button';
import { LOGO_SRC } from '../constants/brand';

export default function Footer() {
    return (
        <footer className="footer">
            <div className="container">
                <div className="footer-grid">
                    <div className="footer-brand">
                        <div className="brand brand--premium" style={{ marginBottom: 4 }}>
                            <img src={LOGO_SRC} alt="Foodie" className="brand-logo-img brand-logo-img--footer" width={44} height={44} />
                            <div className="brand-name brand-name--light">Foodie</div>
                        </div>
                        <p>Premium food delivery crafted for modern cravings. Fresh ingredients, bold flavors, delivered with care.</p>
                        <div className="footer-social">
                            <a href="#" aria-label="Instagram"><Instagram size={18} /></a>
                            <a href="#" aria-label="Facebook"><Facebook size={18} /></a>
                            <a href="#" aria-label="Twitter"><Twitter size={18} /></a>
                        </div>
                    </div>
                    <div>
                        <h5>Explore</h5>
                        <Link to="/">Home</Link>
                        <Link to="/menu">Menu</Link>
                        <Link to="/cart">Cart</Link>
                        <Link to="/my-orders">My Orders</Link>
                    </div>
                    <div>
                        <h5>Account</h5>
                        <Link to="/login">Login</Link>
                        <Link to="/signup">Register</Link>
                        <Link to="/forgot-password">Forgot Password</Link>
                    </div>
                    <div>
                        <h5>Contact</h5>
                        <a href="tel:+923187654321"><Phone size={14} style={{ display: 'inline', verticalAlign: 'middle', marginRight: 6 }} />+92 318 765 4321</a>
                        <a href="mailto:info@foodie.pk"><Mail size={14} style={{ display: 'inline', verticalAlign: 'middle', marginRight: 6 }} />info@foodie.pk</a>
                        <span style={{ display: 'flex', alignItems: 'flex-start', gap: 6, fontSize: '0.875rem', color: 'rgba(255,255,255,0.6)' }}>
                            <MapPin size={14} style={{ flexShrink: 0, marginTop: 3 }} />
                            Lahore, Pakistan
                        </span>
                        <div className="newsletter">
                            <input type="email" placeholder="Your email" aria-label="Newsletter email" />
                            <Button variant="primary" size="sm">Join</Button>
                        </div>
                    </div>
                </div>
                <div className="footer-bottom">
                    © {new Date().getFullYear()} Foodie. All rights reserved.
                </div>
            </div>
        </footer>
    );
}
