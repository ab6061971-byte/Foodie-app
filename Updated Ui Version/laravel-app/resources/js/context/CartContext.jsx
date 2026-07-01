import { createContext, useContext, useEffect, useState } from 'react';
import { useToast } from './ToastContext';

const CartContext = createContext(null);
const CART_KEY = 'cart';
const COUPON_KEY = 'foodie_coupon';

export function CartProvider({ children }) {
    const [items, setItems] = useState([]);
    const [couponCode, setCouponCode] = useState('');
    const { toast } = useToast();

    useEffect(() => {
        try {
            setItems(JSON.parse(localStorage.getItem(CART_KEY)) || []);
            setCouponCode(localStorage.getItem(COUPON_KEY) || '');
        } catch {
            setItems([]);
        }
    }, []);

    const persist = (next) => {
        setItems(next);
        localStorage.setItem(CART_KEY, JSON.stringify(next));
    };

    const addItem = (item) => {
        const next = [...items];
        const idx = next.findIndex((i) => i.id === item.id);
        if (idx >= 0) {
            next[idx] = { ...next[idx], qty: (next[idx].qty || 1) + 1 };
        } else {
            next.push({ ...item, qty: 1 });
        }
        persist(next);
        toast(`${item.name} added to cart`, 'success');
    };

    const removeItem = (id) => {
        const item = items.find((i) => i.id === id);
        persist(items.filter((i) => i.id !== id));
        if (item) toast(`${item.name} removed`, 'info');
    };

    const updateQty = (id, qty) => {
        if (qty < 1) return removeItem(id);
        persist(items.map((i) => (i.id === id ? { ...i, qty } : i)));
    };

    const clearCart = () => {
        persist([]);
        setCouponCode('');
        localStorage.removeItem(COUPON_KEY);
    };

    const applyCoupon = (code) => {
        setCouponCode(code);
        localStorage.setItem(COUPON_KEY, code);
    };

    const removeCoupon = () => {
        setCouponCode('');
        localStorage.removeItem(COUPON_KEY);
    };

    const total = items.reduce((sum, i) => sum + (i.price || 0) * (i.qty || 1), 0);
    const count = items.reduce((sum, i) => sum + (i.qty || 1), 0);

    return (
        <CartContext.Provider value={{
            items, addItem, removeItem, updateQty, clearCart,
            total, count, couponCode, applyCoupon, removeCoupon,
        }}>
            {children}
        </CartContext.Provider>
    );
}

export function useCart() {
    return useContext(CartContext);
}
