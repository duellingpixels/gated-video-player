import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './App';
import './index.css';

/**
 * Mount gated video players within a container (or the whole document).
 * Skips elements that have already been initialized.
 */
function initGatedVideos(scope: HTMLElement | Document = document) {
  const roots = scope.querySelectorAll<HTMLDivElement>('[data-gvp-root]');

  roots.forEach((el) => {
    if (el.dataset.gvpMounted) {
      return;
    }
    el.dataset.gvpMounted = '1';

    const props = {
      url: el.dataset.gvpUrl || '',
      title: el.dataset.gvpTitle || '',
      description: el.dataset.gvpDescription || '',
      buttonText: el.dataset.gvpButton || '',
      poster: el.dataset.gvpPoster || '',
    };

    createRoot(el).render(
      <React.StrictMode>
        <App {...props} />
      </React.StrictMode>
    );
  });
}

// Expose globally so popups and other dynamic containers can re-init
(window as any).gvpInit = initGatedVideos;

document.addEventListener('DOMContentLoaded', () => initGatedVideos());
