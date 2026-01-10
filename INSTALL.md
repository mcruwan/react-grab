# React Grab - Custom Fork Installation

This is a customized fork of [react-grab](https://github.com/aidenybai/react-grab) with enhanced features for AI coding agents.

**Fork Repository**: https://github.com/mcruwan/react-grab.git

## What's Different in This Fork?

### AI Agent Optimized Output Format
- **Boxed format**: Clear `ELEMENT REFERENCE` wrapper tells AI it's tool output
- **Page URL**: Shows route path for file location hints
- **Searchable text**: Extracts headings, buttons, labels for grep-able strings
- **Class patterns**: Shows distinctive CSS classes (not spacing utilities)
- **Route hints**: Converts `/surveys/5/plan` to `surveys/*/plan` for searching
- **Component stack**: Shows React component names and file paths (when available)

### Clean HTML Preview
- **Filters noise**: Removes data-cursor-*, data-radix-*, data-testid, etc.
- **Full attributes**: Never truncates href, src, id, placeholder, aria-label
- **Tailwind grouping**: Long class lists grouped by type (layout | spacing | visual)
- **Smart children**: Shows actual text content instead of `<span ...>`

### Area Screenshot Feature
- **Drag-to-select**: Click toolbar button or press `Ctrl+Shift+S` to select any screen area
- **Visual feedback**: Dashed pink border, corner circles, real-time dimensions
- **Direct clipboard**: Captured area is automatically copied

## Installation

### For Laravel/Blade Projects

#### Option 1: Use Built File from Fork (Recommended)

1. **Clone and build the fork**:
```bash
git clone https://github.com/mcruwan/react-grab.git
cd react-grab
pnpm install
cd packages/react-grab
pnpm run css:build
NODE_ENV=production pnpm exec tsup
```

2. **Copy to your Laravel project**:
```bash
cp packages/react-grab/dist/index.global.js /path/to/your/laravel/public/js/react-grab.js
```

3. **Add to your Blade layout** (e.g., `resources/views/layouts/app.blade.php`):
```html
@if(app()->environment('local'))
<script src="{{ asset('js/react-grab.js') }}"></script>
@endif
```

#### Option 2: Use CDN (jsDelivr)

Once you push changes to your fork, you can use jsDelivr CDN:

```html
@if(app()->environment('local'))
<script src="https://cdn.jsdelivr.net/gh/mcruwan/react-grab@main/packages/react-grab/dist/index.global.js"></script>
@endif
```

### For Next.js Projects

#### App Router (`app/layout.tsx`)

```tsx
import Script from "next/script";

export default function RootLayout({ children }) {
  return (
    <html>
      <head>
        {process.env.NODE_ENV === "development" && (
          <Script
            src="https://cdn.jsdelivr.net/gh/mcruwan/react-grab@main/packages/react-grab/dist/index.global.js"
            crossOrigin="anonymous"
            strategy="beforeInteractive"
          />
        )}
      </head>
      <body>{children}</body>
    </html>
  );
}
```

#### Pages Router (`pages/_document.tsx`)

```tsx
import { Html, Head, Main, NextScript } from "next/document";
import Script from "next/script";

export default function Document() {
  return (
    <Html lang="en">
      <Head>
        {process.env.NODE_ENV === "development" && (
          <Script
            src="https://cdn.jsdelivr.net/gh/mcruwan/react-grab@main/packages/react-grab/dist/index.global.js"
            crossOrigin="anonymous"
            strategy="beforeInteractive"
          />
        )}
      </Head>
      <body>
        <Main />
        <NextScript />
      </body>
    </Html>
  );
}
```

### For Vite Projects

**index.html**:
```html
<!doctype html>
<html lang="en">
  <head>
    <script type="module">
      if (import.meta.env.DEV) {
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/gh/mcruwan/react-grab@main/packages/react-grab/dist/index.global.js';
        document.head.appendChild(script);
      }
    </script>
  </head>
  <body>
    <div id="root"></div>
    <script type="module" src="/src/main.tsx"></script>
  </body>
</html>
```

### For Any HTML Project

Just add this to your `<head>`:

```html
<script src="https://cdn.jsdelivr.net/gh/mcruwan/react-grab@main/packages/react-grab/dist/index.global.js"></script>
```

## Usage

### Element Selection
1. **Hold Alt** (or Option on Mac) and hover over any element
2. **Press Ctrl+C** (or Cmd+C on Mac) to copy element context
3. **Paste** into your AI coding agent (Cursor, Claude, etc.)

### Area Screenshot
1. **Click the crop icon** in the toolbar (bottom-right)
   - Or press **Ctrl+Shift+S**
2. **Drag** to select the area you want to capture
3. **Release** to capture and copy to clipboard
4. **Press Esc** to cancel

### Output Example

```
┌─ ELEMENT REFERENCE (from react-grab) ─────────────────┐

Page: /employers

<div class="mb-4 p-4 | bg-white rounded-lg border border-gray-200 shadow-sm | dark:bg-gray-800 dark:border-gray-700">
  <div class="grid grid-cols-5..." ...>
  Search
  Active 34
  Total Contacts 327
</div>

Find in codebase:
• Text: "Search", "Total Contacts", "Active"
• Classes: "bg-white rounded-lg border-gray-200 shadow-sm"
• Route: employers
• Component: EmployerCard (components/employer-card.tsx)

└───────────────────────────────────────────────────────┘
```

**Why this format works for AI agents:**
1. **Clear boundaries** - AI knows this is structured tool data, not conversation
2. **Searchable hints** - Can grep for text strings, class patterns, or route names
3. **No guessing** - Route pattern helps narrow down which files to check

## Configuration

### Optional: Custom Prompt Prefix

The boxed format already tells AI agents this is an element reference, but you can add a custom prefix if needed:

```javascript
// Add prefix before the element reference
window.__REACT_GRAB__.setOptions({
  promptPrefix: "Please modify this element:"
});
```

**Result with prefix:**
```
Please modify this element:

┌─ ELEMENT REFERENCE (from react-grab) ─────────────────┐
Page: /employers
...
└───────────────────────────────────────────────────────┘
```

### Runtime Configuration

Access via browser console or in code:

```javascript
// Set options
window.__REACT_GRAB__.setOptions({
  promptPrefix: "Custom prefix:",
  maxContextLines: 5,
});
```

## Building from Source

If you want to make your own modifications:

```bash
# Clone the fork
git clone https://github.com/mcruwan/react-grab.git
cd react-grab

# Install dependencies
pnpm install

# Build CSS
cd packages/react-grab
pnpm run css:build

# Build the package
NODE_ENV=production pnpm exec tsup

# Output will be in packages/react-grab/dist/index.global.js
```

## Testing Locally

```bash
# Start the test playground
cd packages/vite-playground
pnpm dev

# Open http://localhost:5173
```

## Troubleshooting

### Script Not Loading
- Check browser console for errors
- Verify the script URL is accessible
- Make sure you're in development/local environment

### Features Not Working
- Refresh the page after adding the script
- Check if another extension is blocking the script
- Try disabling other browser extensions temporarily

### Area Screenshot Permission Dialog
- This is a browser security requirement for screen capture
- You must click "Allow" each time (cannot be bypassed)
- This is normal behavior for the `getDisplayMedia()` API

## Support

- **Original Project**: https://github.com/aidenybai/react-grab
- **This Fork**: https://github.com/mcruwan/react-grab
- **Issues**: Report issues specific to this fork at https://github.com/mcruwan/react-grab/issues

## License

MIT License - Same as the original react-grab project

