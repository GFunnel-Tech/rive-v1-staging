# Rive Creative website (V1)

Reusable WordPress theme for Rive Creative (`rive-theme/`), plus the staging preview build.

- **Theme:** install `rive-theme/` as a theme (zip the folder, Appearance > Themes > Add > Upload). On first switch it creates the V1 brands (Nike full page, two slots for Ryan's picks, stand-in short pages). Edit brands under **Category winners**; every opening timing, the line under RIVE, the disclosure wording and business details are in **Appearance > Customize > Rive**.
- **Opening version:** Customize > Rive > Opening: general > "Opening version" switches between Full and Simple (the cut-first fallback).
- **Staging:** every push to `main` builds a static copy of the site in a throwaway WordPress and publishes it to GitHub Pages (`.github/workflows/staging.yml`). Staging is noindex; the form is not connected there.
- **Launch:** untick "Staging" in Customize > Rive > Business details, set the booking calendar address and the lead email, add Cloudflare Turnstile to the form.

Rules carried in the build: brand names only, no logos until Ryan clears them in writing; every studied brand carries the disclosure line; the opening's timings are settings, not hard-coded.
