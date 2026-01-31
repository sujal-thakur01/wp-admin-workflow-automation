# Admin Workflow Automation

A minimal, production-quality WordPress plugin demonstrating secure,
procedural admin plugin development.

## Features

- Custom admin menu page
- Secure settings form
- Toggleable global admin notice
- Clean separation of concerns

## Security Practices

- ABSPATH guards on all files
- Capability checks (`manage_options`)
- Nonce verification (CSRF protection)
- Sanitized inputs (`sanitize_text_field`)
- Escaped outputs (`esc_html`, `esc_attr`)
- PRG pattern using safe redirects

## Design Notes

This plugin intentionally avoids the WordPress Settings API to demonstrate
manual handling of nonces, permissions, sanitization, and redirects —
patterns commonly required in real client work.

## Installation

1. Copy the plugin folder into `/wp-content/plugins/`
2. Activate **Admin Workflow Automation**
3. Configure settings via **Admin Automation** menu

## Purpose

Built as a portfolio project to demonstrate real-world WordPress plugin
engineering practices using clean, procedural PHP.
