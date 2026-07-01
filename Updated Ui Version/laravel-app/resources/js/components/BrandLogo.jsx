import { Link } from 'react-router-dom';
import { LOGO_SRC } from '../constants/brand';

export default function BrandLogo({ showTagline = true, onClick }) {
    return (
        <Link to="/" className="brand brand--premium" onClick={onClick} aria-label="Foodie home">
            <img src={LOGO_SRC} alt="Foodie" className="brand-logo-img" width={52} height={52} />
            <div className="brand-text">
                <div className="brand-name brand-name--gradient">Foodie</div>
                {showTagline && <div className="brand-tagline">Premium Delivery</div>}
            </div>
        </Link>
    );
}
