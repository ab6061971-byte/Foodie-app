import { useMemo } from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { ArrowRight } from 'lucide-react';
import ProductCard from './ProductCard';
import Button from './ui/Button';
import { ProductCardSkeleton } from './ui/Skeleton';
import { useMenu } from '../context/MenuContext';
import { TRENDING_BG_IMAGE } from '../constants/brand';

export default function FeaturedMenu({ onAdd }) {
    const { items: allItems, loading } = useMenu();
    const items = useMemo(() => allItems.slice(0, 4), [allItems]);

    if (!loading && items.length === 0) return null;

    return (
        <section
            className="section trending-section"
            style={{ '--trending-bg': `url('${TRENDING_BG_IMAGE}')` }}
        >
            <div className="trending-section__bg" aria-hidden="true" />
            <div className="container trending-section__content">
                <div className="section-row-header">
                    <div>
                        <span className="page-eyebrow trending-section__eyebrow">Chef&apos;s Picks</span>
                        <h2 className="page-title trending-section__title">Trending Now</h2>
                    </div>
                    <Link to="/menu"><Button variant="secondary" size="sm" icon={ArrowRight}>View All</Button></Link>
                </div>
                {loading && items.length === 0 ? (
                    <div className="product-grid">{Array.from({ length: 4 }).map((_, i) => <ProductCardSkeleton key={i} />)}</div>
                ) : (
                    <div className="product-grid trending-section__grid">
                        {items.map((item, i) => (
                            <ProductCard key={item.id} item={item} index={i} onAdd={onAdd} />
                        ))}
                    </div>
                )}
            </div>
        </section>
    );
}
