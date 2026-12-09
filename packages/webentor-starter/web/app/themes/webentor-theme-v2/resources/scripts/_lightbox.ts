import lightGallery from 'lightgallery';
import { LightGallerySettings } from 'lightgallery/lg-settings';
import { LightGallery } from 'lightgallery/lightgallery';

/**
 * Initialize LightGallery lightbox.
 *
 * Default usage:
 * new Lightbox();
 *
 * With custom container selector:
 * new Lightbox('.custom-lightbox');
 *
 * With both custom selector and options:
 * new Lightbox('.custom-lightbox', { speed: 300, download: false });
 */
class Lightbox {
  private defaultOptions: LightGallerySettings = {
    speed: 500,
    selector: 'this',
  };

  constructor(
    private containerSelector: string = '.lightgallery',
    private options: LightGallerySettings = {},
  ) {
    this.options = { ...this.defaultOptions, ...options };
    this.init();
  }

  private init(): void {
    document.addEventListener('DOMContentLoaded', () => {
      const lightboxes = document.querySelectorAll<HTMLElement>(
        this.containerSelector,
      );
      if (lightboxes.length > 0) {
        lightboxes.forEach((element) => {
          sanitizeSlides(lightGallery(element, this.options));
        });
      }
    });
  }
}

const escapeHtml = (value: string): string =>
  value.replace(/[&<>"']/g, (char) => `&#${char.charCodeAt(0)};`);

// src also becomes the download link's href (via setAttribute): allow only http(s) and
// URL-encode the quote rather than entity-escaping, which would break URLs with `&`
const safeUrl = (value = ''): string => {
  try {
    const { protocol } = new URL(value, window.location.href);
    return ['http:', 'https:'].includes(protocol)
      ? value.replace(/"/g, '%22')
      : '';
  } catch {
    return '';
  }
};

/**
 * lightGallery builds each slide by string-concatenating its parsed item into HTML: `src`,
 * `alt` and `srcset` into attributes, the caption (`data-sub-html`, link `title` or img `alt`)
 * as markup, plus `data-iframe` / `data-sub-html-url` remote content. Editors without
 * unfiltered_html control all of these, so keep only an allowlisted, escaped slide model.
 */
function sanitizeSlides(gallery: LightGallery): void {
  gallery.galleryItems = gallery.galleryItems.map((slide) => ({
    src: safeUrl(slide.src),
    thumb: safeUrl(slide.thumb),
    alt: escapeHtml(slide.alt ?? ''),
    // Always text: a leading `.`/`#` is encoded so lightGallery doesn't treat it as a selector
    // and copy another element's HTML
    subHtml: escapeHtml(slide.subHtml ?? '').replace(
      /^[.#]/,
      (char) => `&#${char.charCodeAt(0)};`,
    ),
    // data-download-url="false" hides the download button; a URL falls back to src
    ...(String(slide.downloadUrl) === 'false' ? { downloadUrl: false } : {}),
  }));
}

export default Lightbox;
