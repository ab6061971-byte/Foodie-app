import { Link, useNavigate } from 'react-router-dom';
import { motion } from 'framer-motion';
import { useState } from 'react';
import { ShoppingBag, Trash2, Minus, Plus, Truck, Tag, Check } from 'lucide-react';
import { useCart } from '../context/CartContext';
import { useToast } from '../context/ToastContext';
import { calculateTotals, validateCoupon } from '../utils/pricing';
import PageHeader from '../components/ui/PageHeader';
import Button from '../components/ui/Button';
import EmptyState from '../components/ui/EmptyState';

export default function Cart() {
    const { items, removeItem, updateQty, couponCode, applyCoupon, removeCoupon } = useCart();
    const { toast } = useToast();
    const navigate = useNavigate();
    const [couponInput, setCouponInput] = useState(couponCode || '');

    const totals = calculateTotals(items, couponCode);
    const itemCount = items.reduce((s, i) => s + i.qty, 0);

    const handleApplyCoupon = () => {
        const result = validateCoupon(couponInput, totals.subtotal);
        if (result.valid) {
            applyCoupon(result.code);
            toast(`Coupon ${result.code} applied — ${result.label}`, 'success');
        } else {
            toast(result.message, 'error');
        }
    };

    if (items.length === 0) {
        return (
            <div className="section">
                <div className="container">
                    <EmptyState icon={ShoppingBag} title="Your cart is empty" description="Discover our menu and add something delicious."
                        action={<Link to="/menu"><Button variant="primary" size="lg">Browse Menu</Button></Link>} />
                </div>
            </div>
        );
    }

    return (
        <div className="section">
            <div className="container">
                <PageHeader eyebrow="Shopping Cart" title="Your Order" subtitle={`${itemCount} item${itemCount !== 1 ? 's' : ''}`} align="left" />

                <div className="cart-layout">
                    <div>
                        {items.map((item, i) => (
                            <motion.div key={item.id} className="cart-item" initial={{ opacity: 0, x: -16 }} animate={{ opacity: 1, x: 0 }} transition={{ delay: i * 0.04 }} layout>
                                <img src={item.img} alt={item.name} />
                                <div className="cart-item__info">
                                    <div className="cart-item__name">{item.name}</div>
                                    <div className="cart-item__price">Rs {(item.price * item.qty).toLocaleString()}</div>
                                </div>
                                <div className="qty-control">
                                    <button type="button" className="qty-btn" onClick={() => updateQty(item.id, item.qty - 1)} aria-label="Decrease"><Minus size={16} /></button>
                                    <span className="qty-value">{item.qty}</span>
                                    <button type="button" className="qty-btn" onClick={() => updateQty(item.id, item.qty + 1)} aria-label="Increase"><Plus size={16} /></button>
                                </div>
                                <button type="button" onClick={() => removeItem(item.id)} aria-label={`Remove ${item.name}`} className="cart-item__remove">
                                    <Trash2 size={18} />
                                </button>
                            </motion.div>
                        ))}
                    </div>

                    <motion.div className="cart-summary" initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }}>
                        <h3>Order Summary</h3>
                        <div className="delivery-estimate"><Truck size={18} /> Estimated delivery: 30–45 min</div>

                        <div className="coupon-box">
                            <input type="text" placeholder="Coupon code (try FOODIE10)" value={couponInput} onChange={(e) => setCouponInput(e.target.value.toUpperCase())} aria-label="Coupon code" />
                            {couponCode ? (
                                <Button variant="ghost" size="sm" onClick={() => { removeCoupon(); setCouponInput(''); toast('Coupon removed', 'info'); }}>
                                    <Check size={16} /> Applied
                                </Button>
                            ) : (
                                <Button variant="ghost" size="sm" icon={Tag} onClick={handleApplyCoupon}>Apply</Button>
                            )}
                        </div>

                        <div className="summary-row"><span>Subtotal</span><span>Rs {totals.subtotal.toLocaleString()}</span></div>
                        {totals.discount > 0 && (
                            <div className="summary-row summary-row--discount"><span>Discount ({couponCode})</span><span>− Rs {totals.discount.toLocaleString()}</span></div>
                        )}
                        <div className="summary-row">
                            <span>Delivery</span>
                            <span style={{ color: totals.deliveryFee === 0 ? 'var(--success)' : 'inherit', fontWeight: 600 }}>
                                {totals.deliveryFee === 0 ? 'FREE' : `Rs ${totals.deliveryFee}`}
                            </span>
                        </div>
                        {totals.freeDeliveryRemaining > 0 && (
                            <p className="summary-hint">Add Rs {totals.freeDeliveryRemaining.toLocaleString()} more for free delivery</p>
                        )}
                        <div className="summary-total"><span>Total</span><span>Rs {totals.grandTotal.toLocaleString()}</span></div>
                        <Button variant="primary" size="lg" onClick={() => navigate('/checkout')} style={{ width: '100%', marginTop: 20 }}>Proceed to Checkout</Button>
                    </motion.div>
                </div>
            </div>
        </div>
    );
}
