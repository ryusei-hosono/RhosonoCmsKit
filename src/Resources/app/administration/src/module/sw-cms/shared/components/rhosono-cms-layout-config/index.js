import template from './rhosono-cms-layout-config.html.twig';
import {
    ASPECT_RATIO_OPTIONS,
    DESKTOP_COLS_OPTIONS,
    MEDIA_BLEND_OPTIONS,
    MOBILE_COLS_OPTIONS,
    OBJECT_FIT_OPTIONS,
    OBJECT_POSITION_OPTIONS,
    SLIDER_ARROW_OPTIONS,
    SLIDER_STEP_OPTIONS,
    TABLET_COLS_OPTIONS,
} from '../../bootstrap-options';

export default {
    template,

    props: {
        element: {
            type: Object,
            required: true,
        },
        modeOptions: {
            type: Array,
            default: () => [],
        },
        showGridControls: {
            type: Boolean,
            default: true,
        },
        showMediaControls: {
            type: Boolean,
            default: true,
        },
        maxDesktopCols: {
            type: Number,
            default: 6,
        },
    },

    emits: ['update'],

    computed: {
        mobileColsOptions() {
            return MOBILE_COLS_OPTIONS;
        },

        tabletColsOptions() {
            return TABLET_COLS_OPTIONS;
        },

        desktopColsOptions() {
            if (this.maxDesktopCols > 6) {
                return [
                    ...DESKTOP_COLS_OPTIONS,
                    { id: 7, value: 7, label: '7 Columns (row-cols-lg-7)' },
                    { id: 8, value: 8, label: '8 Columns (row-cols-lg-8)' },
                ];
            }

            return DESKTOP_COLS_OPTIONS.filter(
                (opt) => opt.value <= this.maxDesktopCols
            );
        },

        sliderArrowOptions() {
            return SLIDER_ARROW_OPTIONS;
        },

        sliderStepOptions() {
            return SLIDER_STEP_OPTIONS;
        },

        aspectRatioOptions() {
            return ASPECT_RATIO_OPTIONS;
        },

        objectFitOptions() {
            return OBJECT_FIT_OPTIONS;
        },

        objectPositionOptions() {
            return OBJECT_POSITION_OPTIONS;
        },

        mediaBlendOptions() {
            return MEDIA_BLEND_OPTIONS;
        },

        isSlider() {
            return this.element.config?.displayMode?.value === 'slider';
        },
    },

    methods: {
        emitUpdate() {
            this.$emit('update');
        },
    },
};
