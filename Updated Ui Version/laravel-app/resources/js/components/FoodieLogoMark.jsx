export default function FoodieLogoMark({ size = 48, className = '' }) {
    const id = `foodie-logo-grad-${size}`;
    return (
        <svg
            className={`foodie-logo-mark ${className}`.trim()}
            width={size}
            height={size}
            viewBox="0 0 48 48"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <defs>
                <linearGradient id={id} x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                    <stop stopColor="#E53935" />
                    <stop offset="0.55" stopColor="#FF6B35" />
                    <stop offset="1" stopColor="#FFC107" />
                </linearGradient>
            </defs>
            <rect x="2" y="2" width="44" height="44" rx="13" fill={`url(#${id})`} />
            <rect x="2" y="2" width="44" height="44" rx="13" stroke="rgba(255,255,255,0.35)" strokeWidth="1" />
            {/* Cloche — premium dining mark */}
            <path
                d="M24 11c-7 0-11 4.5-11 8.5 0 2 1 3.5 2.5 4.5h17c1.5-1 2.5-2.5 2.5-4.5C35 15.5 31 11 24 11z"
                fill="rgba(255,255,255,0.95)"
            />
            <ellipse cx="24" cy="33" rx="13" ry="3.5" fill="rgba(255,255,255,0.9)" />
            <path d="M11 33h26" stroke="#fff" strokeWidth="2.5" strokeLinecap="round" />
            <circle cx="34" cy="14" r="3" fill="#FFC107" stroke="#fff" strokeWidth="1.5" />
        </svg>
    );
}
