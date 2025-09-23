# GhostFrog Hub

GhostFrog Hub is a Magento 2 extension that provides a centralized admin configuration area and integration features for GhostFrog modules.

## Features
- Adds a new **GhostFrog** tab in Magento Admin configuration.
- Provides an **About** section with company info and support links.
- Future-ready to integrate with other GhostFrog extensions.

## Requirements
- Magento Open Source / Adobe Commerce 2.4.5+
- PHP 8.1 or higher

## Installation

### Composer
```bash
composer require ghostfrog/module-hub
bin/magento setup:upgrade
bin/magento cache:flush
