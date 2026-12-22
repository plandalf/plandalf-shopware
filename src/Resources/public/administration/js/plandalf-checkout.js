(() => {
    const cms = Shopware.Service('cmsService');
    const register = (name, options) =>
        Shopware.Component.register(name, options);
    const hostHelp = "Deadline timers need your shop's own Plandalf host.";
    const modeHelp =
        "Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.";
    const control =
        'display:block;width:100%;margin:6px 0;padding:10px 12px;background:#fff;border:1px solid #c2c8d0;border-radius:4px';
    const slug = ['slug', 'Checkout slug or link', ''];
    const mode = [
        'mode',
        'Checkout mode',
        'inherit',
        { inherit: 'Shop default', live: 'Live', test: 'Test' },
        modeHelp,
    ];

    function add(type, title, description, fields) {
        const name = 'plandalf-' + type;
        const preview = name + '-preview';
        const component = name + '-element';
        const configComponent = name + '-config';
        const mixins = [Shopware.Mixin.getByName('cms-element')];
        const created = function () {
            this.initElementConfig(name);
        };
        const box = (heading, text) =>
            `<div style="padding:16px;text-align:center"><strong>${heading}</strong><p>${text}</p></div>`;
        register(preview, { template: box(title, description) });
        register(component, {
            template: box('{{ heading }}', '{{ text }}'),
            mixins,
            created,
            computed: {
                heading() {
                    return this.element?.config?.label?.value || title;
                },
                text() {
                    return (
                        this.element?.config?.slug?.value ||
                        `Open this element's settings to add your ${fields[0][1].replace(/^[A-Z]/, (first) => first.toLowerCase())}.`
                    );
                },
            },
        });
        register(configComponent, {
            mixins,
            created,
            emits: ['element-update'],
            data() {
                return { fields };
            },
            methods: {
                change(key, event) {
                    this.element.config[key] = {
                        source: 'static',
                        value: event.target.value,
                    };
                    this.$emit('element-update', this.element);
                },
            },
            template: `<div>
                <label v-for="field in fields" :key="field[0]" style="display:block;margin-bottom:16px">
                    {{ field[1] }}
                    <select v-if="field[3]" style="${control}"
                        :value="element.config[field[0]].value" @change="change(field[0], $event)">
                        <option v-for="(text, key) in field[3]" :key="key" :value="key">{{ text }}</option>
                    </select>
                    <input v-else type="text" style="${control}"
                        :value="element.config[field[0]].value" @input="change(field[0], $event)">
                    <small v-if="field[4]">{{ field[4] }}</small>
                </label>
            </div>`,
        });
        cms.registerCmsElement({
            name,
            label: title,
            component,
            configComponent,
            previewComponent: preview,
            defaultConfig: Object.fromEntries(
                fields.map(([key, , value]) => [
                    key,
                    { source: 'static', value },
                ])
            ),
        });
        // Shopware 6.6 finds a block's component by this exact name.
        const block = 'sw-cms-block-' + name;
        register(block, {
            template: '<div><slot name="content"></slot></div>',
        });
        cms.registerCmsBlock({
            name,
            label: title,
            category: 'text',
            component: block,
            previewComponent: preview,
            defaultConfig: {
                sizingMode: 'boxed',
                marginTop: null,
                marginBottom: null,
                marginLeft: null,
                marginRight: null,
            },
            slots: { content: name },
        });
    }

    add('button', 'Buy button', 'Open a Plandalf Checkout on click.', [
        slug,
        ['label', 'Button text', 'Buy now'],
        mode,
        [
            'frame',
            'Opens as',
            'modal',
            {
                modal: 'Centred box',
                slideout: 'Panel from the side',
                bottom: 'Sheet from the bottom',
                fullscreen: 'Full screen',
            },
        ],
        [
            'align',
            'Alignment',
            'center',
            { start: 'Left', center: 'Centre', end: 'Right' },
        ],
        ['size', 'Checkout size (optional)', ''],
        ['timer', 'Deadline timer slug to apply (optional)', '', null, hostHelp],
    ]);
    add(
        'checkout',
        'Checkout on the page',
        'Display a Plandalf Checkout in the page.',
        [slug, mode]
    );
    add(
        'timer',
        'Deadline timer',
        'Show the time remaining until a deadline.',
        [
            ['slug', 'Deadline timer slug', '', null, hostHelp],
            [
                'frame',
                'Shows as',
                'inline',
                {
                    inline: 'In the page',
                    bar: 'Floating bar',
                    banner: 'Strip at the top of the page',
                },
            ],
        ]
    );
})();
