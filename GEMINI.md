# Project Rules

## English-Only Web UI

This web application targets English-speaking users. All user-facing application output MUST be strictly in English and MUST NOT contain Chinese characters:

- **Views & Copy**: All Blade templates, page titles, headings, navigation items, form labels, placeholders, buttons, flash/status messages, validation messages, and JavaScript UI text must be written in natural English.
- **Third-Party Embeds & APIs**: Explicitly force English localization for external widgets and services (for example, pass `language=en` to the Google Maps JavaScript API and `hl=en` on Google Maps links) so they do not fall back to the visitor's browser locale.
- **Chat Language**: This rule applies to application code and rendered web pages only; assistant chat responses should still match the user's conversation language.
