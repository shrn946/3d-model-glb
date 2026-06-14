# Elementor 3D Model Viewer

Adds a powerful Elementor widget for displaying interactive 3D models (GLB format) using Google's [model-viewer](https://modelviewer.dev/) web component.

## Description

The **Elementor 3D Model Viewer** plugin provides a seamless way to integrate 3D content into your WordPress site built with Elementor. It leverages the industry-standard `<model-viewer>` component to ensure high performance, accessibility, and compatibility across modern browsers.

## Key Features

- **GLB Support:** Easily upload and display `.glb` 3D models.
- **Elementor Widget:** A dedicated "3D Model Viewer" widget in the Elementor panel.
- **Media Library Integration:** Automatically enables `.glb` file uploads for administrators.
- **Interactive Controls:** Toggle camera controls, auto-rotation, and zoom.
- **Visual Customization:**
  - Responsive width and height controls.
  - Custom background colors and border radius.
  - Shadow intensity and exposure adjustments.
  - Poster image support for faster initial page loads.

## Requirements

- **WordPress:** 6.0 or higher
- **PHP:** 7.4 or higher
- **Elementor:** Installed and activated

## Installation

1. Upload the `elementor-3d-model-viewer` folder to the `/wp-content/plugins/` directory, or install via the WordPress "Add New" plugin screen.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Ensure Elementor is also active.

## Usage

1. Open any page or post with the **Elementor Editor**.
2. Search for the **3D Model Viewer** widget in the General category.
3. Drag and drop the widget into your layout.
4. Upload your `.glb` model file in the **Content** tab.
5. Customize the settings, styles, and interactivity to match your design.

## Frequently Asked Questions

### What file formats are supported?
Currently, the plugin exclusively supports the `.glb` (GL Transmission Format Binary) format, which is the standard for web-based 3D models.

### Can I upload .glb files directly to the Media Library?
Yes! This plugin automatically registers the necessary MIME types to allow administrators to upload `.glb` files directly through the WordPress Media Library or the widget's upload control.

### Does it work on mobile?
Yes, `<model-viewer>` is designed to be responsive and supports touch interactions for rotating and zooming on mobile devices.

## Changelog

### 1.0.3
- Initial stable release.
- Added GLB upload support for admins.
- Integrated Google model-viewer v3.x.
- Added comprehensive styling controls for the widget wrapper.
