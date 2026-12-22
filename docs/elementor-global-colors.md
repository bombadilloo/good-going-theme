# Elementor global colours → theme colour scale

Paste this into **Elementor → Site Settings → Custom CSS** (inside the `:root` rule shown) so Elementor's
global colours follow the theme's colour scale, which is generated from the three Customizer colours.
The IDs (`aa0f4e7` …) belong to the base site's Elementor kit; they travel with every clone.

```css
:root {
  /*PRIMARY*/
  --e-global-color-aa0f4e7: var(--primary-25) !important;
  --e-global-color-df53f24: var(--primary-50) !important;
  --e-global-color-f301d89: var(--primary-100) !important;
  --e-global-color-cc9fb4b: var(--primary-200) !important;
  --e-global-color-08637e8: var(--primary-300) !important;
  --e-global-color-dfa43ba: var(--primary-400) !important;
  --e-global-color-primary: var(--primary-500) !important;
  --e-global-color-9479254: var(--primary-600) !important;
  --e-global-color-9847797: var(--primary-700) !important;
  --e-global-color-b08dfe2: var(--primary-800) !important;
  --e-global-color-e083a47: var(--primary-900) !important;
  /*SECONDARY*/
  --e-global-color-4ac342d: var(--secondary-25) !important;
  --e-global-color-5c31231: var(--secondary-50) !important;
  --e-global-color-b0a312d: var(--secondary-100) !important;
  --e-global-color-f672ef6: var(--secondary-200) !important;
  --e-global-color-e61e099: var(--secondary-300) !important;
  --e-global-color-d01d007: var(--secondary-400) !important;
  --e-global-color-accent: var(--secondary-500) !important;
  --e-global-color-4314dda: var(--secondary-600) !important;
  --e-global-color-da538e8: var(--secondary-700) !important;
  --e-global-color-29972b2: var(--secondary-800) !important;
  --e-global-color-a8b8870: var(--secondary-900) !important;
  /*GRAYSCALE*/
  --e-global-color-c8f505f: var(--grayscale-25) !important;
  --e-global-color-de45d6c: var(--grayscale-50) !important;
  --e-global-color-228d9f0: var(--grayscale-100) !important;
  --e-global-color-9a30de3: var(--grayscale-200) !important;
  --e-global-color-1a59b98: var(--grayscale-300) !important;
  --e-global-color-814db73: var(--grayscale-400) !important;
  --e-global-color-2bc1610: var(--grayscale-500) !important;
  --e-global-color-43128ca: var(--grayscale-600) !important;
  --e-global-color-7540803: var(--grayscale-700) !important;
  --e-global-color-3e28b4d: var(--grayscale-800) !important;
  --e-global-color-6990693: var(--grayscale-900) !important;
  --e-global-typography-text-font-family: var(--text-font) !important;
  --e-global-color-text: var(--text-default) !important;
}
```
