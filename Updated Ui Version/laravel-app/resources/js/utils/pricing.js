export const FREE_DELIVERY_MIN = 500;
export const DELIVERY_FEE = 99;

export const COUPONS = {
    FOODIE10: { percent: 10, label: '10% off your order' },
    WELCOME20: { percent: 20, label: '20% off — new customers', minSubtotal: 800 },
};

export function validateCoupon(code, subtotal) {
    const key = code?.trim().toUpperCase();
    const coupon = COUPONS[key];
    if (!coupon) return { valid: false, message: 'Invalid coupon code' };
    if (coupon.minSubtotal && subtotal < coupon.minSubtotal) {
        return { valid: false, message: `Minimum order Rs ${coupon.minSubtotal} required` };
    }
    return { valid: true, code: key, percent: coupon.percent, label: coupon.label };
}

export function calculateTotals(items, couponCode = null) {
    const subtotal = items.reduce((sum, i) => sum + (i.price || 0) * (i.qty || 1), 0);
    const validation = couponCode ? validateCoupon(couponCode, subtotal) : { valid: false };
    const discount = validation.valid ? Math.round(subtotal * (validation.percent / 100)) : 0;
    const afterDiscount = subtotal - discount;
    const deliveryFee = subtotal >= FREE_DELIVERY_MIN ? 0 : DELIVERY_FEE;
    const grandTotal = afterDiscount + deliveryFee;

    return {
        subtotal,
        discount,
        deliveryFee,
        grandTotal,
        coupon: validation.valid ? validation : null,
        freeDeliveryRemaining: subtotal < FREE_DELIVERY_MIN ? FREE_DELIVERY_MIN - subtotal : 0,
    };
}
