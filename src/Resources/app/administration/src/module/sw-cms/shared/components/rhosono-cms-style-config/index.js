import template from './rhosono-cms-style-config.html.twig';
import {
    BACKGROUND_OPTIONS,
    BORDER_OPTIONS,
    BUTTON_SIZE_OPTIONS,
    BUTTON_VARIANT_OPTIONS,
    CARD_BACKGROUND_OPTIONS,
    CARD_PADDING_OPTIONS,
    CONTAINER_WIDTH_OPTIONS,
    GAP_OPTIONS,
    HEADLINE_SIZE_OPTIONS,
    HEADLINE_TAG_OPTIONS,
    PADDING_OPTIONS,
    PADDING_Y_OPTIONS,
    RADIUS_OPTIONS,
    SHADOW_OPTIONS,
    TEXT_ALIGN_OPTIONS,
} from '../../bootstrap-options';

export default {
    template,

    props: {
        element: {
            type: Object,
            required: true,
        },
        showCardPadding: {
            type: Boolean,
            default: true,
        },
        showButtons: {
            type: Boolean,
            default: true,
        },
    },

    emits: ['update'],

    computed: {
        paddingOptions: () => PADDING_OPTIONS,
        paddingYOptions: () => PADDING_Y_OPTIONS,
        cardPaddingOptions: () => CARD_PADDING_OPTIONS,
        gapOptions: () => GAP_OPTIONS,
        backgroundOptions: () => BACKGROUND_OPTIONS,
        cardBackgroundOptions: () => CARD_BACKGROUND_OPTIONS,
        containerWidthOptions: () => CONTAINER_WIDTH_OPTIONS,
        radiusOptions: () => RADIUS_OPTIONS,
        borderOptions: () => BORDER_OPTIONS,
        shadowOptions: () => SHADOW_OPTIONS,
        textAlignOptions: () => TEXT_ALIGN_OPTIONS,
        headlineTagOptions: () => HEADLINE_TAG_OPTIONS,
        headlineSizeOptions: () => HEADLINE_SIZE_OPTIONS,
        buttonVariantOptions: () => BUTTON_VARIANT_OPTIONS,
        buttonSizeOptions: () => BUTTON_SIZE_OPTIONS,
    },

    methods: {
        emitUpdate() {
            this.$emit('update');
        },
    },
};
