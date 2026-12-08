import { defineConfig } from 'vitepress'

// https://vitepress.dev/reference/site-config
export default defineConfig({
  title: 'CakePHP Request Validation',
  description: 'Documentation for the CakePHP Request Validation plugin',

  base: '/cakephp-request-validation/', // Should be the same as the repo name

  head: [
    ['meta', { name: 'theme-color', content: '#D33C43' }],
    ['meta', { property: 'og:type', content: 'website' }],
    ['meta', { property: 'og:title', content: 'CakePHP Request Validation Plugin' }],
    ['meta', { property: 'og:description', content: 'Validate CakePHP request data without entities or forms' }],
  ],

  themeConfig: {
    nav: [
      { text: 'Home', link: '/' },
      { text: 'Getting Started', link: '/guide/getting-started' },
      { text: 'GitHub', link: 'https://github.com/lordsimal/cakephp-request-validation' },
    ],

    sidebar: [
      {
        text: 'Documentation',
        items: [
          { text: 'Getting Started', link: '/guide/getting-started' },
          { text: 'Validating Requests', link: '/guide/validating-requests' },
          { text: 'Error Responses', link: '/guide/error-responses' },
          { text: 'HTML Forms', link: '/guide/html-forms' },
          { text: 'Changelog', link: '/guide/changelog' },
        ],
      },
    ],

    socialLinks: [
      { icon: 'github', link: 'https://github.com/lordsimal/cakephp-request-validation' },
    ],

    search: {
      provider: 'local',
    },
  },
})
