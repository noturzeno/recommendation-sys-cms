# Page Builder User Guide

## Table of Contents
1. [Introduction](#introduction)
2. [Getting Started](#getting-started)
3. [Page Builder Interface](#page-builder-interface)
4. [Working with Blocks](#working-with-blocks)
5. [Block Types Reference](#block-types-reference)
6. [Page Settings](#page-settings)
7. [Preview & Publishing](#preview--publishing)
8. [Tips & Best Practices](#tips--best-practices)
9. [Keyboard Shortcuts](#keyboard-shortcuts)
10. [Troubleshooting](#troubleshooting)

---

## Introduction

Welcome to the Page Builder! This powerful tool allows you to create beautiful, responsive web pages without writing any code. You can drag and drop content blocks, customize their appearance, and preview your work in real-time.

### What You Can Do

- **Build Pages Visually**: Create pages by adding and arranging content blocks
- **Customize Everything**: Adjust colors, sizes, layouts, and more
- **Preview Instantly**: See how your page looks before publishing
- **Auto-Save**: Your work is automatically saved as you edit
- **Responsive Design**: All blocks automatically adapt to different screen sizes

---

## Getting Started

### Accessing the Page Builder

1. Navigate to your CMS Pages list
2. Click on a page title or use the "Edit" action
3. You'll see the Page Builder interface

### Understanding the Layout

The Page Builder consists of three main areas:

1. **Top Toolbar**: Contains save, preview, and editing tools
2. **Blocks List**: Shows all your page blocks in order
3. **Page Settings**: Custom CSS, background colors, and performance metrics

---

## Page Builder Interface

### Top Toolbar Overview

#### Auto-Save Status Indicator
- **Green "All changes saved"**: Your work is saved
- **Yellow "Saving..."**: Changes are being saved automatically
- **Red "Unsaved changes"**: You have changes that haven't been saved yet

#### Main Action Buttons

**Preview Button** 👁️
- Click to see how your page looks to visitors
- Opens in a new tab
- Keyboard shortcut: `Ctrl+P` (Windows) or `Cmd+P` (Mac)

**Save Button** 💾
- Saves your changes without publishing
- Use this to save your work as you go
- Keyboard shortcut: `Ctrl+S` (Windows) or `Cmd+S` (Mac)

**Save Dropdown Menu** ▼
- Click the dropdown arrow next to Save
- **Save & Publish**: Makes your page live (if not already published)
- **Unpublish**: Takes your page offline (if already published)

#### Editing Tools

**Undo/Redo** ↶ ↷
- Undo: Reverses your last action (`Ctrl+Z` / `Cmd+Z`)
- Redo: Reapplies an undone action (`Ctrl+Y` / `Cmd+Y`)

**Search Blocks** 🔍
- Type to search for blocks by type
- Helps you find specific blocks on long pages
- Click the X to clear your search

**Bulk Actions**
- **Select All** ☑️: Selects all blocks at once
- **Delete Selected** 🗑️: Removes selected blocks
- **Duplicate Selected** 📋: Creates copies of selected blocks

**Visibility Controls**
- **Expand All** ⬇️: Opens all collapsed blocks
- **Collapse All** ⬆️: Closes all blocks to save space

**Copy/Paste** 📋
- **Copy Block** (`Ctrl+C`): Copies the selected block
- **Paste Block** (`Ctrl+V`): Pastes the copied block below the current selection

**Lock Controls** 🔒
- **Lock/Unlock Selected**: Prevents accidental editing of selected blocks
- **Unlock All**: Removes all locks from blocks

**Add Block** ➕
- Click to open the block selection modal
- Choose from various content block types

---

## Working with Blocks

### Understanding Blocks

Blocks are the building blocks of your page. Each block represents a piece of content like text, images, buttons, etc.

### Block Structure

Each block has:
- **Header**: Shows block type, width selector, and action buttons
- **Edit Form**: Appears when you click the edit button
- **Preview**: Shows how the block will look on your page

### Block Actions

Every block has these action buttons:

1. **Lock/Unlock** 🔒: Prevents accidental changes
2. **Duplicate** 📋: Creates an exact copy
3. **Edit** ✏️: Opens/closes the editing form
4. **Delete** 🗑️: Removes the block (with confirmation)

### Adding Blocks

1. Click the **"Add Block"** button in the toolbar
2. Or click **"Add Block Below"** on any existing block
3. Select a block type from the modal
4. The new block appears below your current selection

### Reordering Blocks

- **Drag and Drop**: Click and hold the grip icon (⋮⋮) on the left of any block
- Drag it to your desired position
- Release to drop it in place

### Selecting Blocks

- **Single Selection**: Click the checkbox on a block
- **Multiple Selection**: Click checkboxes on multiple blocks
- **Select All**: Use the "Select All" button in the toolbar

### Block Width Options

Each block can be set to different widths:

- **Full Width**: Takes up the entire container width
- **Two-Thirds**: 66.67% of container width
- **Half**: 50% of container width
- **One Third**: 33.33% of container width
- **One Quarter**: 25% of container width

**Note**: Blocks always stack vertically. Width settings control the visual width of individual blocks.

### Block Notes

Add notes to blocks for your reference:

1. Click the **sticky note icon** 📝 on any block
2. Enter your note in the modal
3. Blocks with notes show a yellow note icon
4. Hover over the icon to see your note

### Visibility Rules

Control when blocks appear on your page:

1. Click the **eye icon** 👁️ on any block
2. Enable "Conditional visibility"
3. Set a start date (when block becomes visible)
4. Set an end date (when block becomes hidden)
5. Blocks with rules show a blue eye icon

**Use Cases**:
- Show promotional content only during a sale
- Display event information until the event date
- Hide outdated content automatically

### Collapsing/Expanding Blocks

- Click the **chevron icon** ⬆️/⬇️ on any block to collapse or expand it
- Collapsed blocks show only the header
- Useful for managing long pages

### Locking Blocks

Prevent accidental changes:

1. Select one or more blocks
2. Click the **lock icon** 🔒
3. Locked blocks appear with a yellow background
4. Locked blocks cannot be edited, deleted, or moved
5. Click "Unlock All" to remove all locks

---

## Block Types Reference

### 1. Heading Block

Creates styled headings (H1-H6).

**Settings**:
- **Heading Text**: The text to display
- **Level**: H1 (largest) through H6 (smallest)
- **Alignment**: Left, Center, or Right
- **Font Color**: Choose a color for the text
- **Background**: None, Color, or Image
- **Height**: Auto or custom (e.g., 100px, 50vh)
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Page titles, section headers, callouts

---

### 2. Rich Text Block

A full-featured text editor with formatting options.

**Features**:
- **Text Style**: Normal, Large, or Small
- **WYSIWYG Editor**: Format text with:
  - Bold, Italic, Underline
  - Headings (H1, H2, Paragraph)
  - Bullet and numbered lists
  - Links and tables
- **Background**: None, Color, or Image
- **Height**: Auto or custom
- **Padding**: Custom padding (e.g., 20px, 1rem 2rem)
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Paragraphs, articles, descriptions, content sections

---

### 3. Image Block

Displays images with optional captions.

**Settings**:
- **Image URL or Path**: Enter image path or upload
- **Alt Text**: Description for accessibility
- **Caption**: Optional text below image
- **Width**: Full, Half, or One Third
- **Custom CSS Classes**: Add your own CSS classes

**Upload Options**:
- Click the upload area to select a file
- Drag and drop images onto the upload area
- Images are stored in your storage directory

**Best For**: Photos, illustrations, graphics, hero images

---

### 4. Button Block

Creates clickable buttons with various styles.

**Settings**:
- **Button Text**: Text displayed on button
- **URL**: Link destination
- **Link Target**: Same window or new window
- **Button Style**: Primary, Secondary, Danger, Success, Warning, Outline, or Link
- **Button Position**: Left, Center, or Right
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Call-to-action buttons, links, navigation

---

### 5. Video Block

Embeds videos from YouTube, Vimeo, or self-hosted files.

**Settings**:
- **Video Type**: YouTube, Vimeo, or Self-Hosted
- **Video URL**: Paste YouTube/Vimeo URL or file path
- **Autoplay**: Start playing automatically
- **Loop**: Repeat video continuously
- **Muted**: Start without sound
- **Custom CSS Classes**: Add your own CSS classes

**YouTube/Vimeo**:
- Paste the full URL (e.g., `https://youtube.com/watch?v=...`)
- The system extracts the video ID automatically

**Self-Hosted**:
- Enter the path to your video file
- Supports MP4 format

**Best For**: Tutorials, promotional videos, embedded content

---

### 6. Gallery Block

Displays multiple images in a grid or slider.

**Settings**:
- **Display Type**: Grid or Slider
- **Autoplay**: Auto-advance slider (slider only)
- **Images**: Add multiple images with:
  - Image URL
  - Alt text for each image
- **Custom CSS Classes**: Add your own CSS classes

**Adding Images**:
- Click the upload area to select multiple files
- Or manually add image URLs
- Click "Add Image" to add more entries
- Remove images with the trash icon

**Best For**: Product galleries, photo collections, portfolios

---

### 7. Divider Block

Creates horizontal lines to separate content.

**Settings**:
- **Line Style**: Solid, Dashed, or Dotted
- **Color**: Choose line color
- **Width**: Full Width or Half Width
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Section separators, visual breaks

---

### 8. Spacer Block

Adds empty space between blocks.

**Settings**:
- **Size**: Small (20px), Medium (40px), Large (60px), Extra Large (80px), or Custom
- **Height**: Use slider or enter custom value (10px-200px)
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Adding breathing room, spacing sections

---

### 9. Code/HTML Block

Inserts custom HTML, CSS, or JavaScript code.

**⚠️ Warning**: Use with caution. This allows direct code execution.

**Settings**:
- **Code/HTML**: Enter your code directly
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Custom widgets, embedded scripts, advanced customization

---

### 10. Map Block

Displays a location on a map (requires Google Maps API setup).

**Settings**:
- **Address**: Enter a street address
- **Latitude/Longitude**: Or use coordinates
- **Zoom Level**: 1 (world view) to 20 (street view)
- **Custom CSS Classes**: Add your own CSS classes

**Note**: You'll need to configure Google Maps API in your application settings.

**Best For**: Contact pages, location finders, event venues

---

### 11. Testimonial Block

Displays customer reviews or testimonials.

**Settings**:
- **Quote**: The testimonial text
- **Author Name**: Person giving the testimonial
- **Company/Source**: Their company or affiliation
- **Author Photo**: Upload or enter image URL
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Customer reviews, quotes, social proof

---

### 12. Hero Section Block

Creates a large, eye-catching banner section.

**Settings**:
- **Heading**: Main headline (required)
- **Subheading**: Secondary text
- **Background Type**: Image, Video, or Color
- **Background Image/Video/Color**: Configure based on type
- **Overlay Color**: Color overlay on background
- **Overlay Opacity**: 0.0 (transparent) to 1.0 (opaque)
- **Button Text**: Optional call-to-action button
- **Button URL**: Where button links to
- **Button Style**: CSS class or identifier
- **Button Target**: Same window or new window
- **Alignment**: Left, Center, or Right
- **Height**: Small, Medium, Large, or Full Screen
- **Text Color**: Color for heading and subheading
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Landing pages, homepage banners, promotional sections

---

### 13. Two Column Block

Creates a two-column layout for side-by-side content.

**Settings**:
- **Column 1 & Column 2**: Each column can contain nested blocks
- Click "Add Block" in a column to add content
- **Custom CSS Classes**: Add your own CSS classes

**Nested Blocks**:
- Add any block type inside columns
- Edit nested blocks by clicking the edit icon
- Remove nested blocks with the trash icon

**Best For**: Comparing content, side-by-side layouts, multi-column text

---

### 14. Three Column Block

Creates a three-column layout for side-by-side content.

**Settings**:
- **Column 1, 2 & 3**: Each column can contain nested blocks
- Click "Add Block" in a column to add content
- **Custom CSS Classes**: Add your own CSS classes

**Best For**: Feature lists, product grids, multi-column content

---

## Page Settings

Access Page Settings at the bottom of the builder.

### Custom CSS Tab

Add custom CSS styles for your page:

1. Enter CSS code in the textarea
2. Styles are injected into the page's `<style>` tag
3. Use `!important` to override default styles if needed

**Example**:
```css
.my-custom-class {
    font-size: 18px;
    color: #333;
}
```

### Background Colors Tab

**Body Background Color**:
- Sets the background color for the entire page
- Use the color picker or enter hex code (e.g., `#ffffff`)

**Card/Blocks Background Color**:
- Sets the background color for block containers
- Helps create visual separation

### Performance Tab

View performance metrics for your page:

**Performance Score**: Overall page performance rating
- **Excellent** (90-100): Great performance
- **Good** (70-89): Good performance
- **Fair** (50-69): Acceptable performance
- **Poor** (<50): Needs optimization

**Block Metrics**:
- **Total Blocks**: Number of blocks on the page
- **Complexity**: Low, Medium, or High

**Image Metrics**:
- **Total Images**: Number of images used
- **Est. Total Size**: Estimated combined image size
- **Warnings**: Issues with image optimization

**Load Time Estimate**:
- Estimated page load time
- Shows estimates for Fast 3G and 4G connections

**Warnings & Suggestions**:
- Performance issues detected
- Optimization recommendations

---

## Preview & Publishing

### Previewing Your Page

1. Click the **Preview** button (or press `Ctrl+P` / `Cmd+P`)
2. Your page opens in a new tab
3. See exactly how visitors will see it
4. Custom CSS and background colors are applied

**What Preview Shows**:
- All blocks rendered as they'll appear
- Custom CSS styles applied
- Background colors applied
- Responsive layout behavior

### Saving Your Work

**Auto-Save**:
- Changes are automatically saved as you work
- Watch the status indicator for save status
- No need to manually save unless you want to

**Manual Save**:
- Click **Save** to save immediately
- Use this before making major changes
- Or when you want to ensure your work is saved

### Publishing Your Page

**Save & Publish**:
1. Click the dropdown arrow next to Save
2. Select **"Save & Publish"**
3. Your page becomes live and visible to visitors

**Unpublishing**:
1. Click the dropdown arrow next to Save
2. Select **"Unpublish"**
3. Your page is taken offline but not deleted

**Note**: You can edit published pages. Changes won't be visible until you save them.

---

## Tips & Best Practices

### Content Organization

1. **Plan Your Layout**: Sketch your page structure before building
2. **Use Headings**: Create clear hierarchy with heading blocks
3. **Add Spacers**: Use spacer blocks for better visual flow
4. **Group Related Content**: Use column blocks for related items

### Performance

1. **Optimize Images**: Compress images before uploading
2. **Limit Block Count**: Too many blocks can slow down pages
3. **Use Custom CSS Wisely**: Avoid excessive custom styles
4. **Check Performance Tab**: Monitor your page's performance score

### Accessibility

1. **Add Alt Text**: Always include alt text for images
2. **Use Proper Headings**: Follow heading hierarchy (H1 → H2 → H3)
3. **Descriptive Links**: Use clear button text and link descriptions
4. **Color Contrast**: Ensure text is readable against backgrounds

### Design Tips

1. **Consistent Spacing**: Use spacer blocks consistently
2. **Color Harmony**: Use complementary colors
3. **Readable Fonts**: Keep text sizes readable
4. **Mobile First**: Test on mobile devices regularly

### Workflow Tips

1. **Save Frequently**: Don't rely only on auto-save
2. **Use Preview**: Check your work often
3. **Lock Important Blocks**: Prevent accidental changes
4. **Add Notes**: Document your decisions with block notes
5. **Use Visibility Rules**: Automate content updates

---

## Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Ctrl+S` / `Cmd+S` | Save page |
| `Ctrl+P` / `Cmd+P` | Preview page |
| `Ctrl+Z` / `Cmd+Z` | Undo last action |
| `Ctrl+Y` / `Cmd+Y` | Redo last action |
| `Ctrl+C` / `Cmd+C` | Copy selected block |
| `Ctrl+V` / `Cmd+V` | Paste copied block |

---

## Troubleshooting

### Common Issues

**Blocks Not Saving**
- Check your internet connection
- Look at the auto-save status indicator
- Try manually saving with the Save button
- Refresh the page and try again

**Preview Not Working**
- Ensure you've saved your changes first
- Check browser console for errors
- Try a different browser
- Clear browser cache

**Images Not Displaying**
- Verify image paths are correct
- Check that images are uploaded to storage
- Ensure image URLs start with `/storage/` or are full URLs
- Check file permissions

**Custom CSS Not Applying**
- Ensure CSS syntax is correct
- Use `!important` to override default styles
- Check for CSS conflicts
- Verify styles are in the Custom CSS tab

**Blocks Not Dragging**
- Ensure block is not locked
- Check that you're clicking the grip icon (⋮⋮)
- Try refreshing the page
- Check browser console for JavaScript errors

**Performance Issues**
- Reduce number of blocks
- Optimize images (compress, resize)
- Remove unused custom CSS
- Check Performance tab for specific issues

### Getting Help

If you encounter issues:

1. Check the browser console for error messages
2. Verify all required fields are filled
3. Try saving and refreshing the page
4. Contact your system administrator if problems persist

---

## Advanced Features

### Custom CSS Classes

Add custom CSS classes to any block:

1. Open the block's edit form
2. Find the "Custom CSS Classes" field
3. Enter class names separated by spaces (e.g., `my-class another-class`)
4. Define these classes in the Page Settings → Custom CSS tab

**Example**:
```css
.my-class {
    border: 2px solid blue;
    padding: 20px;
}
```

### Visibility Rules

Control when blocks appear:

- **Start Date**: Block becomes visible after this date/time
- **End Date**: Block becomes hidden after this date/time
- **Both Dates**: Block visible only between the two dates
- **No Dates**: Block always visible (if enabled)

**Use Cases**:
- Limited-time promotions
- Event announcements
- Seasonal content
- Time-sensitive information

### Nested Blocks

Column blocks (Two Column, Three Column) support nested blocks:

- Add any block type inside columns
- Edit nested blocks individually
- Remove nested blocks independently
- Nested blocks inherit column width

---

## Conclusion

You now have a complete understanding of the Page Builder! Remember:

- **Experiment**: Try different block combinations
- **Preview Often**: See your changes in real-time
- **Save Regularly**: Don't lose your work
- **Use Performance Tab**: Keep your pages fast
- **Add Notes**: Document your decisions

Happy building! 🎉

---

*Last Updated: November 2025*
*Version: 1.0*

