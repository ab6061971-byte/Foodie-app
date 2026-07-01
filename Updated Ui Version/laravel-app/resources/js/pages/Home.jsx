import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Pizza, Sandwich, WrapText, UtensilsCrossed, Soup, Cake, ArrowRight, Star, Truck, Shield, RotateCcw, CreditCard, Sparkles, Quote } from 'lucide-react';
import WelcomeModal from '../components/WelcomeModal';
import FeaturedMenu from '../components/FeaturedMenu';
import VideoBackground from '../components/VideoBackground';
import Button from '../components/ui/Button';
import { CategoryCard } from '../components/ProductCard';
import { useCart } from '../context/CartContext';
import { fadeUp } from '../utils/animations';
import { HOMEPAGE_VIDEO_SRC, CRAVING_VIDEO_SRC, TESTIMONIALS_BG_IMAGE, FEATURES_BG_IMAGE } from '../constants/brand';

const CUISINES = [
    { name: 'Burgers', desc: 'Juicy smash burgers with melted cheese & secret sauce.', img: 'https://images.unsplash.com/photo-1550547660-d9450f859349?w=600&h=400&fit=crop', tag: 'Bestseller', icon: Sandwich },
    { name: 'Pizza', desc: 'Wood-fired pizzas loaded with premium toppings.', img: 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=400&fit=crop', tag: 'Fan Favorite', icon: Pizza },
    { name: 'Wraps', desc: 'Grilled wraps bursting with flavor in every bite.', img: 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?w=600&h=400&fit=crop', tag: 'Quick Bite', icon: WrapText },
    { name: 'Pakistani', desc: 'Aromatic biryanis, karahi & desi classics.', img: 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600&h=400&fit=crop', tag: 'Desi', icon: UtensilsCrossed },
    { name: 'Chinese', desc: 'Bold stir-fries, noodles & crispy favorites.', img: 'https://images.unsplash.com/photo-1525755662778-989d0524087e?w=600&h=400&fit=crop', tag: 'Wok Fresh', icon: Soup },
    { name: 'Desserts', desc: 'Sweet endings — brownies, shakes & treats.', img: 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=600&h=400&fit=crop', tag: 'Sweet', icon: Cake },
];

const POLICIES = [
    { icon: Shield, title: 'Privacy First', desc: 'Your data stays safe. We never share personal info with third parties.' },
    { icon: RotateCcw, title: 'Easy Refunds', desc: 'Contact us within 30 minutes for a full refund or replacement.' },
    { icon: Truck, title: 'Fast Delivery', desc: 'Hot food in 30–45 mins. Free delivery on orders above Rs 500.' },
    { icon: CreditCard, title: 'Secure Payment', desc: 'COD or card — all transactions encrypted & protected.' },
];

const TRUST_STRIP = [
    { icon: Sparkles, text: 'Premium Ingredients' },
    { icon: Truck, text: '30 Min Delivery' },
    { icon: Shield, text: 'Secure Checkout' },
    { icon: Star, text: '4.8★ Rated' },
];

export default function Home() {
    const [showWelcome, setShowWelcome] = useState(false);
    const [reviews, setReviews] = useState([]);
    const { addItem } = useCart();

    useEffect(() => {
        if (!localStorage.getItem('foodie_welcome_seen')) {
            setTimeout(() => setShowWelcome(true), 500);
        }
        fetch('/api/feedbacks').then((r) => r.json()).then(setReviews).catch(() => setReviews([]));
    }, []);

    const closeWelcome = () => {
        setShowWelcome(false);
        localStorage.setItem('foodie_welcome_seen', 'true');
    };

    return (
        <>
            {showWelcome && <WelcomeModal onClose={closeWelcome} />}

            <section className="hero hero--premium hero--video">
                <VideoBackground src={HOMEPAGE_VIDEO_SRC} className="hero__video" />
                <div className="container hero-grid hero-grid--on-video">
                    <motion.div className="hero-content-panel" initial={{ opacity: 0, x: -32 }} animate={{ opacity: 1, x: 0 }} transition={{ duration: 0.6 }}>
                        <span className="page-eyebrow">Premium Food Delivery</span>
                        <h1 className="hero-headline">
                            Restaurant Quality, <span>Delivered Fast</span>
                        </h1>
                        <p className="hero-desc">
                            Handcrafted meals from top kitchens — fresh ingredients, bold flavors, and lightning-fast delivery right to your door.
                        </p>
                        <div className="hero-actions">
                            <Link to="/menu"><Button variant="primary" size="lg" icon={ArrowRight}>Order Now</Button></Link>
                            <Link to="/menu"><Button variant="secondary" size="lg">Explore Menu</Button></Link>
                        </div>
                        <div className="hero-stats">
                            <div className="hero-stat"><strong>50K+</strong><span>Happy Customers</span></div>
                            <div className="hero-stat"><strong>30min</strong><span>Avg Delivery</span></div>
                            <div className="hero-stat"><strong>4.8★</strong><span>App Rating</span></div>
                        </div>
                    </motion.div>
                </div>
            </section>

            <div className="trust-strip trust-strip--glass">
                <div className="container trust-strip__inner">
                    {TRUST_STRIP.map(({ icon: Icon, text }) => (
                        <div key={text} className="trust-strip__item">
                            <Icon size={18} aria-hidden="true" />
                            <span>{text}</span>
                        </div>
                    ))}
                </div>
            </div>

            <FeaturedMenu onAdd={addItem} />

            <section className="section section--video craving-section">
                <VideoBackground src={CRAVING_VIDEO_SRC} className="section__video craving-section__video" />
                <div className="container section__video-content">
                    <motion.header className="page-header page-header--center" initial="hidden" whileInView="visible" viewport={{ once: true }} variants={fadeUp}>
                        <span className="page-eyebrow">Categories</span>
                        <h2 className="page-title">Pick Your Craving</h2>
                        <p className="page-subtitle">Explore cuisines crafted by expert chefs</p>
                    </motion.header>
                    <div className="category-grid">
                        {CUISINES.map((c, i) => (
                            <Link key={c.name} to="/menu" style={{ textDecoration: 'none' }}>
                                <CategoryCard category={c} index={i} />
                            </Link>
                        ))}
                    </div>
                </div>
            </section>

            <section
                className="section section--warm-bg features-section"
                style={{ '--section-bg': `url('${FEATURES_BG_IMAGE}')` }}
            >
                <div className="section--warm-bg__layer" aria-hidden="true" />
                <div className="container section--warm-bg__content">
                    <motion.header className="page-header page-header--center" initial="hidden" whileInView="visible" viewport={{ once: true }} variants={fadeUp}>
                        <span className="page-eyebrow">Why Foodie</span>
                        <h2 className="page-title">Built for Trust</h2>
                    </motion.header>
                    <div className="feature-grid">
                        {POLICIES.map((p, i) => (
                            <motion.div key={p.title} className="feature-card feature-card--glass" custom={i} initial="hidden" whileInView="visible" viewport={{ once: true }} variants={fadeUp}>
                                <div className="feature-card__icon"><p.icon size={26} /></div>
                                <h4>{p.title}</h4>
                                <p>{p.desc}</p>
                            </motion.div>
                        ))}
                    </div>
                </div>
            </section>

            {reviews.length > 0 && (
                <section
                    className="section testimonials-section"
                    style={{ '--testimonials-bg': `url('${TESTIMONIALS_BG_IMAGE}')` }}
                >
                    <div className="testimonials-section__bg" aria-hidden="true" />
                    <div className="container testimonials-section__content">
                        <motion.header className="page-header page-header--center" initial="hidden" whileInView="visible" viewport={{ once: true }} variants={fadeUp}>
                            <span className="page-eyebrow testimonials-section__eyebrow">Testimonials</span>
                            <h2 className="page-title testimonials-section__title">Loved by Foodies</h2>
                            <p className="page-subtitle testimonials-section__subtitle">Real reviews from happy customers across Pakistan</p>
                        </motion.header>
                        <div className="review-grid">
                            {reviews.map((r, i) => (
                                <motion.article key={r.id} className="review-card review-card--glass" custom={i} initial="hidden" whileInView="visible" viewport={{ once: true }} variants={fadeUp}>
                                    <div className="review-card__quote" aria-hidden="true"><Quote size={28} /></div>
                                    <div className="review-stars">
                                        {Array.from({ length: 5 }).map((_, j) => (
                                            <Star key={j} size={16} fill={j < r.rating ? 'var(--accent)' : 'none'} color={j < r.rating ? 'var(--accent)' : 'rgba(255,255,255,0.35)'} />
                                        ))}
                                    </div>
                                    {r.feedback && <p className="review-text">&ldquo;{r.feedback}&rdquo;</p>}
                                    <div className="review-author">
                                        <span className="user-avatar user-avatar--review">{r.customer_name?.[0]?.toUpperCase()}</span>
                                        <div>
                                            <div className="review-author__name">{r.customer_name}</div>
                                            <div className="review-author__date">{r.created_at}</div>
                                        </div>
                                    </div>
                                </motion.article>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            <section className="section section--warm-bg section--warm-bg--subtle">
                <div className="section--warm-bg__layer" aria-hidden="true" />
                <div className="container section--warm-bg__content">
                    <motion.div className="cta-banner" initial="hidden" whileInView="visible" viewport={{ once: true }} variants={fadeUp}>
                        <h2>Your Next Meal Awaits</h2>
                        <p>Join 50,000+ happy customers. Order in seconds, enjoy in minutes.</p>
                        <Link to="/menu"><Button variant="secondary" size="lg">Start Ordering</Button></Link>
                    </motion.div>
                </div>
            </section>
        </>
    );
}
