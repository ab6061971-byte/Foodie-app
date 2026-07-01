import { useEffect, useState } from 'react';
import { Link, Navigate } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Package, ShoppingBag, Star, MessageSquare } from 'lucide-react';
import { useAuth } from '../context/AuthContext';
import PageHeader from '../components/ui/PageHeader';
import Button from '../components/ui/Button';
import Badge from '../components/ui/Badge';
import OrderTracker from '../components/OrderTracker';
import FeedbackModal from '../components/FeedbackModal';
import { MenuPageSkeleton } from '../components/ui/Skeleton';

export default function MyOrders() {
    const { user, displayName, loading: authLoading } = useAuth();
    const [orders, setOrders] = useState([]);
    const [loading, setLoading] = useState(true);
    const [feedbackOrder, setFeedbackOrder] = useState(null);

    const loadOrders = () => {
        if (!user?.email) return;
        fetch(`/api/orders?email=${encodeURIComponent(user.email)}`)
            .then((r) => r.json())
            .then((data) => { setOrders(data.orders || []); setLoading(false); })
            .catch(() => setLoading(false));
    };

    useEffect(() => { loadOrders(); }, [user]);

    if (authLoading) return <div className="page-loader"><div className="loader-ring" aria-label="Loading" /></div>;
    if (!user) return <Navigate to="/login?redirect=/my-orders" />;

    const deliveredCount = orders.filter((o) => o.status === 'delivered').length;
    const activeCount = orders.filter((o) => !['delivered', 'cancelled'].includes(o.status)).length;

    return (
        <div className="section">
            <div className="container" style={{ maxWidth: 800 }}>
                <PageHeader eyebrow="Your Account" title="Profile & Orders" subtitle="Track orders and manage your account" align="left" />

                <motion.div className="profile-header" initial={{ opacity: 0, y: 12 }} animate={{ opacity: 1, y: 0 }}>
                    <div className="profile-avatar-lg">{displayName?.[0]?.toUpperCase()}</div>
                    <div style={{ flex: 1 }}>
                        <h2 style={{ fontFamily: 'var(--font-display)', fontSize: '1.25rem', fontWeight: 700 }}>{displayName}</h2>
                        <p style={{ color: 'var(--text-secondary)', fontSize: '0.875rem' }}>{user.email}</p>
                    </div>
                    <Link to="/favorites"><Button variant="ghost" size="sm">♥ Favorites</Button></Link>
                </motion.div>

                <div className="profile-stats">
                    <div className="profile-stat-card"><strong>{orders.length}</strong><span>Total Orders</span></div>
                    <div className="profile-stat-card"><strong>{deliveredCount}</strong><span>Delivered</span></div>
                    <div className="profile-stat-card"><strong>{activeCount}</strong><span>Active</span></div>
                </div>

                <h3 className="section-label">Order History</h3>

                {loading ? <MenuPageSkeleton /> : orders.length === 0 ? (
                    <div className="empty-state" style={{ padding: '48px 16px' }}>
                        <div className="empty-state__icon"><Package size={40} /></div>
                        <h2 className="empty-state__title">No orders yet</h2>
                        <p className="empty-state__desc">Place your first order to see it here.</p>
                        <Link to="/menu"><Button variant="primary" size="lg">Order Now</Button></Link>
                    </div>
                ) : (
                    <div className="orders-list">
                        {orders.map((order, i) => (
                            <motion.div key={order.id} className="order-card-premium" initial={{ opacity: 0, y: 12 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: i * 0.04 }}>
                                <div className="order-card-premium__header">
                                    <div>
                                        <div className="order-card-premium__number">{order.order_number}</div>
                                        <div className="order-card-premium__date">{order.created_at}</div>
                                    </div>
                                    <span className={`order-status ${order.status}`}>{order.status.replace(/_/g, ' ')}</span>
                                </div>

                                <OrderTracker status={order.status} />

                                <div className="order-card-premium__meta">
                                    <Badge variant="soft">{order.order_type === 'delivery' ? 'Delivery' : 'Takeaway'}</Badge>
                                    <Badge variant="default">{order.payment_method === 'cod' ? 'COD' : 'Card'}</Badge>
                                    {order.delivery_address && order.order_type === 'delivery' && (
                                        <span className="order-card-premium__address">{order.delivery_address}</span>
                                    )}
                                </div>

                                <div className="order-card-premium__total">Rs {Number(order.total_amount).toLocaleString()}</div>

                                {order.order_items?.length > 0 && (
                                    <p className="order-card-premium__items">
                                        {order.order_items.map((item) => `${item.name} ×${item.qty}`).join(' · ')}
                                    </p>
                                )}

                                {order.feedback ? (
                                    <div className="order-feedback-given">
                                        <Star size={14} fill="var(--accent)" color="var(--accent)" />
                                        <span>You rated {order.feedback.rating}/5</span>
                                        {order.feedback.feedback && <em>&ldquo;{order.feedback.feedback}&rdquo;</em>}
                                    </div>
                                ) : order.status === 'delivered' ? (
                                    <Button variant="secondary" size="sm" icon={MessageSquare} onClick={() => setFeedbackOrder(order)} style={{ marginTop: 12 }}>
                                        Rate This Order
                                    </Button>
                                ) : null}
                            </motion.div>
                        ))}
                    </div>
                )}

                <div className="feature-card" style={{ marginTop: 32 }}>
                    <div style={{ display: 'flex', alignItems: 'center', gap: 12 }}>
                        <div className="feature-card__icon" style={{ margin: 0 }}><ShoppingBag size={22} /></div>
                        <div>
                            <h4>Craving more?</h4>
                            <p style={{ marginBottom: 12 }}>Explore our full menu.</p>
                            <Link to="/menu"><Button variant="primary" size="sm">Browse Menu</Button></Link>
                        </div>
                    </div>
                </div>
            </div>

            {feedbackOrder && (
                <FeedbackModal
                    order={feedbackOrder}
                    onClose={() => setFeedbackOrder(null)}
                    onSubmitted={() => loadOrders()}
                />
            )}
        </div>
    );
}
