import template from './rhosono-cms-media-picker.html.twig';

export default {
    template,

    inject: ['repositoryFactory'],

    props: {
        modelValue: {
            type: String,
            default: null,
        },
        label: {
            type: String,
            default: '',
        },
        uploadTag: {
            type: String,
            required: true,
        },
    },

    emits: ['update:model-value'],

    data() {
        return {
            mediaModalIsOpen: false,
            previewMedia: null,
        };
    },

    computed: {
        mediaRepository() {
            return this.repositoryFactory.create('media');
        },

        previewSource() {
            return this.previewMedia || this.modelValue || null;
        },
    },

    watch: {
        modelValue: {
            immediate: true,
            handler(nextId) {
                this.loadMedia(nextId);
            },
        },
    },

    methods: {
        async loadMedia(mediaId) {
            if (!mediaId) {
                this.previewMedia = null;
                return;
            }
            if (this.previewMedia?.id === mediaId) {
                return;
            }
            try {
                this.previewMedia = await this.mediaRepository.get(
                    mediaId,
                    Shopware.Context.api
                );
            } catch {
                this.previewMedia = null;
            }
        },

        async onImageUpload({ targetId }) {
            this.$emit('update:model-value', targetId);
            await this.loadMedia(targetId);
        },

        onSelectionChanges(mediaEntities) {
            if (!mediaEntities?.length) {
                return;
            }
            this.previewMedia = mediaEntities[0];
            this.$emit('update:model-value', mediaEntities[0].id);
            this.mediaModalIsOpen = false;
        },

        onImageRemove() {
            this.previewMedia = null;
            this.$emit('update:model-value', null);
        },
    },
};
