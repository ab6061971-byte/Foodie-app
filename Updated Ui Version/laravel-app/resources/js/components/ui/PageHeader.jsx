export default function PageHeader({ eyebrow, title, subtitle, align = 'center' }) {
    return (
        <header className={`page-header page-header--${align}`}>
            {eyebrow && <span className="page-eyebrow">{eyebrow}</span>}
            <h1 className="page-title">{title}</h1>
            {subtitle && <p className="page-subtitle">{subtitle}</p>}
        </header>
    );
}
