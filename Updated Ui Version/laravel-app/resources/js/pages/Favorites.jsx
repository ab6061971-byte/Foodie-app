import { useMemo } from 'react';
import { Link } from 'react-router-dom';
import { Heart } from 'lucide-react';
import { useFavorites } from '../context/FavoritesContext';
import { useMenu } from '../context/MenuContext';
import ProductCard from '../components/ProductCard';
import { useCart } from '../context/CartContext';
import PageHeader from '../components/ui/PageHeader';
import Button from '../components/ui/Button';
import EmptyState from '../components/ui/EmptyState';
import { MenuPageSkeleton } from '../components/ui/Skeleton';

export default function Favorites() {
    const { favorites } = useFavorites();
    const { items: allItems, loading } = useMenu();
    const { addItem } = useCart();

    const items = useMemo(
        () => allItems.filter((i) => favorites.includes(i.id)),
        [allItems, favorites],
    );

    return (
        <div className="section page-section">
            <div className="container">
                <PageHeader eyebrow="Saved Items" title="Your Favorites" subtitle={`${items.length} saved dish${items.length !== 1 ? 'es' : ''}`} />

                {loading && items.length === 0 ? <MenuPageSkeleton /> : items.length === 0 ? (
                    <EmptyState
                        icon={Heart}
                        title="No favorites yet"
                        description="Tap the heart on any dish to save it here."
                        action={<Link to="/menu"><Button variant="primary" size="lg">Explore Menu</Button></Link>}
                    />
                ) : (
                    <div className="product-grid">
                        {items.map((item, i) => (
                            <ProductCard key={item.id} item={item} index={i} onAdd={addItem} />
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}
