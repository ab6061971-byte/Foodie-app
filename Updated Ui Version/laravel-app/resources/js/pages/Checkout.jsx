import { useState, useEffect } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Truck, Store, Banknote, CreditCard, CheckCircle, Package, AlertTriangle } from 'lucide-react';
import { useCart } from '../context/CartContext';
import { useAuth } from '../context/AuthContext';
import { useToast } from '../context/ToastContext';
import { getCsrfToken } from '../config/supabase';
import { calculateTotals } from '../utils/pricing';
import PageHeader from '../components/ui/PageHeader';
import StepIndicator from '../components/ui/StepIndicator';
import FloatingInput, { FloatingTextarea } from '../components/ui/FloatingInput';
import Button from '../components/ui/Button';
import EmptyState from '../components/ui/EmptyState';

const STEPS = ['Cart', 'Details', 'Confirm'];

export default function Checkout() {
    const { items, couponCode, clearCart } = useCart();
    const { user } = useAuth();
    const { toast } = useToast();
    const navigate = useNavigate();
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [success, setSuccess] = useState(false);
    const [deliveryAvailable, setDeliveryAvailable] = useState(true);
    const [checkingDelivery, setCheckingDelivery] = useState(false);
    const [form, setForm] = useState({
        customer_name: user?.user_metadata?.full_name || '',
        customer_email: user?.email || '',
        customer_phone: '',
        delivery_address: '',
        order_type: 'delivery',
        payment_method: 'cod',
    });

    const totals = calculateTotals(items, couponCode);

    useEffect(() => {
        if (user) {
            setForm((f) => ({
                ...f,
                customer_name: user.user_metadata?.full_name || f.customer_name,
                customer_email: user.email || f.customer_email,
            }));
        }
    }, [user]);

    useEffect(() => {
        if (form.order_type === 'delivery') {
            setCheckingDelivery(true);
            fetch('/api/delivery-available')
                .then((r) => r.json())
                .then((d) => setDeliveryAvailable(d.available))
                .catch(() => setDeliveryAvailable(true))
                .finally(() => setCheckingDelivery(false));
        }
    }, [form.order_type]);

    const handleChange = (e) => setForm({ ...form, [e.target.name]: e.target.value });

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');

        if (form.order_type === 'delivery' && !deliveryAvailable) {
            setError('No riders available for delivery right now. Please try takeaway or check back later.');
            toast('Delivery unavailable — try takeaway', 'error');
            return;
        }

        if (!/^03\d{9}$/.test(form.customer_phone.replace(/\s/g, ''))) {
            setError('Please enter a valid Pakistani phone number (03XX XXXXXXX).');
            return;
        }

        setLoading(true);
        try {
            const res = await fetch('/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    ...form,
                    total_amount: totals.grandTotal,
                    order_items: items.map((i) => ({
                        id: i.id, name: i.name, price: i.price, qty: i.qty, img: i.img,
                    })),
                }),
            });

            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Order failed');

            clearCart();
            setSuccess(true);
            toast('Order placed successfully!', 'success');
            setTimeout(() => navigate('/my-orders'), 2800);
        } catch (err) {
            setError(err.message);
            toast(err.message, 'error');
        } finally {
            setLoading(false);
        }
    };

    if (items.length === 0 && !success) {
        return (
            <div className="section">
                <div className="container">
                    <EmptyState icon={Package} title="Nothing to checkout" action={<Link to="/menu"><Button variant="primary">Browse Menu</Button></Link>} />
                </div>
            </div>
        );
    }

    if (success) {
        return (
            <div className="section">
                <motion.div className="container success-screen" initial={{ scale: 0.9, opacity: 0 }} animate={{ scale: 1, opacity: 1 }}>
                    <div className="success-screen__icon"><CheckCircle size={48} /></div>
                    <h2 className="page-title">Order Confirmed!</h2>
                    <p className="page-subtitle" style={{ margin: '12px auto 0' }}>We&apos;re preparing your meal. Redirecting to orders...</p>
                </motion.div>
            </div>
        );
    }

    return (
        <div className="section">
            <div className="container">
                <PageHeader eyebrow="Secure Checkout" title="Complete Your Order" />
                <StepIndicator steps={STEPS} current={1} />

                {!user && (
                    <div className="checkout-alert checkout-alert--info">
                        <Link to="/login?redirect=/checkout">Sign in</Link> to auto-fill your details and track orders easily.
                    </div>
                )}

                {form.order_type === 'delivery' && !checkingDelivery && !deliveryAvailable && (
                    <div className="checkout-alert checkout-alert--warn" role="alert">
                        <AlertTriangle size={18} /> No delivery riders available. Switch to takeaway or try again later.
                    </div>
                )}

                <div className="checkout-layout">
                    <motion.form onSubmit={handleSubmit} initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }}>
                        <div className="form-card">
                            <h3>Delivery Details</h3>
                            <FloatingInput id="customer_name" name="customer_name" label="Full Name" value={form.customer_name} onChange={handleChange} required />
                            <FloatingInput id="customer_email" name="customer_email" type="email" label="Email Address" value={form.customer_email} onChange={handleChange} />
                            <FloatingInput id="customer_phone" name="customer_phone" type="tel" label="Phone (03XX XXXXXXX)" value={form.customer_phone} onChange={handleChange} required />

                            <div style={{ marginBottom: 16 }}>
                                <p className="form-label-sm">Order Type</p>
                                <div className="radio-cards">
                                    <label className="radio-card"><input type="radio" name="order_type" value="delivery" checked={form.order_type === 'delivery'} onChange={handleChange} /><Truck size={18} /> Delivery</label>
                                    <label className="radio-card"><input type="radio" name="order_type" value="takeaway" checked={form.order_type === 'takeaway'} onChange={handleChange} /><Store size={18} /> Takeaway</label>
                                </div>
                            </div>

                            {form.order_type === 'delivery' && (
                                <FloatingTextarea id="delivery_address" name="delivery_address" label="Delivery Address" value={form.delivery_address} onChange={handleChange} required rows={3} />
                            )}

                            <div style={{ marginBottom: 16 }}>
                                <p className="form-label-sm">Payment</p>
                                <div className="radio-cards">
                                    <label className="radio-card"><input type="radio" name="payment_method" value="cod" checked={form.payment_method === 'cod'} onChange={handleChange} /><Banknote size={18} /> Cash on Delivery</label>
                                    <label className="radio-card"><input type="radio" name="payment_method" value="card" checked={form.payment_method === 'card'} onChange={handleChange} /><CreditCard size={18} /> Card Payment</label>
                                </div>
                            </div>

                            {error && <p className="field-error" role="alert" style={{ marginBottom: 16 }}>{error}</p>}
                            <Button type="submit" variant="primary" size="lg" loading={loading} style={{ width: '100%' }}>
                                Place Order — Rs {totals.grandTotal.toLocaleString()}
                            </Button>
                        </div>
                    </motion.form>

                    <div className="order-summary-card">
                        <h3>Order Summary</h3>
                        {items.map((item) => (
                            <div key={item.id} className="summary-row">
                                <span>{item.name} × {item.qty}</span>
                                <span>Rs {(item.price * item.qty).toLocaleString()}</span>
                            </div>
                        ))}
                        {totals.discount > 0 && <div className="summary-row summary-row--discount"><span>Discount</span><span>− Rs {totals.discount.toLocaleString()}</span></div>}
                        <div className="summary-row" style={{ marginTop: 12 }}><span>Delivery</span><span>{totals.deliveryFee === 0 ? 'FREE' : `Rs ${totals.deliveryFee}`}</span></div>
                        <div className="summary-total"><span>Total</span><span>Rs {totals.grandTotal.toLocaleString()}</span></div>
                    </div>
                </div>
            </div>
        </div>
    );
}
