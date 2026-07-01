import { createContext, useContext, useEffect, useState, useCallback } from 'react';

const FAV_KEY = 'foodie_favorites';
const FavoritesContext = createContext(null);

function readFavs() {
    try { return JSON.parse(localStorage.getItem(FAV_KEY)) || []; } catch { return []; }
}

export function FavoritesProvider({ children }) {
    const [favorites, setFavorites] = useState(readFavs);

    useEffect(() => {
        const sync = () => setFavorites(readFavs());
        window.addEventListener('storage', sync);
        window.addEventListener('favorites-changed', sync);
        return () => {
            window.removeEventListener('storage', sync);
            window.removeEventListener('favorites-changed', sync);
        };
    }, []);

    const toggleFavorite = useCallback((id) => {
        setFavorites((prev) => {
            const next = prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id];
            localStorage.setItem(FAV_KEY, JSON.stringify(next));
            window.dispatchEvent(new Event('favorites-changed'));
            return next;
        });
    }, []);

    const isFavorite = useCallback((id) => favorites.includes(id), [favorites]);

    return (
        <FavoritesContext.Provider value={{ favorites, toggleFavorite, isFavorite }}>
            {children}
        </FavoritesContext.Provider>
    );
}

export function useFavorites() {
    const ctx = useContext(FavoritesContext);
    if (!ctx) throw new Error('useFavorites requires FavoritesProvider');
    return ctx;
}
