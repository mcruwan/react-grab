# UI Design Guide - SS Data Application

## Design Philosophy

**Simple, Clean, Light, Modern**

This application follows a minimalist design approach with:
- Light color palette (whites, grays, soft blues)
- Generous white space
- Clean typography
- Subtle shadows and borders
- Modern, professional appearance

---

## Color Palette

### Primary Colors
- **Primary Blue**: `#2563EB` (blue-600) - Main actions, links, highlights
- **Primary Hover**: `#1D4ED8` (blue-700) - Hover states
- **Primary Light**: `#DBEAFE` (blue-100) - Backgrounds, highlights

### Neutral Colors
- **Background**: `#F9FAFB` (gray-50) - Main page background
- **White**: `#FFFFFF` - Cards, containers
- **Text Primary**: `#111827` (gray-900) - Main text
- **Text Secondary**: `#6B7280` (gray-500) - Secondary text
- **Border**: `#E5E7EB` (gray-200) - Borders, dividers

### Status Colors
- **Success**: `#10B981` (green-500) with `#D1FAE5` (green-100) background
- **Error**: `#EF4444` (red-500) with `#FEE2E2` (red-100) background
- **Warning**: `#F59E0B` (amber-500) with `#FEF3C7` (amber-100) background
- **Info**: `#3B82F6` (blue-500) with `#DBEAFE` (blue-100) background

---

## Typography

### Font Family
- **Primary**: Inter (from Google Fonts)
- **Fallback**: System fonts (ui-sans-serif, system-ui, sans-serif)

### Font Sizes
- **Heading 1**: `text-3xl font-bold` (30px, bold)
- **Heading 2**: `text-2xl font-semibold` (24px, semibold)
- **Heading 3**: `text-xl font-semibold` (20px, semibold)
- **Body**: `text-base` (16px, regular)
- **Small**: `text-sm` (14px, regular)
- **Extra Small**: `text-xs` (12px, regular)

### Font Weights
- **Regular**: `font-normal` (400)
- **Medium**: `font-medium` (500)
- **Semibold**: `font-semibold` (600)
- **Bold**: `font-bold` (700)

---

## Spacing System

Use Tailwind's spacing scale:
- **xs**: `p-2` (8px)
- **sm**: `p-3` (12px)
- **md**: `p-4` (16px)
- **lg**: `p-6` (24px)
- **xl**: `p-8` (32px)

**Container Padding**: `px-4 sm:px-6 lg:px-8`
**Section Spacing**: `py-6` or `py-8`

---

## Component Styles

### Buttons

#### Primary Button
```blade
<button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
    Primary Action
</button>
```

#### Secondary Button
```blade
<button class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
    Secondary Action
</button>
```

#### Danger Button
```blade
<button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
    Delete
</button>
```

#### Link Button
```blade
<a href="#" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
    Link Text
</a>
```

---

### Cards

#### Standard Card
```blade
<div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
    <!-- Card content -->
</div>
```

#### Card with Header
```blade
<div class="bg-white rounded-lg border border-gray-200 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Card Title</h3>
    </div>
    <div class="px-6 py-4">
        <!-- Card content -->
    </div>
</div>
```

---

### Forms

#### Input Fields
```blade
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Label
    </label>
    <input 
        type="text" 
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors"
        placeholder="Enter text..."
    >
    @error('field')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
```

#### Select Dropdown
```blade
<select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors">
    <option>Select option</option>
</select>
```

#### Textarea
```blade
<textarea 
    rows="4"
    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors resize-vertical"
></textarea>
```

#### Checkbox
```blade
<label class="flex items-center">
    <input 
        type="checkbox" 
        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
    >
    <span class="ml-2 text-sm text-gray-700">Checkbox label</span>
</label>
```

---

### Tables

#### Standard Table
```blade
<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Column 1
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Column 2
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    Data 1
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    Data 2
                </td>
            </tr>
        </tbody>
    </table>
</div>
```

---

### Alerts / Notifications

#### Success Alert
```blade
<div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
    Success message here
</div>
```

#### Error Alert
```blade
<div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
    Error message here
</div>
```

#### Info Alert
```blade
<div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg">
    Info message here
</div>
```

---

### Badges / Tags

```blade
<!-- Success Badge -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
    Active
</span>

<!-- Warning Badge -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
    Pending
</span>

<!-- Info Badge -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
    New
</span>
```

---

### Modals (with Alpine.js)

```blade
<div x-data="{ open: false }">
    <button @click="open = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
        Open Modal
    </button>
    
    <div 
        x-show="open"
        @click.away="open = false"
        x-transition
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4" @click.stop>
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Modal Title</h3>
            </div>
            <div class="px-6 py-4">
                <!-- Modal content -->
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button @click="open = false" class="px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                    Cancel
                </button>
                <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>
```

---

### Page Layout Structure

**Wide Layout (Default for Data-Heavy Pages)**

The application uses a full-width layout to accommodate many data columns:

```blade
@extends('layouts.app')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Page Title</h1>
        <p class="mt-2 text-sm text-gray-500">Page description or subtitle</p>
    </div>
    
    <!-- Content Section -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <!-- Your content here -->
    </div>
</div>
@endsection
```

**Note:** Use `w-full` instead of `max-w-7xl` for pages with data tables that need to display many columns.

---

## Design Principles

### 1. White Space
- Use generous padding and margins
- Don't overcrowd elements
- Let content breathe

### 2. Consistency
- Use the same spacing scale throughout
- Maintain consistent border radius (rounded-lg = 8px)
- Keep shadow styles consistent (shadow-sm)

### 3. Hierarchy
- Use font sizes and weights to establish hierarchy
- Use color contrast to guide attention
- Group related elements together

### 4. Accessibility
- Maintain sufficient color contrast (WCAG AA)
- Use semantic HTML
- Ensure interactive elements are keyboard accessible

### 5. Responsiveness
- Mobile-first approach
- Use Tailwind's responsive prefixes (sm:, md:, lg:)
- Test on multiple screen sizes

### 6. Wide Data Tables
- Use full-width layout (`w-full`) for data-heavy pages
- Implement sticky first column for better navigation
- Use horizontal scrolling with proper overflow handling
- Set minimum column widths for readability
- Use `whitespace-nowrap` to prevent text wrapping in cells

---

## Common Patterns

### Page with Sidebar
```blade
<div class="flex">
    <aside class="w-64 bg-white border-r border-gray-200 p-6">
        <!-- Sidebar content -->
    </aside>
    <main class="flex-1 p-6">
        <!-- Main content -->
    </main>
</div>
```

### Two-Column Layout
```blade
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <!-- Column 1 -->
    </div>
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <!-- Column 2 -->
    </div>
</div>
```

### Action Bar (with buttons)
```blade
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-semibold text-gray-900">Section Title</h2>
    <div class="flex space-x-3">
        <button class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-lg">
            Secondary
        </button>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            Primary
        </button>
    </div>
</div>
```

### Wide Data Table (with Sticky Column)
```blade
<div class="overflow-x-auto -mx-4 sm:-mx-6 lg:-mx-8">
    <div class="inline-block min-w-full align-middle">
        <div class="overflow-hidden shadow-sm ring-1 ring-black ring-opacity-5">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="sticky left-0 z-10 bg-gray-50 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-200">
                            Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[200px]">
                            Column 2
                        </th>
                        <!-- More columns... -->
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50 transition-colors bg-white group">
                        <td class="sticky left-0 z-10 bg-white group-hover:bg-gray-50 px-6 py-4 whitespace-nowrap border-r border-gray-200 transition-colors">
                            Name Data
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            Column 2 Data
                        </td>
                        <!-- More cells... -->
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
```

**Key Features:**
- `sticky left-0 z-10` - Makes first column stick to left when scrolling
- `min-w-[200px]` - Sets minimum column width for readability
- `whitespace-nowrap` - Prevents text wrapping in cells
- `-mx-4 sm:-mx-6 lg:-mx-8` - Negative margins for full-width scrolling
- `group` and `group-hover` - Ensures sticky column matches row hover state

---

## Tailwind Configuration

The app uses Tailwind CSS v4. Key utilities:
- `rounded-lg` - 8px border radius
- `shadow-sm` - Subtle shadow
- `border-gray-200` - Light borders
- `bg-gray-50` - Light background
- `text-gray-900` - Dark text
- `text-gray-500` - Secondary text

---

## Quick Reference

### Spacing
- Container (Wide): `w-full px-4 sm:px-6 lg:px-8` - For data-heavy pages with many columns
- Container (Centered): `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` - For content-focused pages
- Section: `py-6` or `py-8`
- Card padding: `p-6`

### Colors
- Primary: `bg-blue-600`, `text-blue-600`
- Background: `bg-gray-50`
- White: `bg-white`
- Border: `border-gray-200`

### Typography
- Heading: `text-2xl font-semibold text-gray-900`
- Body: `text-base text-gray-700`
- Small: `text-sm text-gray-500`

### Shadows
- Card: `shadow-sm`
- Hover: `hover:shadow-md`

---

**Remember**: Keep it simple, clean, and consistent!

