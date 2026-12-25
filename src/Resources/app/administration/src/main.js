import './styles/rhosono-cms.scss';
import deDE from './snippet/de-DE.json';
import enGB from './snippet/en-GB.json';
import {
    createLayoutDefaults,
    createStyleDefaults,
    staticField,
} from './module/sw-cms/shared/default-configs';
import { moveListItem, removeListItem } from './module/sw-cms/shared/cms-list';
import layoutConfig from './module/sw-cms/shared/components/rhosono-cms-layout-config';
import styleConfig from './module/sw-cms/shared/components/rhosono-cms-style-config';
import mediaPicker from './module/sw-cms/shared/components/rhosono-cms-media-picker';

import heroSplitTemplate from './module/sw-cms/configs/hero-split.html.twig';
import mediaCardsTemplate from './module/sw-cms/configs/media-cards.html.twig';
import productCollectionTemplate from './module/sw-cms/configs/product-collection.html.twig';
import logoStripTemplate from './module/sw-cms/configs/logo-strip.html.twig';
import processStepsTemplate from './module/sw-cms/configs/process-steps.html.twig';
import faqAccordionTemplate from './module/sw-cms/configs/faq-accordion.html.twig';
import reviewsTemplate from './module/sw-cms/configs/reviews.html.twig';
import ctaBannerTemplate from './module/sw-cms/configs/cta-banner.html.twig';

const { Component, Mixin, Service } = Shopware;
const cmsService = Service('cmsService');
const cmsMixin = Mixin.getByName('cms-element');

Shopware.Locale.extend('de-DE', deDE);
Shopware.Locale.extend('en-GB', enGB);

Component.register('rhosono-cms-layout-config', layoutConfig);
Component.register('rhosono-cms-style-config', styleConfig);
Component.register('rhosono-cms-media-picker', mediaPicker);

Component.register('rhosono-cms-block', {
    template:
        '<div class="rhosono-cms-admin-block"><slot name="content"></slot></div>',
});

function createConfigComponent(name, template, extra = {}) {
    Component.register(`sw-cms-el-config-${name}`, {
        template,
        mixins: [cmsMixin],
        emits: ['element-update'],
        ...(extra.data ? { data: extra.data } : {}),
        computed: {
            ...(extra.computed || {}),
        },
        created() {
            this.initElementConfig(name);
        },
        methods: {
            emitUpdate() {
                this.$emit('element-update', this.element);
            },
            moveItem(listKey, index, delta) {
                this.element.config[listKey].value = moveListItem(
                    this.element.config[listKey].value,
                    index,
                    delta
                );
                this.emitUpdate();
            },
            removeItem(listKey, index) {
                this.element.config[listKey].value = removeListItem(
                    this.element.config[listKey].value,
                    index
                );
                this.emitUpdate();
            },
            pushItem(listKey, item) {
                const current = Array.isArray(
                    this.element.config[listKey].value
                )
                    ? this.element.config[listKey].value
                    : [];
                this.element.config[listKey].value = [...current, item];
                this.emitUpdate();
            },
            ...(extra.methods || {}),
        },
    });
}

function registerKitBlock({
    name,
    labelKey,
    defaultConfig,
    configTemplate,
    configExtra,
    countKey,
}) {
    const previewName = `sw-cms-el-preview-${name}`;
    const stageName = `sw-cms-el-${name}`;

    Component.register(previewName, {
        template: `
            <div class="rhosono-cms-preview">
                <div class="rhosono-cms-preview__bar rhosono-cms-preview__bar--short"></div>
                <div class="rhosono-cms-preview__row">
                    <div class="rhosono-cms-preview__tile rhosono-cms-preview__tile--accent"></div>
                    <div class="rhosono-cms-preview__tile"></div>
                    <div class="rhosono-cms-preview__tile"></div>
                </div>
                <div class="rhosono-cms-preview__bar"></div>
            </div>
        `,
    });

    Component.register(stageName, {
        mixins: [cmsMixin],
        template: `
            <div class="rhosono-cms-stage">
                <div class="rhosono-cms-stage__header">
                    <h4 class="rhosono-cms-stage__title">{{ title }}</h4>
                    <div class="rhosono-cms-stage__badges">
                        <span v-if="modeLabel" class="rhosono-cms-stage__badge">{{ modeLabel }}</span>
                        <span v-if="paddingLabel" class="rhosono-cms-stage__badge">{{ paddingLabel }}</span>
                        <span v-if="itemCount !== null" class="rhosono-cms-stage__badge">{{ itemCount }} items</span>
                    </div>
                </div>
                <p class="rhosono-cms-stage__meta">{{ $t('rhosonoCmsKit.common.stageHint') }}</p>
            </div>
        `,
        computed: {
            title() {
                return (
                    this.element.config?.headline?.value || this.$t(labelKey)
                );
            },
            modeLabel() {
                return (
                    this.element.config?.displayMode?.value ||
                    this.element.config?.layoutVariant?.value ||
                    this.element.config?.bannerLayout?.value ||
                    ''
                );
            },
            paddingLabel() {
                return this.element.config?.wrapperPadding?.value || '';
            },
            itemCount() {
                if (!countKey) {
                    return null;
                }
                const list = this.element.config?.[countKey]?.value;
                return Array.isArray(list) ? list.length : 0;
            },
        },
        created() {
            this.initElementConfig(name);
        },
    });

    createConfigComponent(name, configTemplate, configExtra);

    cmsService.registerCmsElement({
        name,
        label: labelKey,
        component: stageName,
        configComponent: `sw-cms-el-config-${name}`,
        previewComponent: previewName,
        defaultConfig,
    });

    cmsService.registerCmsBlock({
        name,
        label: labelKey,
        category: 'rhosono-cms',
        component: 'rhosono-cms-block',
        previewComponent: previewName,
        defaultConfig: {
            marginBottom: '24px',
            marginTop: '24px',
            marginLeft: null,
            marginRight: null,
            sizingMode: 'boxed',
        },
        slots: { content: name },
    });
}

registerKitBlock({
    name: 'rhosono-hero-split',
    labelKey: 'rhosonoCmsKit.blocks.heroSplit',
    countKey: 'kpis',
    defaultConfig: {
        layoutVariant: staticField('6-6'),
        mediaPosition: staticField('right'),
        eagerLoad: staticField(true),
        kicker: staticField(''),
        headline: staticField(''),
        text: staticField(''),
        primaryLabel: staticField(''),
        primaryUrl: staticField(''),
        secondaryLabel: staticField(''),
        secondaryUrl: staticField(''),
        badgeTitle: staticField(''),
        badgeSubtitle: staticField(''),
        imageAlt: staticField(''),
        media: staticField(null),
        videoMedia: staticField(null),
        posterMedia: staticField(null),
        kpis: staticField([]),
        ...createStyleDefaults({
            headlineTag: 'h1',
            aspectRatio: 'ratio ratio-4x3',
        }),
    },
    configTemplate: heroSplitTemplate,
    configExtra: {
        computed: {
            layoutVariantOptions: () => [
                {
                    id: '6-6',
                    value: '6-6',
                    label: '50 / 50 (col-lg-6 / col-lg-6)',
                },
                {
                    id: '7-5',
                    value: '7-5',
                    label: '58 / 42 (col-lg-7 / col-lg-5)',
                },
                {
                    id: '5-7',
                    value: '5-7',
                    label: '42 / 58 (col-lg-5 / col-lg-7)',
                },
                {
                    id: 'overlay',
                    value: 'overlay',
                    label: 'Full Overlay (text on media)',
                },
            ],
            mediaPositionOptions: () => [
                { id: 'right', value: 'right', label: 'Right' },
                { id: 'left', value: 'left', label: 'Left' },
            ],
        },
    },
});

registerKitBlock({
    name: 'rhosono-media-cards',
    labelKey: 'rhosonoCmsKit.blocks.mediaCards',
    countKey: 'items',
    defaultConfig: {
        headline: staticField(''),
        subtitle: staticField(''),
        footerLabel: staticField(''),
        footerUrl: staticField(''),
        cardStyle: staticField('below'),
        sourceMode: staticField('manual'),
        parentCategoryId: staticField(null),
        maxItems: staticField(8),
        items: staticField([]),
        ...createLayoutDefaults('grid', {
            colsMobile: 1,
            colsTablet: 2,
            colsDesktop: 4,
        }),
        ...createStyleDefaults({
            aspectRatio: 'ratio ratio-4x3',
            cardPadding: 'p-0',
        }),
    },
    configTemplate: mediaCardsTemplate,
    configExtra: {
        computed: {
            modeOptions: () => [
                {
                    id: 'grid',
                    value: 'grid',
                    label: 'Grid — Side by side (row)',
                },
                {
                    id: 'slider',
                    value: 'slider',
                    label: 'Slider / Horizontal rail',
                },
                {
                    id: 'bento',
                    value: 'bento',
                    label: 'Bento Grid (featured tile)',
                },
            ],
            cardStyleOptions: () => [
                { id: 'below', value: 'below', label: 'Caption below media' },
                {
                    id: 'overlay',
                    value: 'overlay',
                    label: 'Text overlay on media',
                },
                {
                    id: 'horizontal',
                    value: 'horizontal',
                    label: 'Horizontal (media left)',
                },
            ],
            sourceModeOptions: () => [
                { id: 'manual', value: 'manual', label: 'Manual cards' },
                {
                    id: 'subcategories',
                    value: 'subcategories',
                    label: 'Subcategories of parent category',
                },
            ],
        },
    },
});

registerKitBlock({
    name: 'rhosono-product-collection',
    labelKey: 'rhosonoCmsKit.blocks.productCollection',
    countKey: 'tabs',
    defaultConfig: {
        headline: staticField(''),
        subtitle: staticField(''),
        boxLayout: staticField('standard'),
        respectCloseout: staticField(true),
        deduplicateVariants: staticField(true),
        tabs: staticField([]),
        ...createLayoutDefaults('slider', {
            colsMobile: 1,
            colsTablet: 2,
            colsDesktop: 4,
        }),
        ...createStyleDefaults({ cardPadding: 'p-0' }),
    },
    configTemplate: productCollectionTemplate,
    configExtra: {
        computed: {
            modeOptions: () => [
                {
                    id: 'slider',
                    value: 'slider',
                    label: 'Slider / Horizontal rail',
                },
                {
                    id: 'grid',
                    value: 'grid',
                    label: 'Grid — Side by side (row)',
                },
            ],
            boxLayoutOptions: () => [
                {
                    id: 'standard',
                    value: 'standard',
                    label: 'Standard (standard)',
                },
                { id: 'image', value: 'image', label: 'Big image (image)' },
                { id: 'minimal', value: 'minimal', label: 'Minimal (minimal)' },
            ],
            sourceTypeOptions: () => [
                {
                    id: 'product_stream',
                    value: 'product_stream',
                    label: 'Dynamic product group',
                },
                { id: 'category', value: 'category', label: 'Category' },
                { id: 'manual', value: 'manual', label: 'Manual products' },
            ],
            sortingOptions: () => [
                { id: 'newest', value: 'newest', label: 'Newest first' },
                { id: 'name_asc', value: 'name_asc', label: 'Name (A–Z)' },
                {
                    id: 'cheapest',
                    value: 'cheapest',
                    label: 'Price (low to high)',
                },
            ],
        },
    },
});

registerKitBlock({
    name: 'rhosono-logo-strip',
    labelKey: 'rhosonoCmsKit.blocks.logoStrip',
    countKey: 'items',
    defaultConfig: {
        headline: staticField(''),
        footerLabel: staticField(''),
        footerUrl: staticField(''),
        grayscaleHover: staticField(true),
        logoMaxHeight: staticField(48),
        items: staticField([]),
        ...createLayoutDefaults('grid', {
            colsMobile: 2,
            colsTablet: 3,
            colsDesktop: 6,
        }),
        ...createStyleDefaults({ cardPadding: 'p-3' }),
    },
    configTemplate: logoStripTemplate,
    configExtra: {
        computed: {
            modeOptions: () => [
                {
                    id: 'grid',
                    value: 'grid',
                    label: 'Grid — Side by side (row)',
                },
                {
                    id: 'slider',
                    value: 'slider',
                    label: 'Slider / Horizontal rail',
                },
                {
                    id: 'marquee',
                    value: 'marquee',
                    label: 'Continuous Marquee',
                },
            ],
        },
    },
});

registerKitBlock({
    name: 'rhosono-process-steps',
    labelKey: 'rhosonoCmsKit.blocks.processSteps',
    countKey: 'steps',
    defaultConfig: {
        headline: staticField(''),
        lead: staticField(''),
        indicatorStyle: staticField('number'),
        ctaLabel: staticField(''),
        ctaUrl: staticField(''),
        steps: staticField([]),
        ...createLayoutDefaults('grid', {
            colsMobile: 1,
            colsTablet: 2,
            colsDesktop: 3,
        }),
        ...createStyleDefaults({
            cardPadding: 'p-4',
            border: 'border',
            background: 'bg-body',
        }),
    },
    configTemplate: processStepsTemplate,
    configExtra: {
        computed: {
            modeOptions: () => [
                {
                    id: 'grid',
                    value: 'grid',
                    label: 'Grid — Side by side (row)',
                },
                {
                    id: 'timeline',
                    value: 'timeline',
                    label: 'Vertical Timeline',
                },
                {
                    id: 'slider',
                    value: 'slider',
                    label: 'Slider / Horizontal rail',
                },
            ],
            indicatorOptions: () => [
                { id: 'number', value: 'number', label: 'Number (01, 02…)' },
                { id: 'pill', value: 'pill', label: 'Badge pill' },
                { id: 'media', value: 'media', label: 'Media / Image' },
                { id: 'none', value: 'none', label: 'None' },
            ],
        },
        methods: {
            addSpec(step) {
                if (!Array.isArray(step.specs)) {
                    step.specs = [];
                }
                step.specs.push({ label: '', value: '', monospace: false });
                this.emitUpdate();
            },
            removeSpec(step, specIndex) {
                step.specs = step.specs.filter((_, idx) => idx !== specIndex);
                this.emitUpdate();
            },
        },
    },
});

registerKitBlock({
    name: 'rhosono-faq-accordion',
    labelKey: 'rhosonoCmsKit.blocks.faqAccordion',
    countKey: 'items',
    defaultConfig: {
        layoutVariant: staticField('full'),
        accordionStyle: staticField('flush'),
        firstOpen: staticField(true),
        allowMultiple: staticField(false),
        emitJsonLd: staticField(true),
        headline: staticField(''),
        lead: staticField(''),
        contactLabel: staticField(''),
        contactValue: staticField(''),
        contactUrl: staticField(''),
        items: staticField([]),
        ...createStyleDefaults({ cardPadding: 'p-0' }),
    },
    configTemplate: faqAccordionTemplate,
    configExtra: {
        computed: {
            layoutVariantOptions: () => [
                { id: 'full', value: 'full', label: 'Full width (col-12)' },
                {
                    id: 'split-4-8',
                    value: 'split-4-8',
                    label: 'Split with sidebar (col-lg-4 / col-lg-8)',
                },
            ],
            accordionStyleOptions: () => [
                {
                    id: 'flush',
                    value: 'flush',
                    label: 'Flush (accordion-flush)',
                },
                {
                    id: 'cards',
                    value: 'cards',
                    label: 'Separated cards (border + rounded)',
                },
            ],
        },
    },
});

registerKitBlock({
    name: 'rhosono-reviews',
    labelKey: 'rhosonoCmsKit.blocks.reviews',
    countKey: 'reviews',
    defaultConfig: {
        headline: staticField(''),
        subheading: staticField(''),
        showAggregate: staticField(true),
        aggregateSource: staticField('shopware'),
        itemsSource: staticField('manual'),
        fallbackRating: staticField(4.8),
        fallbackCount: staticField(0),
        maxItems: staticField(6),
        primaryLinkLabel: staticField(''),
        primaryLinkUrl: staticField(''),
        secondaryLinkLabel: staticField(''),
        secondaryLinkUrl: staticField(''),
        reviews: staticField([]),
        ...createLayoutDefaults('slider', {
            colsMobile: 1,
            colsTablet: 2,
            colsDesktop: 3,
        }),
        ...createStyleDefaults({
            cardPadding: 'p-4',
            border: 'border',
            background: 'bg-body',
        }),
    },
    configTemplate: reviewsTemplate,
    configExtra: {
        computed: {
            modeOptions: () => [
                {
                    id: 'slider',
                    value: 'slider',
                    label: 'Slider / Horizontal rail',
                },
                {
                    id: 'grid',
                    value: 'grid',
                    label: 'Grid — Side by side (row)',
                },
            ],
            aggregateSourceOptions: () => [
                {
                    id: 'shopware',
                    value: 'shopware',
                    label: 'Shopware product reviews (with fallback)',
                },
                {
                    id: 'manual',
                    value: 'manual',
                    label: 'Manual rating & count',
                },
            ],
            itemsSourceOptions: () => [
                { id: 'manual', value: 'manual', label: 'Manual review cards' },
                {
                    id: 'shopware',
                    value: 'shopware',
                    label: 'Latest approved Shopware reviews',
                },
            ],
        },
    },
});

registerKitBlock({
    name: 'rhosono-cta-banner',
    labelKey: 'rhosonoCmsKit.blocks.ctaBanner',
    countKey: null,
    defaultConfig: {
        bannerLayout: staticField('split'),
        kicker: staticField(''),
        headline: staticField(''),
        text: staticField(''),
        primaryLabel: staticField(''),
        primaryUrl: staticField(''),
        secondaryLabel: staticField(''),
        secondaryUrl: staticField(''),
        ...createStyleDefaults({
            wrapperPadding: 'p-4',
            background: 'bg-body-tertiary',
            borderRadius: 'rounded-4',
        }),
    },
    configTemplate: ctaBannerTemplate,
    configExtra: {
        computed: {
            bannerLayoutOptions: () => [
                {
                    id: 'split',
                    value: 'split',
                    label: 'Split (text left, buttons right)',
                },
                { id: 'centered', value: 'centered', label: 'Centered' },
            ],
        },
    },
});

async function applyDisabledBlocksConfig() {
    try {
        const systemConfigApiService = Service('systemConfigApiService');
        const values = await systemConfigApiService.getValues(
            'RhosonoCmsKit.config'
        );
        const disabled = values?.['RhosonoCmsKit.config.disabledBlocks'];
        if (!Array.isArray(disabled)) {
            return;
        }
        const registry = cmsService.getCmsBlockRegistry();
        disabled.forEach((blockName) => {
            if (registry[blockName]) {
                registry[blockName].hidden = true;
            }
        });
    } catch {
        // Ignore if user lacks system_config read permission or config is unset
    }
}

applyDisabledBlocksConfig();
