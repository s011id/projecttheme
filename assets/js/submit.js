/**
 * Client-side artwork critique submission workflow (/submit/).
 * Supports click-to-browse, drag-and-drop image preview, inline accessible
 * validation (zero browser alert dialogs), and a museum confirmation view.
 */

const MAX_FILE_BYTES = 15 * 1024 * 1024;
const ALLOWED_EXT_RE = /\.(jpe?g|png|webp|gif|avif)$/i;
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const STORAGE_KEY = 'ratelier_last_submission_v1';

function buildCompressedDataUrl(file, fallbackImg) {
  return new Promise((resolve) => {
    const drawImageToDataUrl = (img) => {
      try {
        const maxEdge = 1600;
        const w = img.naturalWidth || img.width || 0;
        const h = img.naturalHeight || img.height || 0;
        if (!w || !h) {
          resolve('');
          return;
        }
        const scale = Math.min(1, maxEdge / Math.max(w, h));
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(w * scale));
        canvas.height = Math.max(1, Math.round(h * scale));
        const ctx = canvas.getContext('2d');
        if (!ctx) {
          resolve('');
          return;
        }
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        resolve(canvas.toDataURL('image/jpeg', 0.88));
      } catch (err) {
        resolve('');
      }
    };

    if (fallbackImg && fallbackImg.complete && fallbackImg.naturalWidth > 0) {
      drawImageToDataUrl(fallbackImg);
      return;
    }

    const reader = new FileReader();
    reader.onload = () => {
      const tmp = new Image();
      tmp.onload = () => drawImageToDataUrl(tmp);
      tmp.onerror = () => resolve(typeof reader.result === 'string' ? reader.result : '');
      tmp.src = typeof reader.result === 'string' ? reader.result : '';
    };
    reader.onerror = () => resolve('');
    reader.readAsDataURL(file);
  });
}

function initSubmittedPage() {
  const view = document.getElementById('ratelier-submitted-view');
  if (!view) {
    return;
  }

  const imgEl = document.getElementById('submitted-preview-image');
  const dateEl = document.getElementById('submitted-date');
  const titleEl = document.getElementById('submitted-artwork-title');
  const artistEl = document.getElementById('submitted-artist-name');
  const tagRowEl = document.getElementById('submitted-tag-row');
  const tagEl = document.getElementById('submitted-artwork-tag');
  const descEl = document.getElementById('submitted-artwork-description');
  const resetLink = document.getElementById('submitted-reset-link');

  try {
    const raw = window.sessionStorage.getItem(STORAGE_KEY);
    if (raw) {
      const data = JSON.parse(raw);
      if (data && typeof data === 'object') {
        if (imgEl && data.imageDataUrl) {
          imgEl.src = data.imageDataUrl;
          imgEl.alt = data.artworkTitle || 'Submitted artwork';
        }
        if (dateEl && data.submittedDate) {
          dateEl.textContent = data.submittedDate;
        }
        if (titleEl && data.artworkTitle) {
          titleEl.textContent = data.artworkTitle;
        }
        if (artistEl && data.artistName) {
          artistEl.textContent = data.artistName;
        }
        if (tagRowEl && tagEl) {
          if (data.artworkTag) {
            tagEl.textContent = data.artworkTag;
            tagRowEl.hidden = false;
          } else {
            tagEl.textContent = '';
            tagRowEl.hidden = true;
          }
        }
        if (descEl) {
          if (data.artworkDescription) {
            descEl.textContent = data.artworkDescription;
            descEl.hidden = false;
          } else {
            descEl.textContent = '';
            descEl.hidden = true;
          }
        }
      }
    }
  } catch (err) {
    // Keep WordPress-editable default fallback content intact
  }

  if (resetLink) {
    resetLink.addEventListener('click', () => {
      try {
        window.sessionStorage.removeItem(STORAGE_KEY);
      } catch (err) {
        // Ignore storage errors
      }
    });
  }
}

function initSubmitPage() {
  initSubmittedPage();

  const form = document.getElementById('ratelier-submit-form');
  if (!form) {
    return;
  }

  const stage = document.getElementById('ratelier-submit-stage');
  const confirmation = document.getElementById('ratelier-submit-confirmation');

  const fileInput = document.getElementById('submit-artwork-file');
  const dropzone = document.getElementById('submit-dropzone');
  const uploadTrigger = document.getElementById('submit-upload-trigger');
  const previewPanel = document.getElementById('submit-preview-panel');
  const previewImage = document.getElementById('submit-preview-image');
  const previewFilename = document.getElementById('submit-preview-filename');
  const changeImageBtn = document.getElementById('submit-change-image');
  const uploadError = document.getElementById('submit-upload-error');

  const nameInput = document.getElementById('submit-name');
  const emailInput = document.getElementById('submit-email');
  const titleInput = document.getElementById('submit-title');
  const descriptionInput = document.getElementById('submit-description');
  const tagSelect = document.getElementById('submit-tag');

  const nameError = document.getElementById('submit-name-error');
  const emailError = document.getElementById('submit-email-error');
  const titleError = document.getElementById('submit-title-error');

  const confirmImage = document.getElementById('confirm-preview-image');
  const confirmDate = document.getElementById('confirm-submitted-date');
  const confirmTitle = document.getElementById('confirm-artwork-title');
  const confirmArtistName = document.getElementById('confirm-artist-name');
  const confirmTagRow = document.getElementById('confirm-tag-row');
  const confirmArtworkTag = document.getElementById('confirm-artwork-tag');
  const confirmDescription = document.getElementById('confirm-artwork-description');
  const resetBtn = document.getElementById('submit-reset-btn');

  let selectedFile = null;
  let previewUrl = '';
  let dragDepth = 0;

  function revokePreviewUrl() {
    if (previewUrl) {
      URL.revokeObjectURL(previewUrl);
      previewUrl = '';
    }
  }

  function setError(errorEl, controlEl, message) {
    if (!errorEl) return;
    if (message) {
      errorEl.textContent = message;
      errorEl.hidden = false;
      if (controlEl) {
        if (controlEl === dropzone) {
          dropzone.classList.add('is-invalid');
        } else {
          controlEl.setAttribute('aria-invalid', 'true');
        }
      }
    } else {
      errorEl.textContent = '';
      errorEl.hidden = true;
      if (controlEl) {
        if (controlEl === dropzone) {
          dropzone.classList.remove('is-invalid');
        } else {
          controlEl.removeAttribute('aria-invalid');
        }
      }
    }
  }

  function clearPreview() {
    revokePreviewUrl();
    selectedFile = null;
    if (fileInput) {
      fileInput.value = '';
    }
    if (previewImage) {
      previewImage.removeAttribute('src');
    }
    if (previewFilename) {
      previewFilename.textContent = '';
    }
    if (dropzone) {
      dropzone.setAttribute('data-state', 'empty');
    }
    if (uploadTrigger) {
      uploadTrigger.hidden = false;
    }
    if (previewPanel) {
      previewPanel.hidden = true;
    }
  }

  function handleFile(file) {
    if (!file) {
      return;
    }

    const isImageMime = typeof file.type === 'string' && file.type.startsWith('image/');
    const isImageExt = typeof file.name === 'string' && ALLOWED_EXT_RE.test(file.name);

    if (!isImageMime && !isImageExt) {
      setError(uploadError, dropzone, 'Please select a valid image file (JPG, PNG, or WebP).');
      return;
    }

    if (file.size > MAX_FILE_BYTES) {
      setError(uploadError, dropzone, 'Image exceeds the 15 MB limit. Please choose a smaller file.');
      return;
    }

    setError(uploadError, dropzone, '');
    revokePreviewUrl();
    selectedFile = file;
    previewUrl = URL.createObjectURL(file);

    if (previewImage) {
      previewImage.src = previewUrl;
      previewImage.alt = `Preview of ${file.name}`;
    }
    if (previewFilename) {
      previewFilename.textContent = file.name;
    }
    if (dropzone) {
      dropzone.setAttribute('data-state', 'preview');
    }
    if (uploadTrigger) {
      uploadTrigger.hidden = true;
    }
    if (previewPanel) {
      previewPanel.hidden = false;
    }
  }

  if (uploadTrigger && fileInput) {
    uploadTrigger.addEventListener('click', () => {
      fileInput.click();
    });
  }

  if (changeImageBtn && fileInput) {
    changeImageBtn.addEventListener('click', () => {
      fileInput.click();
    });
  }

  if (fileInput) {
    fileInput.addEventListener('change', () => {
      const file = fileInput.files && fileInput.files[0];
      if (file) {
        handleFile(file);
      }
    });
  }

  if (dropzone) {
    dropzone.addEventListener('dragenter', (event) => {
      event.preventDefault();
      event.stopPropagation();
      dragDepth += 1;
      dropzone.classList.add('is-dragover');
    });

    dropzone.addEventListener('dragover', (event) => {
      event.preventDefault();
      event.stopPropagation();
      if (event.dataTransfer) {
        event.dataTransfer.dropEffect = 'copy';
      }
      dropzone.classList.add('is-dragover');
    });

    dropzone.addEventListener('dragleave', (event) => {
      event.preventDefault();
      event.stopPropagation();
      dragDepth = Math.max(0, dragDepth - 1);
      if (dragDepth === 0) {
        dropzone.classList.remove('is-dragover');
      }
    });

    dropzone.addEventListener('drop', (event) => {
      event.preventDefault();
      event.stopPropagation();
      dragDepth = 0;
      dropzone.classList.remove('is-dragover');

      const files = event.dataTransfer && event.dataTransfer.files;
      if (files && files.length > 0) {
        handleFile(files[0]);
      }
    });
  }

  if (nameInput) {
    nameInput.addEventListener('input', () => {
      if (nameInput.value.trim()) {
        setError(nameError, nameInput, '');
      }
    });
  }

  if (emailInput) {
    emailInput.addEventListener('input', () => {
      if (EMAIL_RE.test(emailInput.value.trim())) {
        setError(emailError, emailInput, '');
      }
    });
  }

  if (titleInput) {
    titleInput.addEventListener('input', () => {
      if (titleInput.value.trim()) {
        setError(titleError, titleInput, '');
      }
    });
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();

    const artistName = nameInput ? nameInput.value.trim() : '';
    const artistEmail = emailInput ? emailInput.value.trim() : '';
    const artworkTitle = titleInput ? titleInput.value.trim() : '';
    const artworkDescription = descriptionInput ? descriptionInput.value.trim() : '';
    const artworkTag = tagSelect ? tagSelect.value.trim() : '';

    let firstInvalidFocus = null;

    if (!selectedFile || !previewUrl) {
      setError(uploadError, dropzone, 'Please upload an image of your artwork.');
      if (!firstInvalidFocus && uploadTrigger) {
        firstInvalidFocus = uploadTrigger;
      }
    } else {
      setError(uploadError, dropzone, '');
    }

    if (!artistName) {
      setError(nameError, nameInput, 'Please enter your name.');
      if (!firstInvalidFocus && nameInput) {
        firstInvalidFocus = nameInput;
      }
    } else {
      setError(nameError, nameInput, '');
    }

    if (!artistEmail) {
      setError(emailError, emailInput, 'Please enter your email address.');
      if (!firstInvalidFocus && emailInput) {
        firstInvalidFocus = emailInput;
      }
    } else if (!EMAIL_RE.test(artistEmail)) {
      setError(emailError, emailInput, 'Please enter a valid email address.');
      if (!firstInvalidFocus && emailInput) {
        firstInvalidFocus = emailInput;
      }
    } else {
      setError(emailError, emailInput, '');
    }

    if (!artworkTitle) {
      setError(titleError, titleInput, 'Please enter a title for your artwork.');
      if (!firstInvalidFocus && titleInput) {
        firstInvalidFocus = titleInput;
      }
    } else {
      setError(titleError, titleInput, '');
    }

    if (firstInvalidFocus) {
      firstInvalidFocus.focus();
      return;
    }

    const now = new Date();
    const dd = String(now.getDate()).padStart(2, '0');
    const mm = String(now.getMonth() + 1).padStart(2, '0');
    const yyyy = String(now.getFullYear());
    const submittedDate = `${dd}.${mm}.${yyyy}`;
    const excerpt =
      artworkDescription && artworkDescription.length > 340
        ? `${artworkDescription.slice(0, 337).trimEnd()}...`
        : artworkDescription;

    const submittedUrl = form.getAttribute('data-submitted-url');
    if (submittedUrl) {
      buildCompressedDataUrl(selectedFile, previewImage).then((imageDataUrl) => {
        try {
          window.sessionStorage.setItem(
            STORAGE_KEY,
            JSON.stringify({
              imageDataUrl,
              artistName,
              artworkTitle,
              artworkTag,
              artworkDescription: excerpt,
              submittedDate,
            })
          );
        } catch (err) {
          // If storage quota is unavailable, fall through to /submitted/
        }
        window.location.href = submittedUrl;
      });
      return;
    }

    if (confirmImage) {
      confirmImage.src = previewUrl;
      confirmImage.alt = artworkTitle;
    }
    if (confirmDate) {
      confirmDate.textContent = submittedDate;
    }
    if (confirmTitle) {
      confirmTitle.textContent = artworkTitle;
    }
    if (confirmArtistName) {
      confirmArtistName.textContent = artistName;
    }
    if (confirmTagRow && confirmArtworkTag) {
      if (artworkTag) {
        confirmArtworkTag.textContent = artworkTag;
        confirmTagRow.hidden = false;
      } else {
        confirmArtworkTag.textContent = '';
        confirmTagRow.hidden = true;
      }
    }
    if (confirmDescription) {
      if (excerpt) {
        confirmDescription.textContent = excerpt;
        confirmDescription.hidden = false;
      } else {
        confirmDescription.textContent = '';
        confirmDescription.hidden = true;
      }
    }

    if (stage) {
      stage.hidden = true;
    }
    if (confirmation) {
      confirmation.hidden = false;
      confirmation.focus({ preventScroll: true });
      if (typeof confirmation.scrollIntoView === 'function') {
        const reducedMotion =
          typeof window.matchMedia === 'function' &&
          window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        confirmation.scrollIntoView({
          behavior: reducedMotion ? 'auto' : 'smooth',
          block: 'start',
        });
      }
    }
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      form.reset();
      clearPreview();
      setError(uploadError, dropzone, '');
      setError(nameError, nameInput, '');
      setError(emailError, emailInput, '');
      setError(titleError, titleInput, '');

      if (confirmImage) {
        confirmImage.removeAttribute('src');
        confirmImage.alt = '';
      }
      if (confirmDate) {
        confirmDate.textContent = '';
      }
      if (confirmArtistName) {
        confirmArtistName.textContent = '';
      }
      if (confirmArtworkTag) {
        confirmArtworkTag.textContent = '';
      }
      if (confirmTagRow) {
        confirmTagRow.hidden = false;
      }
      if (confirmation) {
        confirmation.hidden = true;
      }
      if (stage) {
        stage.hidden = false;
      }
      if (uploadTrigger) {
        uploadTrigger.focus();
      }
    });
  }

  window.addEventListener('pagehide', revokePreviewUrl);
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initSubmitPage);
} else {
  initSubmitPage();
}
