import { useState, type FormEvent } from 'react';

interface GateOverlayProps {
  url: string;
  title: string;
  description: string;
  buttonText: string;
  poster: string;
  accentColor: string;
  onSuccess: (email: string) => void;
}

function getYouTubeThumbnail(url: string): string | null {
  const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([a-zA-Z0-9_-]{11})/);
  return match ? `https://img.youtube.com/vi/${match[1]}/maxresdefault.jpg` : null;
}

export default function GateOverlay({
  url,
  title,
  description,
  buttonText,
  poster,
  accentColor,
  onSuccess,
}: GateOverlayProps) {
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const thumbnailUrl = poster || getYouTubeThumbnail(url);

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      const config = window.gvpData;
      const form = new FormData();
      form.append('action', 'gvp_optin');
      form.append('_ajax_nonce', config.nonce);
      form.append('name', name.trim());
      form.append('email', email.trim());
      form.append('video_url', url);
      form.append('video_title', title);

      const res = await fetch(config.ajaxUrl, { method: 'POST', body: form });
      const data = await res.json();

      if (data.success) {
        onSuccess(email.trim());
      } else {
        setError(data.data?.message || 'Something went wrong. Please try again.');
      }
    } catch {
      setError('Network error. Please try again.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="relative w-full rounded-lg overflow-hidden bg-gray-900" style={{ aspectRatio: '16/9' }}>
      {thumbnailUrl && (
        <img
          src={thumbnailUrl}
          alt={title || 'Video thumbnail'}
          className="absolute inset-0 w-full h-full object-cover"
        />
      )}

      <div className="absolute inset-0 bg-black/70 flex items-center justify-center p-4 sm:p-8">
        <div className="w-full max-w-md text-center text-white">
          {title && (
            <h3 className="text-xl sm:text-2xl font-bold mb-2">{title}</h3>
          )}
          {description && (
            <p className="text-sm sm:text-base text-gray-300 mb-6">{description}</p>
          )}

          <form onSubmit={handleSubmit} className="space-y-3">
            <input
              type="text"
              placeholder="Your name"
              value={name}
              onChange={(e) => setName(e.target.value)}
              required
              aria-label="Your name"
              className="w-full px-4 py-3 rounded-md bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-0"
              style={{ '--tw-ring-color': accentColor } as React.CSSProperties}
            />
            <input
              type="email"
              placeholder="Your email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
              aria-label="Your email"
              className="w-full px-4 py-3 rounded-md bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-0"
              style={{ '--tw-ring-color': accentColor } as React.CSSProperties}
            />

            {error && (
              <p className="text-red-400 text-sm" role="alert">{error}</p>
            )}

            <button
              type="submit"
              disabled={loading}
              className="wp-block-button bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg is-style-outline is-style-outline--1 w-full font-semibold text-white disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {loading ? 'Please wait...' : buttonText}
            </button>
          </form>
        </div>
      </div>
    </div>
  );
}
