import { Link, NavLink, useNavigate } from 'react-router-dom';
import { motion, AnimatePresence } from 'framer-motion';
import { useState } from 'react';
import { Search, ShoppingBag, Menu, X, User, LogOut, Package } from 'lucide-react';
import { useAuth } from '../context/AuthContext';
import { useCart } from '../context/CartContext';
import Button from './ui/Button';
import BrandLogo from './BrandLogo';

export default function Navbar() {
    const { user, displayName, logout } = useAuth();
    const { count, total } = useCart();
    const [drawerOpen, setDrawerOpen] = useState(false);
    const [searchQuery, setSearchQuery] = useState('');
    const navigate = useNavigate();

    const handleLogout = async (e) => {
        e.preventDefault();
        await logout();
        navigate('/');
        setDrawerOpen(false);
    };

    const handleSearch = (e) => {
        e.preventDefault();
        if (searchQuery.trim()) {
            navigate(`/menu?q=${encodeURIComponent(searchQuery.trim())}`);
            setDrawerOpen(false);
        }
    };

    const linkClass = ({ isActive }) => `nav-link${isActive ? ' active' : ''}`;

    return (
        <>
            <motion.header
                className="navbar"
                initial={{ y: -20, opacity: 0 }}
                animate={{ y: 0, opacity: 1 }}
                transition={{ duration: 0.4 }}
            >
                <div className="container navbar-inner">
                    <BrandLogo onClick={() => setDrawerOpen(false)} />

                    <form className="nav-search" onSubmit={handleSearch} role="search">
                        <Search size={18} aria-hidden="true" />
                        <input
                            type="search"
                            placeholder="Search menu..."
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            aria-label="Search menu"
                        />
                    </form>

                    <div className="nav-actions nav-desktop">
                        <NavLink to="/" end className={linkClass}>Home</NavLink>
                        <NavLink to="/menu" className={linkClass}>Menu</NavLink>
                    <NavLink to="/favorites" className={linkClass} aria-label="Favorites">♥</NavLink>
                        <NavLink to="/cart" className={linkClass} style={{ position: 'relative' }} aria-label={`Cart, ${count} items`}>
                            <ShoppingBag size={18} />
                            Cart
                            {count > 0 && <span className="cart-badge">{count}</span>}
                        </NavLink>

                        {user ? (
                            <>
                                <div className="user-chip">
                                    <span className="user-avatar" aria-hidden="true">{displayName?.[0]?.toUpperCase()}</span>
                                    <span>{displayName}</span>
                                </div>
                                <NavLink to="/my-orders" className={linkClass}><Package size={16} /> Orders</NavLink>
                                <button type="button" className="nav-link" onClick={handleLogout} style={{ border: 'none', background: 'none', cursor: 'pointer' }}>
                                    <LogOut size={16} /> Logout
                                </button>
                            </>
                        ) : (
                            <>
                                <NavLink to="/login" className={linkClass}><User size={16} /> Login</NavLink>
                                <Link to="/signup"><Button variant="primary" size="sm">Sign Up</Button></Link>
                            </>
                        )}
                    </div>

                    <button
                        type="button"
                        className="mobile-toggle"
                        onClick={() => setDrawerOpen(!drawerOpen)}
                        aria-label={drawerOpen ? 'Close menu' : 'Open menu'}
                        aria-expanded={drawerOpen}
                    >
                        {drawerOpen ? <X size={22} /> : <Menu size={22} />}
                    </button>
                </div>
            </motion.header>

            <AnimatePresence>
                {drawerOpen && (
                    <motion.div
                        className="nav-drawer open"
                        initial={{ opacity: 0 }}
                        animate={{ opacity: 1 }}
                        exit={{ opacity: 0 }}
                        onClick={() => setDrawerOpen(false)}
                    >
                        <motion.div
                            className="nav-drawer-panel"
                            initial={{ y: -20 }}
                            animate={{ y: 0 }}
                            exit={{ y: -20 }}
                            onClick={(e) => e.stopPropagation()}
                        >
                            <form className="search-bar" onSubmit={handleSearch} style={{ marginBottom: 8 }}>
                                <Search size={18} aria-hidden="true" />
                                <input type="search" placeholder="Search menu..." value={searchQuery} onChange={(e) => setSearchQuery(e.target.value)} />
                            </form>
                            <NavLink to="/" end className={linkClass} onClick={() => setDrawerOpen(false)}>Home</NavLink>
                            <NavLink to="/menu" className={linkClass} onClick={() => setDrawerOpen(false)}>Menu</NavLink>
                            <NavLink to="/cart" className={linkClass} onClick={() => setDrawerOpen(false)}>
                                Cart {count > 0 && `(${count})`}
                            </NavLink>
                            {user ? (
                                <>
                                    <NavLink to="/my-orders" className={linkClass} onClick={() => setDrawerOpen(false)}>My Orders</NavLink>
                                    <button type="button" className="nav-link" onClick={handleLogout} style={{ border: 'none', background: 'none', width: '100%', textAlign: 'left', cursor: 'pointer' }}>Logout</button>
                                </>
                            ) : (
                                <>
                                    <NavLink to="/login" className={linkClass} onClick={() => setDrawerOpen(false)}>Login</NavLink>
                                    <NavLink to="/signup" className={linkClass} onClick={() => setDrawerOpen(false)}>Sign Up</NavLink>
                                </>
                            )}
                        </motion.div>
                    </motion.div>
                )}
            </AnimatePresence>

            {count > 0 && (
                <div className="floating-cart">
                    <Link to="/cart" aria-label={`View cart, ${count} items, Rs ${total}`}>
                        <ShoppingBag size={20} />
                        {count} · Rs {total.toLocaleString()}
                    </Link>
                </div>
            )}
        </>
    );
}
