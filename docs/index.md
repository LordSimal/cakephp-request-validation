---
layout: home

hero:
  name: "CakePHP Request Validation"
  text: "Validate request data without models"
  tagline: Validate API payloads with CakePHP's Validator and get 422 responses that include the errors.
  actions:
    - theme: brand
      text: Get Started
      link: /guide/getting-started
    - theme: alt
      text: View on GitHub
      link: https://github.com/lordsimal/cakephp-request-validation

features:
  - title: One line in your controller
    details: Validate the request data with a Validator or a closure and get back only the fields that have rules.
  - title: 422 responses with errors
    details: Failed validation throws a ValidationException. JSON and XML error responses include the errors, also in production.
  - title: Uses CakePHP's Validator
    details: No new rule syntax to learn. Every rule, provider and custom message of CakePHP's Validator works.
---
