const assert = require('node:assert/strict');
const blocks = [], elements = [], components = {};
global.Shopware = {
    Component: { register: (name, options) => components[name] = options },
    Mixin: { getByName: () => ({}) },
    Service: () => ({ registerCmsBlock: block => blocks.push(block), registerCmsElement: el => elements.push(el) }),
};
require('../src/Resources/public/administration/js/plandalf-checkout.js');
assert.deepEqual(elements.map(el => el.label), ['Buy button', 'Checkout on the page', 'Deadline timer']);
assert.equal(blocks.length, 3);
for (const [index, el] of elements.entries()) {
    assert.equal(blocks[index].slots.content, el.name);
    assert.equal(blocks[index].component, 'sw-cms-block-' + blocks[index].name);
    assert.ok(components[blocks[index].component]);
    assert.ok(components[el.previewComponent].template.includes(el.label));
    const fields = components[el.configComponent].data().fields;
    assert.equal(fields[0][0], 'slug');
    assert.deepEqual(fields.map(field => field[0]), Object.keys(el.defaultConfig));
    for (const [, label, value, options] of fields) {
        assert.ok(label);
        if (options) assert.ok(options[value]);
    }
}
console.log('Administration registrations OK');
