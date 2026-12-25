export function staticField(value) {
    return { source: 'static', value };
}

export function createStyleDefaults(overrides = {}) {
    return {
        anchorId: staticField(''),
        wrapperPadding: staticField('p-0'),
        wrapperPaddingY: staticField(''),
        cardPadding: staticField('p-3'),
        gap: staticField('g-3'),
        background: staticField('bg-transparent'),
        cardBackground: staticField(''),
        containerWidth: staticField(''),
        borderRadius: staticField('rounded-3'),
        border: staticField('border-0'),
        shadow: staticField('shadow-none'),
        textAlign: staticField('text-start'),
        headlineTag: staticField('h2'),
        headlineSize: staticField(''),
        primaryButtonVariant: staticField('btn-primary'),
        secondaryButtonVariant: staticField('btn-outline-primary'),
        buttonSize: staticField(''),
        aspectRatio: staticField(''),
        objectFit: staticField('object-fit-cover'),
        objectPosition: staticField(''),
        mediaBlend: staticField('normal'),
        extraClasses: staticField(''),
        ...Object.fromEntries(
            Object.entries(overrides).map(([key, value]) => [
                key,
                staticField(value),
            ])
        ),
    };
}

export function createLayoutDefaults(displayMode = 'grid', overrides = {}) {
    return {
        displayMode: staticField(displayMode),
        colsMobile: staticField(1),
        colsTablet: staticField(2),
        colsDesktop: staticField(4),
        sliderPeek: staticField(true),
        sliderPeekFade: staticField(true),
        sliderArrows: staticField('header'),
        sliderDots: staticField(false),
        sliderLoop: staticField(false),
        sliderStep: staticField('card'),
        sliderDrag: staticField(true),
        ...Object.fromEntries(
            Object.entries(overrides).map(([key, value]) => [
                key,
                staticField(value),
            ])
        ),
    };
}
