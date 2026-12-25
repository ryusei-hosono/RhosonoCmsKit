export const PADDING_OPTIONS = [
    { id: 'p-0', value: 'p-0', label: 'None (p-0)' },
    { id: 'p-1', value: 'p-1', label: 'Tiny (p-1)' },
    { id: 'p-2', value: 'p-2', label: 'Small (p-2)' },
    { id: 'p-3', value: 'p-3', label: 'Medium (p-3)' },
    { id: 'p-4', value: 'p-4', label: 'Large (p-4)' },
    { id: 'p-5', value: 'p-5', label: 'X-Large (p-5)' },
    {
        id: 'p-2 p-md-4',
        value: 'p-2 p-md-4',
        label: 'Responsive S→L (p-2 p-md-4)',
    },
    {
        id: 'p-3 p-lg-5',
        value: 'p-3 p-lg-5',
        label: 'Responsive M→XL (p-3 p-lg-5)',
    },
];

export const PADDING_Y_OPTIONS = [
    { id: 'inherit', value: '', label: 'Inherit' },
    { id: 'py-0', value: 'py-0', label: 'None (py-0)' },
    { id: 'py-1', value: 'py-1', label: 'Tiny (py-1)' },
    { id: 'py-2', value: 'py-2', label: 'Small (py-2)' },
    { id: 'py-3', value: 'py-3', label: 'Medium (py-3)' },
    { id: 'py-4', value: 'py-4', label: 'Large (py-4)' },
    { id: 'py-5', value: 'py-5', label: 'X-Large (py-5)' },
    {
        id: 'py-3 py-lg-5',
        value: 'py-3 py-lg-5',
        label: 'Responsive M→XL (py-3 py-lg-5)',
    },
];

export const CARD_PADDING_OPTIONS = [
    { id: 'p-0', value: 'p-0', label: 'None (p-0)' },
    { id: 'p-1', value: 'p-1', label: 'Tiny (p-1)' },
    { id: 'p-2', value: 'p-2', label: 'Small (p-2)' },
    { id: 'p-3', value: 'p-3', label: 'Medium (p-3)' },
    { id: 'p-4', value: 'p-4', label: 'Large (p-4)' },
    { id: 'p-5', value: 'p-5', label: 'X-Large (p-5)' },
    {
        id: 'p-2 p-md-4',
        value: 'p-2 p-md-4',
        label: 'Responsive S→L (p-2 p-md-4)',
    },
];

export const GAP_OPTIONS = [
    { id: 'g-0', value: 'g-0', label: 'None (g-0)' },
    { id: 'g-1', value: 'g-1', label: 'Tiny (g-1)' },
    { id: 'g-2', value: 'g-2', label: 'Small (g-2)' },
    { id: 'g-3', value: 'g-3', label: 'Medium (g-3)' },
    { id: 'g-4', value: 'g-4', label: 'Large (g-4)' },
    { id: 'g-5', value: 'g-5', label: 'X-Large (g-5)' },
];

export const BACKGROUND_OPTIONS = [
    {
        id: 'bg-transparent',
        value: 'bg-transparent',
        label: 'Transparent (bg-transparent)',
    },
    { id: 'bg-body', value: 'bg-body', label: 'Body (bg-body)' },
    { id: 'bg-white', value: 'bg-white', label: 'White (bg-white)' },
    { id: 'bg-light', value: 'bg-light', label: 'Light (bg-light)' },
    {
        id: 'bg-body-tertiary',
        value: 'bg-body-tertiary',
        label: 'Subtle (bg-body-tertiary)',
    },
    {
        id: 'bg-primary text-white',
        value: 'bg-primary text-white',
        label: 'Primary (bg-primary text-white)',
    },
    {
        id: 'bg-secondary text-white',
        value: 'bg-secondary text-white',
        label: 'Secondary (bg-secondary text-white)',
    },
    {
        id: 'bg-dark text-white',
        value: 'bg-dark text-white',
        label: 'Dark (bg-dark text-white)',
    },
];

export const CARD_BACKGROUND_OPTIONS = [
    { id: 'inherit', value: '', label: 'Default / Theme' },
    ...BACKGROUND_OPTIONS,
];

export const CONTAINER_WIDTH_OPTIONS = [
    { id: 'none', value: '', label: 'Section default' },
    { id: 'container', value: 'container', label: 'Boxed (container)' },
    {
        id: 'container-lg',
        value: 'container-lg',
        label: 'Wide boxed (container-lg)',
    },
    {
        id: 'narrow',
        value: 'rhosono-container-narrow',
        label: 'Narrow editorial (980px)',
    },
];

export const RADIUS_OPTIONS = [
    { id: 'rounded-0', value: 'rounded-0', label: 'None (rounded-0)' },
    { id: 'rounded-1', value: 'rounded-1', label: 'Small (rounded-1)' },
    { id: 'rounded-2', value: 'rounded-2', label: 'Default (rounded-2)' },
    { id: 'rounded-3', value: 'rounded-3', label: 'Large (rounded-3)' },
    { id: 'rounded-4', value: 'rounded-4', label: 'X-Large (rounded-4)' },
    { id: 'rounded-pill', value: 'rounded-pill', label: 'Pill (rounded-pill)' },
];

export const BORDER_OPTIONS = [
    { id: 'border-0', value: 'border-0', label: 'None (border-0)' },
    { id: 'border', value: 'border', label: 'All sides (border)' },
    {
        id: 'border-y',
        value: 'border-top border-bottom',
        label: 'Top & bottom (border-top border-bottom)',
    },
];

export const SHADOW_OPTIONS = [
    { id: 'shadow-none', value: 'shadow-none', label: 'None (shadow-none)' },
    { id: 'shadow-sm', value: 'shadow-sm', label: 'Small (shadow-sm)' },
    { id: 'shadow', value: 'shadow', label: 'Medium (shadow)' },
    { id: 'shadow-lg', value: 'shadow-lg', label: 'Large (shadow-lg)' },
];

export const TEXT_ALIGN_OPTIONS = [
    {
        id: 'text-start',
        value: 'text-start',
        label: 'Left / Start (text-start)',
    },
    { id: 'text-center', value: 'text-center', label: 'Center (text-center)' },
    { id: 'text-end', value: 'text-end', label: 'Right / End (text-end)' },
];

export const HEADLINE_TAG_OPTIONS = [
    { id: 'h1', value: 'h1', label: 'H1 (<h1>)' },
    { id: 'h2', value: 'h2', label: 'H2 (<h2>)' },
    { id: 'h3', value: 'h3', label: 'H3 (<h3>)' },
    { id: 'h4', value: 'h4', label: 'H4 (<h4>)' },
    { id: 'p', value: 'p', label: 'Paragraph (<p>)' },
];

export const HEADLINE_SIZE_OPTIONS = [
    { id: 'default', value: '', label: 'Default' },
    { id: 'display-5', value: 'display-5', label: 'Display 5 (display-5)' },
    { id: 'display-6', value: 'display-6', label: 'Display 6 (display-6)' },
    { id: 'fs-1', value: 'fs-1', label: 'Size 1 (fs-1)' },
    { id: 'fs-2', value: 'fs-2', label: 'Size 2 (fs-2)' },
    { id: 'fs-3', value: 'fs-3', label: 'Size 3 (fs-3)' },
    { id: 'fs-4', value: 'fs-4', label: 'Size 4 (fs-4)' },
];

export const BUTTON_VARIANT_OPTIONS = [
    { id: 'btn-primary', value: 'btn-primary', label: 'Primary (btn-primary)' },
    {
        id: 'btn-outline-primary',
        value: 'btn-outline-primary',
        label: 'Outline Primary (btn-outline-primary)',
    },
    {
        id: 'btn-secondary',
        value: 'btn-secondary',
        label: 'Secondary (btn-secondary)',
    },
    {
        id: 'btn-outline-secondary',
        value: 'btn-outline-secondary',
        label: 'Outline Secondary (btn-outline-secondary)',
    },
    { id: 'btn-light', value: 'btn-light', label: 'Light (btn-light)' },
    {
        id: 'btn-outline-light',
        value: 'btn-outline-light',
        label: 'Outline Light (btn-outline-light)',
    },
    { id: 'btn-dark', value: 'btn-dark', label: 'Dark (btn-dark)' },
    {
        id: 'btn-outline-dark',
        value: 'btn-outline-dark',
        label: 'Outline Dark (btn-outline-dark)',
    },
    { id: 'btn-link', value: 'btn-link', label: 'Link (btn-link)' },
];

export const BUTTON_SIZE_OPTIONS = [
    { id: 'default', value: '', label: 'Default' },
    { id: 'btn-sm', value: 'btn-sm', label: 'Small (btn-sm)' },
    { id: 'btn-lg', value: 'btn-lg', label: 'Large (btn-lg)' },
];

export const ASPECT_RATIO_OPTIONS = [
    { id: 'auto', value: '', label: 'Default / Auto' },
    { id: '1x1', value: 'ratio ratio-1x1', label: 'Square 1:1 (ratio-1x1)' },
    { id: '4x3', value: 'ratio ratio-4x3', label: 'Classic 4:3 (ratio-4x3)' },
    {
        id: '4x5',
        value: 'ratio rhosono-ratio-4x5',
        label: 'Portrait 4:5 (rhosono-ratio-4x5)',
    },
    {
        id: '16x9',
        value: 'ratio ratio-16x9',
        label: 'Widescreen 16:9 (ratio-16x9)',
    },
    {
        id: '21x9',
        value: 'ratio ratio-21x9',
        label: 'Ultrawide 21:9 (ratio-21x9)',
    },
];

export const OBJECT_FIT_OPTIONS = [
    {
        id: 'cover',
        value: 'object-fit-cover',
        label: 'Cover (object-fit-cover)',
    },
    {
        id: 'contain',
        value: 'object-fit-contain',
        label: 'Contain (object-fit-contain)',
    },
];

export const OBJECT_POSITION_OPTIONS = [
    { id: 'center', value: '', label: 'Center (default)' },
    { id: 'top', value: 'rhosono-pos-top', label: 'Top (center top)' },
    {
        id: 'center-top',
        value: 'rhosono-pos-center-top',
        label: 'Upper focus (center 44%)',
    },
    {
        id: 'bottom',
        value: 'rhosono-pos-bottom',
        label: 'Bottom (center bottom)',
    },
    { id: 'left', value: 'rhosono-pos-left', label: 'Left (left center)' },
    { id: 'right', value: 'rhosono-pos-right', label: 'Right (right center)' },
];

export const MEDIA_BLEND_OPTIONS = [
    { id: 'normal', value: 'normal', label: 'Normal' },
    {
        id: 'multiply',
        value: 'multiply',
        label: 'Multiply (cutouts on tinted bg)',
    },
];

export const MOBILE_COLS_OPTIONS = [
    { id: 1, value: 1, label: '1 Column (row-cols-1)' },
    { id: 2, value: 2, label: '2 Columns (row-cols-2)' },
];

export const TABLET_COLS_OPTIONS = [
    { id: 1, value: 1, label: '1 Column (row-cols-md-1)' },
    { id: 2, value: 2, label: '2 Columns (row-cols-md-2)' },
    { id: 3, value: 3, label: '3 Columns (row-cols-md-3)' },
    { id: 4, value: 4, label: '4 Columns (row-cols-md-4)' },
    { id: 5, value: 5, label: '5 Columns (row-cols-md-5)' },
];

export const DESKTOP_COLS_OPTIONS = [
    { id: 1, value: 1, label: '1 Column (row-cols-lg-1)' },
    { id: 2, value: 2, label: '2 Columns (row-cols-lg-2)' },
    { id: 3, value: 3, label: '3 Columns (row-cols-lg-3)' },
    { id: 4, value: 4, label: '4 Columns (row-cols-lg-4)' },
    { id: 5, value: 5, label: '5 Columns (row-cols-lg-5)' },
    { id: 6, value: 6, label: '6 Columns (row-cols-lg-6)' },
];

export const SLIDER_ARROW_OPTIONS = [
    { id: 'header', value: 'header', label: 'Header top-right' },
    { id: 'overlay', value: 'overlay', label: 'Overlay left / right' },
    { id: 'none', value: 'none', label: 'Hidden' },
];

export const SLIDER_STEP_OPTIONS = [
    { id: 'card', value: 'card', label: 'One card per click' },
    { id: 'page', value: 'page', label: 'One viewport page (80%)' },
];
