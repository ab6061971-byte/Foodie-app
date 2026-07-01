import { motion } from 'framer-motion';
import { Heart, Star, Plus } from 'lucide-react';
import { useFavorites } from '../context/FavoritesContext';
import Badge from './ui/Badge';
import Button from './ui/Button';

export default function ProductCard({ item, index = 0, onSelect, onAdd }) {
    const { isFavorite, toggleFavorite } = useFavorites();
    const rating = (4.2 + (item.id % 8) * 0.1).toFixed(1);
    const hasDiscount = item.id % 3 === 0;
    const discountPct = 15;

    return (
        <motion.article
            className="product-card"
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: index * 0.04, duration: 0.4 }}
            whileHover={{ y: -6 }}
            onClick={() => onSelect?.(item)}
        >
            <div className="product-card__media">
                <img src={item.img} alt={item.name} loading="lazy" />
                <div className="product-card__badges">
                    <Badge variant="rating"><Star size={12} fill="currentColor" /> {rating}</Badge>
                    {hasDiscount && <Badge variant="discount">-{discountPct}%</Badge>}
                </div>
                <button
                    type="button"
                    className={`product-card__fav ${isFavorite(item.id) ? 'active' : ''}`}
                    onClick={(e) => { e.stopPropagation(); toggleFavorite(item.id); }}
                    aria-label={isFavorite(item.id) ? 'Remove from favorites' : 'Add to favorites'}
                >
                    <Heart size={18} fill={isFavorite(item.id) ? 'currentColor' : 'none'} />
                </button>
                <Badge variant="category" className="product-card__category">{item.cuisine}</Badge>
            </div>
            <div className="product-card__body">
                <h3 className="product-card__title">{item.name}</h3>
                <p className="product-card__desc">{item.desc}</p>
                <div className="product-card__footer">
                    <div className="product-card__price">
                        {hasDiscount && (
                            <span className="product-card__price-old">Rs {Math.round(item.price * 1.15).toLocaleString()}</span>
                        )}
                        <span className="product-card__price-current">Rs {item.price.toLocaleString()}</span>
                    </div>
                    <Button
                        variant="primary"
                        size="sm"
                        icon={Plus}
                        onClick={(e) => { e.stopPropagation(); onAdd?.(item); }}
                        aria-label={`Add ${item.name} to cart`}
                    >
                        Add
                    </Button>
                </div>
            </div>
        </motion.article>
    );
}

export function CategoryCard({ category, index = 0 }) {
    const Icon = category.icon;
    return (
        <motion.div
            className="category-card"
            custom={index}
            initial={{ opacity: 0, y: 24 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ delay: index * 0.06 }}
            whileHover={{ scale: 1.03, y: -4 }}
        >
            <div className="category-card__img-wrap">
                <img src={category.img} alt={category.name} loading="lazy" />
                <div className="category-card__overlay" />
                <div className="category-card__icon" aria-hidden="true">
                    <Icon size={22} />
                </div>
            </div>
            <div className="category-card__body">
                <Badge variant="soft">{category.tag}</Badge>
                <h3>{category.name}</h3>
                <p>{category.desc}</p>
            </div>
        </motion.div>
    );
}
