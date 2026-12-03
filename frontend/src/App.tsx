import { useState, useCallback } from 'react';
import type { VideoProps } from './types';
import GateOverlay from './components/GateOverlay';
import VideoPlayer from './components/VideoPlayer';

function getCookie(name: string): string | null {
  const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
  return match ? decodeURIComponent(match[2]) : null;
}

function setCookie(name: string, value: string, days: number) {
  const expires = new Date(Date.now() + days * 864e5).toUTCString();
  document.cookie = `${name}=${encodeURIComponent(value)};expires=${expires};path=/;SameSite=Lax`;
}

function hashString(str: string): string {
  let hash = 0;
  for (let i = 0; i < str.length; i++) {
    const chr = str.charCodeAt(i);
    hash = ((hash << 5) - hash) + chr;
    hash |= 0;
  }
  return Math.abs(hash).toString(36);
}

function getAccessCookieName(url: string): string {
  return `gvp_access_${hashString(url)}`;
}

export default function App({ url, title, description, buttonText, poster }: VideoProps) {
  const config = window.gvpData;
  const cookieName = getAccessCookieName(url);
  const [hasAccess, setHasAccess] = useState(() => !!getCookie(cookieName));
  const [successMsg, setSuccessMsg] = useState('');

  const handleOptInSuccess = useCallback((email: string) => {
    setCookie(cookieName, email, config.cookieDuration);
    setSuccessMsg(config.successMessage);
    setTimeout(() => {
      setSuccessMsg('');
      setHasAccess(true);
    }, 1500);
  }, [cookieName, config.cookieDuration, config.successMessage]);

  if (successMsg) {
    return (
      <div className="flex items-center justify-center bg-gray-900 text-white rounded-lg" style={{ aspectRatio: '16/9' }}>
        <p className="text-xl font-semibold animate-pulse">{successMsg}</p>
      </div>
    );
  }

  if (hasAccess) {
    return <VideoPlayer url={url} />;
  }

  return (
    <GateOverlay
      url={url}
      title={title || config.gateHeading}
      description={description}
      buttonText={buttonText || config.buttonText}
      poster={poster}
      accentColor={config.accentColor}
      onSuccess={handleOptInSuccess}
    />
  );
}
