import { Link } from 'react-router-dom';
import { X, Tag } from 'lucide-react';
import { useState } from 'react';

export default function PromoBar() {
    const [visible, setVisible] = useState(() => !sessionStorage.getItem('promo_dismissed'));

    if (!visible) return null;

    return (
        <div className="promo-bar" role="banner">
            <div className="container promo-bar__inner">
                <Tag size={16} aria-hidden="true" />
                <span>
                    Use code <strong>FOODIE10</strong> for 10% off · Free delivery on orders over Rs 500
                </span>
                <Link to="/menu" className="promo-bar__cta">Order Now</Link>
                <button
                    type="button"
                    className="promo-bar__close"
                    onClick={() => { setVisible(false); sessionStorage.setItem('promo_dismissed', '1'); }}
                    aria-label="Dismiss promotion"
                >
                    <X size={16} />
                </button>
            </div>
        </div>
    );
}
