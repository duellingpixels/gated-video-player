export interface GvpConfig {
  ajaxUrl: string;
  nonce: string;
  buttonText: string;
  gateHeading: string;
  accentColor: string;
  cookieDuration: number;
  successMessage: string;
}

export interface VideoProps {
  url: string;
  title: string;
  description: string;
  buttonText: string;
  poster: string;
}

declare global {
  interface Window {
    gvpData: GvpConfig;
  }
}
