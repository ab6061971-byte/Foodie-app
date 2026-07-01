export default function Skeleton({ className = '', style = {} }) {
    return <div className={`skeleton ${className}`} style={style} aria-hidden="true" />;
}

export function ProductCardSkeleton() {
    return (
        <div className="product-card product-card--skeleton">
            <Skeleton className="skeleton-img" />
            <div className="product-card__body">
                <Skeleton style={{ height: 20, width: '70%', marginBottom: 8 }} />
                <Skeleton style={{ height: 14, width: '100%', marginBottom: 16 }} />
                <Skeleton style={{ height: 14, width: '40%' }} />
            </div>
        </div>
    );
}

export function MenuPageSkeleton() {
    return (
        <div className="product-grid">
            {Array.from({ length: 8 }).map((_, i) => <ProductCardSkeleton key={i} />)}
        </div>
    );
}
