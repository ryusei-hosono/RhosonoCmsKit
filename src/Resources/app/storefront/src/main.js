const PluginManager = window.PluginManager;

PluginManager.register(
    'RhosonoRailSlider',
    () => import('./plugin/rhosono-rail-slider.plugin'),
    '[data-rhosono-rail]'
);

PluginManager.register(
    'RhosonoTabs',
    () => import('./plugin/rhosono-tabs.plugin'),
    '[data-rhosono-tabs]'
);

PluginManager.register(
    'RhosonoMarquee',
    () => import('./plugin/rhosono-marquee.plugin'),
    '[data-rhosono-marquee]'
);
