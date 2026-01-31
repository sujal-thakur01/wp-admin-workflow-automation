# Admin Workflow Automation

A production-oriented WordPress admin plugin demonstrating secure, procedural
plugin architecture and explicit handling of admin workflows.

This project focuses on correctness, security, and maintainability, reflecting
patterns commonly found in real-world WordPress codebases.

---

## Features

- Custom top-level admin menu
- Manually handled settings form
- Toggleable global admin notice
- Configurable notice type (info, success, warning, error)
- Clear separation between UI, logic, and persistence layers

---

## Architecture

The plugin uses a procedural PHP structure and intentionally avoids higher-level
abstractions to expose WordPress internals clearly.

- Plugin bootstrap and hooks defined in the main plugin file
- Admin UI rendering isolated in a dedicated file
- Form submission, validation, and persistence handled explicitly
- Helper functions used for shared logic and option retrieval

This mirrors the structure of many production WordPress plugins and legacy
codebases.

---

## Security Practices

The following security measures are implemented throughout the plugin:

- Direct access protection using `ABSPATH`
- Capability enforcement using `manage_options`
- Nonce verification to prevent CSRF attacks
- Explicit input sanitization (`sanitize_text_field`)
- Strict output escaping (`esc_html`, `esc_attr`)
- Post/Redirect/Get (PRG) pattern using safe redirects
- Allow-list validation for user-controlled values

All checks are performed manually to maintain full visibility into the request
lifecycle.

---

## Design Rationale

The plugin intentionally avoids the WordPress Settings API to demonstrate:

- Manual nonce and permission handling
- Explicit sanitization and validation flows
- Predictable and testable admin behavior
- Maintainable procedural code without hidden abstractions

These patterns are frequently required when working on client projects,
security reviews, or large existing WordPress installations.

---

## Installation

1. Copy the plugin directory into:
# Admin Workflow Automation

A production-oriented WordPress admin plugin demonstrating secure, procedural
plugin architecture and explicit handling of admin workflows.

This project focuses on correctness, security, and maintainability, reflecting
patterns commonly found in real-world WordPress codebases.

---

## Features

- Custom top-level admin menu
- Manually handled settings form
- Toggleable global admin notice
- Configurable notice type (info, success, warning, error)
- Clear separation between UI, logic, and persistence layers

---

## Architecture

The plugin uses a procedural PHP structure and intentionally avoids higher-level
abstractions to expose WordPress internals clearly.

- Plugin bootstrap and hooks defined in the main plugin file
- Admin UI rendering isolated in a dedicated file
- Form submission, validation, and persistence handled explicitly
- Helper functions used for shared logic and option retrieval

This mirrors the structure of many production WordPress plugins and legacy
codebases.

---

## Security Practices

The following security measures are implemented throughout the plugin:

- Direct access protection using `ABSPATH`
- Capability enforcement using `manage_options`
- Nonce verification to prevent CSRF attacks
- Explicit input sanitization (`sanitize_text_field`)
- Strict output escaping (`esc_html`, `esc_attr`)
- Post/Redirect/Get (PRG) pattern using safe redirects
- Allow-list validation for user-controlled values

All checks are performed manually to maintain full visibility into the request
lifecycle.

---

## Design Rationale

The plugin intentionally avoids the WordPress Settings API to demonstrate:

- Manual nonce and permission handling
- Explicit sanitization and validation flows
- Predictable and testable admin behavior
- Maintainable procedural code without hidden abstractions

These patterns are frequently required when working on client projects,
security reviews, or large existing WordPress installations.

---

## Installation

1. Copy the plugin directory into: wp-content/plugins/
2. Activate **Admin Workflow Automation**
3. Configure settings via the **Admin Automation** menu

---

## Purpose

Built as a portfolio-quality reference implementation to demonstrate
real-world WordPress admin plugin engineering using clean, procedural PHP
and security-first design.

