(function (wp) {
    'use strict';
    var el = wp.element.createElement;
    var Fragment = wp.element.Fragment;
    var InspectorControls = wp.blockEditor.InspectorControls;
    var PlainText = wp.blockEditor.PlainText;
    var useBlockProps = wp.blockEditor.useBlockProps;
    var PanelBody = wp.components.PanelBody;
    var TextControl = wp.components.TextControl;
    var TextareaControl = wp.components.TextareaControl;
    var FormTokenField = wp.components.FormTokenField;

    wp.blocks.registerBlockType('wpu/project-card', {
        apiVersion: 3,
        title: 'Kartu Project',
        description: 'Kartu project dengan judul, deskripsi, badge tech stack, dan link Demo/Repo.',
        icon: 'portfolio',
        category: 'widgets',
        keywords: ['project', 'portfolio', 'kartu'],
        supports: { html: false },
        attributes: {
            title: { type: 'string', default: '' },
            description: { type: 'string', default: '' },
            techStack: { type: 'array', default: [], items: { type: 'string' } },
            demoUrl: { type: 'string', default: '' },
            repoUrl: { type: 'string', default: '' },
            label: { type: 'string', default: 'PROJECT' }
        },
        edit: function (props) {
            var a = props.attributes;
            var set = props.setAttributes;
            function field(key, label, help) {
                return el(TextControl, {
                    key: key, label: label, value: a[key], help: help,
                    onChange: function (value) { var patch = {}; patch[key] = value; set(patch); }
                });
            }
            function previewLink(key, text) {
                if (!a[key]) { return null; }
                return el('div', { className: 'wp-block-button is-style-outline btn-github', key: key },
                    el('a', {
                        className: 'wp-block-button__link wp-element-button',
                        role: 'link', tabIndex: -1, 'aria-disabled': true,
                        onClick: function (event) { event.preventDefault(); }
                    }, text)
                );
            }
            return el(Fragment, null,
                el(InspectorControls, null,
                    el(PanelBody, { title: 'Isi Kartu Project', initialOpen: true },
                        field('title', 'Judul project'),
                        el(TextareaControl, { label: 'Deskripsi singkat', value: a.description, onChange: function (value) { set({ description: value }); } }),
                        el(FormTokenField, {
                            label: 'Tech stack', value: a.techStack,
                            onChange: function (tokens) { set({ techStack: tokens.filter(function (token) { return typeof token === 'string' && token.trim(); }).map(function (token) { return token.trim(); }) }); },
                            __experimentalShowHowTo: true
                        }),
                        field('demoUrl', 'Link Demo', 'URL lengkap atau path lokal, misalnya /kontak/. Kosongkan untuk menyembunyikan tombol.'),
                        field('repoUrl', 'Link Repo', 'Kosongkan untuk menyembunyikan tombol Repo.'),
                        field('label', 'Label kartu (opsional)', 'Contoh: PROJECT // 06')
                    )
                ),
                el('article', useBlockProps({ className: 'schematic-card hover-lift' }),
                    a.label ? el('p', { className: 'card-index' }, a.label) : null,
                    el(PlainText, {
                        value: a.title, placeholder: 'Judul project…', 'aria-label': 'Judul project',
                        onChange: function (value) { set({ title: value }); }
                    }),
                    el(PlainText, {
                        value: a.description, placeholder: 'Deskripsi singkat…', 'aria-label': 'Deskripsi singkat',
                        onChange: function (value) { set({ description: value }); }
                    }),
                    el('p', { className: 'project-tags', 'aria-label': 'Tech stack' }, a.techStack.map(function (tech, i) {
                        return el('span', { className: 'tag', key: i }, tech);
                    })),
                    (a.demoUrl || a.repoUrl) ? el('div', { className: 'wp-block-buttons project-links cta-bottom is-layout-flex' },
                        previewLink('demoUrl', 'Demo'), previewLink('repoUrl', 'Repo')
                    ) : null,
                    props.isSelected ? el('p', { className: 'wpu-project-card-editor-help' }, 'Atur badge tech stack dan link di panel pengaturan block.') : null
                )
            );
        },
        save: function () { return null; }
    });
})(window.wp);
