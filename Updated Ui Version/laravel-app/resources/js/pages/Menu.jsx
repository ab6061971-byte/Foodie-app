import { useEffect, useState, useMemo } from 'react';
import { useSearchParams } from 'react-router-dom';
import { motion, AnimatePresence } from 'framer-motion';
import { Search, X, Plus, Star, SlidersHorizontal, ArrowUpDown } from 'lucide-react';
import { useCart } from '../context/CartContext';
import { useMenu } from '../context/MenuContext';
import ProductCard from '../components/ProductCard';
import PageHeader from '../components/ui/PageHeader';
import Button from '../components/ui/Button';
import Badge from '../components/ui/Badge';
import { MenuPageSkeleton } from '../components/ui/Skeleton';
import { MENU_BG_IMAGE, MENU_BG_FALLBACK } from '../constants/brand';

const CATEGORIES = ['all', 'italian', 'chinese', 'mexican', 'pakistani', 'american', 'arabian', 'thai', 'japanese', 'turkish'];

const CATEGORY_LABELS = {
    all: 'All Items', italian: 'Italian', chinese: 'Chinese', mexican: 'Mexican',
    pakistani: 'Pakistani', american: 'American', arabian: 'Arabian',
    thai: 'Thai', japanese: 'Japanese', turkish: 'Turkish',
};

const SORT_OPTIONS = [
    { value: 'default', label: 'Recommended' },
    { value: 'price-asc', label: 'Price: Low to High' },
    { value: 'price-desc', label: 'Price: High to Low' },
    { value: 'name', label: 'Name A–Z' },
];

export default function Menu() {
    const { items, loading } = useMenu();
    const [searchParams] = useSearchParams();
    const [search, setSearch] = useState(searchParams.get('q') || '');
    const [category, setCategory] = useState('all');
    const [sort, setSort] = useState('default');
    const [selected, setSelected] = useState(null);
    const { addItem } = useCart();

    useEffect(() => {
        const q = searchParams.get('q');
        if (q) setSearch(q);
    }, [searchParams]);

    const filtered = useMemo(() => {
        let result = items.filter((item) => {
            const matchSearch = item.name.toLowerCase().includes(search.toLowerCase());
            const matchCat = category === 'all' || item.cuisine === category;
            return matchSearch && matchCat;
        });

        switch (sort) {
            case 'price-asc': result = [...result].sort((a, b) => a.price - b.price); break;
            case 'price-desc': result = [...result].sort((a, b) => b.price - a.price); break;
            case 'name': result = [...result].sort((a, b) => a.name.localeCompare(b.name)); break;
            default: break;
        }
        return result;
    }, [items, search, category, sort]);

    const handleAdd = (item) => {
        addItem(item);
        setSelected(null);
    };

    return (
        <div
            className="section menu-page"
            style={{ '--menu-bg': `url('${MENU_BG_IMAGE}'), url('${MENU_BG_FALLBACK}')` }}
        >
            <div className="menu-page__bg" aria-hidden="true" />
            <div className="container menu-page__content">
                <PageHeader eyebrow="Our Menu" title="Discover Delicious" subtitle={`${filtered.length} dishes available`} />

                <div className="menu-toolbar">
                    <div className="search-bar">
                        <Search size={20} aria-hidden="true" />
                        <input type="search" placeholder="Search dishes..." value={search} onChange={(e) => setSearch(e.target.value)} aria-label="Search menu" />
                    </div>
                    <div className="menu-toolbar__row">
                        <div className="filter-scroll" role="tablist">
                            {CATEGORIES.map((cat) => (
                                <button key={cat} type="button" role="tab" aria-selected={category === cat}
                                    className={`filter-chip${category === cat ? ' active' : ''}`}
                                    onClick={() => setCategory(cat)}>
                                    {CATEGORY_LABELS[cat]}
                                </button>
                            ))}
                        </div>
                        <div className="sort-select-wrap">
                            <ArrowUpDown size={16} aria-hidden="true" />
                            <select className="sort-select" value={sort} onChange={(e) => setSort(e.target.value)} aria-label="Sort menu">
                                {SORT_OPTIONS.map((o) => <option key={o.value} value={o.value}>{o.label}</option>)}
                            </select>
                        </div>
                    </div>
                </div>

                {loading && items.length === 0 ? <MenuPageSkeleton /> : filtered.length === 0 ? (
                    <div className="empty-state">
                        <div className="empty-state__icon"><SlidersHorizontal size={40} /></div>
                        <h2 className="empty-state__title">No dishes found</h2>
                        <p className="empty-state__desc">Try adjusting filters or search terms</p>
                    </div>
                ) : (
                    <div className="product-grid">
                        {filtered.map((item, i) => (
                            <ProductCard key={item.id} item={item} index={i} onSelect={setSelected} onAdd={handleAdd} />
                        ))}
                    </div>
                )}
            </div>

            <AnimatePresence>
                {selected && (
                    <motion.div className="modal-backdrop" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={() => setSelected(null)}>
                        <motion.div className="modal-content" initial={{ scale: 0.92, y: 24 }} animate={{ scale: 1, y: 0 }} exit={{ scale: 0.92, y: 24 }} onClick={(e) => e.stopPropagation()}>
                            <button type="button" className="modal-close" onClick={() => setSelected(null)} aria-label="Close"><X size={18} /></button>
                            <img className="modal-img" src={selected.img} alt={selected.name} />
                            <div className="modal-body">
                                <div style={{ display: 'flex', gap: 8, marginBottom: 12 }}>
                                    <Badge variant="category">{selected.cuisine}</Badge>
                                    <Badge variant="rating"><Star size={12} fill="currentColor" /> {(4.2 + (selected.id % 8) * 0.1).toFixed(1)}</Badge>
                                </div>
                                <h2 className="page-title" style={{ fontSize: '1.5rem', marginBottom: 8 }}>{selected.name}</h2>
                                <p style={{ fontFamily: 'var(--font-display)', fontSize: '1.5rem', fontWeight: 800, color: 'var(--primary)', marginBottom: 16 }}>Rs {selected.price.toLocaleString()}</p>
                                <p style={{ color: 'var(--text-secondary)', lineHeight: 1.7, marginBottom: 24 }}>{selected.desc || 'Crafted with premium ingredients.'}</p>
                                <Button variant="primary" size="lg" icon={Plus} onClick={() => handleAdd(selected)} style={{ width: '100%' }}>Add to Cart</Button>
                            </div>
                        </motion.div>
                    </motion.div>
                )}
            </AnimatePresence>
        </div>
    );
}
