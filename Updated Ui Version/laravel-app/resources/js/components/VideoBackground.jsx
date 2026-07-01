import { useEffect, useRef } from 'react';

export default function VideoBackground({ src, className = '' }) {
    const videoRef = useRef(null);

    useEffect(() => {
        const video = videoRef.current;
        if (!video) return undefined;

        video.muted = true;
        video.defaultMuted = true;
        video.playsInline = true;
        video.setAttribute('playsinline', '');
        video.setAttribute('webkit-playsinline', '');

        const tryPlay = () => {
            const promise = video.play();
            if (promise !== undefined) {
                promise.catch(() => {
                    video.load();
                    video.play().catch(() => {});
                });
            }
        };

        tryPlay();
        video.addEventListener('canplay', tryPlay, { once: true });

        return () => {
            video.removeEventListener('canplay', tryPlay);
        };
    }, [src]);

    return (
        <div className={`video-bg ${className}`.trim()} aria-hidden="true">
            <video
                ref={videoRef}
                className="video-bg__media"
                src={src}
                autoPlay
                muted
                loop
                playsInline
                preload="auto"
            />
            <div className="video-bg__overlay" />
        </div>
    );
}
