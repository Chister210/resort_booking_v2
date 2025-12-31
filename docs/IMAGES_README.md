# Resort Images Setup Guide

## Current Image System

The resort booking system now displays beautiful images for each resort using a smart fallback system:

1. **Real Images**: If you place actual image files in the `images/` folder, they will be used
2. **Generated Images**: If no real images exist, the system uses Lorem Picsum to generate beautiful placeholder images

## Image Specifications

- **Size**: 800x600px recommended (responsive)
- **Format**: JPG, PNG, or WebP
- **Naming**: `resort-{id}.jpg` (e.g., `resort-1.jpg`, `resort-2.jpg`)

## Current Resorts and Image Files

| Resort ID | Resort Name | Image File | Status |
|-----------|-------------|------------|--------|
| 1 | Paradise Beach Resort | resort-1.jpg | Placeholder |
| 2 | Mountain View Resort | resort-2.jpg | Placeholder |
| 3 | City Center Hotel | resort-3.jpg | Placeholder |
| 4 | Sunset Bay Resort | resort-4.jpg | Placeholder |
| 5 | Tropical Paradise Resort | resort-5.jpg | Placeholder |
| 6 | Mountain Escape Resort | resort-6.jpg | Placeholder |
| 7 | Palawan Paradise Resort | resort-7.jpg | Placeholder |
| 8 | Metro Luxury Hotel | resort-8.jpg | Placeholder |
| 9 | Siargao Wave Resort | resort-9.jpg | Placeholder |
| 10 | Chocolate Hills Resort | resort-10.jpg | Placeholder |
| 11 | Subic Bay Resort | resort-11.jpg | Placeholder |
| 12 | Lake Resort Tagaytay | resort-12.jpg | Placeholder |
| 13 | Historic Intramuros Hotel | resort-13.jpg | Placeholder |

## How to Add Real Images

1. **Find Images**: Search for high-quality resort/beach images on:
   - [Unsplash](https://unsplash.com) (free)
   - [Pexels](https://pexels.com) (free)
   - [Pixabay](https://pixabay.com) (free)

2. **Download Images**:
   - Minimum size: 800x600px
   - High quality JPG format
   - Relevant to the resort location/theme

3. **Save Images**:
   - Place files in `c:\xampp\htdocs\resort_booking_v2\images\`
   - Use the naming convention: `resort-{id}.jpg`

4. **Examples**:
   ```
   images/
   ├── resort-1.jpg    (Paradise Beach Resort)
   ├── resort-2.jpg    (Mountain View Resort)
   ├── resort-4.jpg    (Sunset Bay Resort)
   └── resort-5.jpg    (Tropical Paradise Resort)
   ```

## Features

- **Hover Effects**: Images scale slightly on hover
- **Location Overlay**: Shows resort location on image
- **Responsive**: Works on all screen sizes
- **Fallback**: Automatically uses generated images if real ones don't exist
- **Fast Loading**: Optimized for web performance

## Test the Images

Visit these pages to see the images in action:
- [Home Page](http://localhost/resort_booking_v2/) - Featured resorts
- [All Resorts](http://localhost/resort_booking_v2/resorts.php) - Resort grid
- [Resort Details](http://localhost/resort_booking_v2/resort-details.php?id=1) - Individual resort

The system will automatically display real images if they exist, or beautiful generated placeholders if they don't!