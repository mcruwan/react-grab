# React Grab - Custom Fork Installation

This is a customized fork of [react-grab](https://github.com/aidenybai/react-grab) with enhanced features for AI coding agents.

**Fork Repository**: https://github.com/mcruwan/react-grab.git

## What's Different in This Fork?

### Enhanced Context Output
- **Cleaner HTML**: Filters out noise attributes (data-cursor-*, data-radix-*, data-testid, etc.)
- **Full important attributes**: Never truncates href, src, id, action, placeholder, aria-label
- **Page context**: Shows current URL and page title
- **Ancestor path**: Shows DOM hierarchy with meaningful class names
- **Clean file paths**: Strips system paths, shows just `components/file.tsx`
- **Better child elements**: Shows actual text content instead of `<span ...>`
- **Tailwind formatting**: Groups long class lists by type

### Area Screenshot Feature
- **Drag-to-select**: Click toolbar button or press `Ctrl+Shift+S` to select any screen area
- **Visual feedback**: Dashed pink border, corner circles, real-time dimensions
- **Direct clipboard**: Captured area is automatically copied

### Prompt Prefix (NEW)
- **Auto-prefix**: Automatically adds "User is referring to this element at this location:" to every copy
- **AI agent clarity**: Helps AI agents understand your intent immediately
- **Customizable**: Override with your own prefix message if needed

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

```html
<div class="mb-4 p-4 | bg-white rounded-lg border border-gray-200 shadow-sm | dark:bg-gray-800 dark:border-gray-700">
  <div class="grid grid-cols-5..." ...>
  Search
Active
34
Total Contacts
327
</div>

---
Page: /employers (Employers Management)
Location: div.min-h-screen > main > div.sm:px-6
in EmployerCard (at components/employer-card.tsx)
```

## Configuration

### Prompt Prefix

Every copied element automatically includes a prompt prefix to help AI agents understand context.

**Default prefix:**
```
User is referring to this element at this location:
```

**Default output:**
```
User is referring to this element at this location:

<div class="mb-4 p-4 | bg-white rounded-lg...">
  ...content...
</div>

---
Page: /employers (Employers Management)
Location: div.min-h-screen > main > div.sm:px-6
```

**To customize the prefix** (optional):

```html
<script src="https://cdn.jsdelivr.net/gh/mcruwan/react-grab@main/packages/react-grab/dist/index.global.js"></script>
<script>
  // Override the default prefix if needed
  if (window.__REACT_GRAB__) {
    window.__REACT_GRAB__.setOptions({
      promptPrefix: "Your custom prefix here:"
    });
  }
</script>
```

**To disable the prefix:**
```javascript
window.__REACT_GRAB__.setOptions({ promptPrefix: "" });
```

### For Laravel/Blade (custom prefix)

```html
@if(app()->environment('local'))
<script src="https://cdn.jsdelivr.net/gh/mcruwan/react-grab@main/packages/react-grab/dist/index.global.js"></script>
<script>
  // Optional: Override the default prefix
  document.addEventListener('DOMContentLoaded', function() {
    if (window.__REACT_GRAB__) {
      window.__REACT_GRAB__.setOptions({
        promptPrefix: "Your custom prefix here:"
      });
    }
  });
</script>
@endif
```

### For React/Next.js (custom prefix)

```tsx
import { useEffect } from 'react';

declare global {
  interface Window {
    __REACT_GRAB__?: { setOptions: (opts: { promptPrefix?: string }) => void };
  }
}

export default function App() {
  useEffect(() => {
    // Optional: Override the default prefix
    if (window.__REACT_GRAB__) {
      window.__REACT_GRAB__.setOptions({
        promptPrefix: "Your custom prefix here:"
      });
    }
  }, []);
  
  return <div>...</div>;
}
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

