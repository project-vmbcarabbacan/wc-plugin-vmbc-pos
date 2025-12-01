# POS WordPress + Vue.js + WooCommerce

**Author:** Vincent Mark Carabbacan  
**Email:** project.vmbcarabbacan@gmail.com | vmbcarabbacan@gmail.com  
**Github:** project-vmbcarabbacan@gmail.com | vmbcarabbacan@gmail.com  
**Version:** 1.0.0  

## Overview

This plugin integrates a custom POS (Point of Sale) system built with **Vue.js** into a **WordPress** environment, leveraging **WooCommerce** as the product and order management backend.

Upon installation, the plugin automatically creates new **Tax Options** dedicated for the POS system, allowing store owners to easily configure, change, or remove POS-specific tax rates.

## Installation Instructions

1. Zip the plugin folder and rename it to `vmbc-pos`.
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**.
3. Upload the ZIP file, then **Install** and **Activate** the plugin.
4. Navigate to: `~/wp-content/plugins/vmbc-pos/src/Presentation/`
5. Run: `npm install`
6. Run: `npm run build`

## WooCommerce Tax Configuration

Navigate to: **WooCommerce → Settings → Tax → POS Tax Rates**

## WooCommerce Integration

This plugin links directly with WooCommerce products.

## Notes

- WooCommerce must be installed and active.
- Node.js & npm required for building.
- Re-run `npm run build` after code changes.