import {
  isSourceFile,
  normalizeFileName,
  getOwnerStack,
  StackFrame,
} from "bippy/source";
import { isCapitalized } from "../utils/is-capitalized.js";
import { getFiberFromHostInstance, isInstrumentationActive } from "bippy";

const NEXT_INTERNAL_COMPONENT_NAMES = new Set([
  "InnerLayoutRouter",
  "RedirectErrorBoundary",
  "RedirectBoundary",
  "HTTPAccessFallbackErrorBoundary",
  "HTTPAccessFallbackBoundary",
  "LoadingBoundary",
  "ErrorBoundary",
  "InnerScrollAndFocusHandler",
  "ScrollAndFocusHandler",
  "RenderFromTemplateContext",
  "OuterLayoutRouter",
  "body",
  "html",
  "DevRootHTTPAccessFallbackBoundary",
  "AppDevOverlayErrorBoundary",
  "AppDevOverlay",
  "HotReload",
  "Router",
  "ErrorBoundaryHandler",
  "AppRouter",
  "ServerRoot",
  "SegmentStateProvider",
  "RootErrorBoundary",
  "LoadableComponent",
  "MotionDOMComponent",
]);

const REACT_INTERNAL_COMPONENT_NAMES = new Set([
  "Suspense",
  "Fragment",
  "StrictMode",
  "Profiler",
  "SuspenseList",
]);

export const checkIsNextProject = (): boolean => {
  if (typeof document === "undefined") return false;
  return Boolean(
    document.getElementById("__NEXT_DATA__") ||
      document.querySelector("nextjs-portal"),
  );
};

export const checkIsInternalComponentName = (name: string): boolean => {
  if (name.startsWith("_")) return true;
  if (NEXT_INTERNAL_COMPONENT_NAMES.has(name)) return true;
  if (REACT_INTERNAL_COMPONENT_NAMES.has(name)) return true;
  return false;
};

export const checkIsSourceComponentName = (name: string): boolean => {
  if (name.length <= 1) return false;
  if (checkIsInternalComponentName(name)) return false;
  if (!isCapitalized(name)) return false;
  if (name.startsWith("Primitive.")) return false;
  if (name.includes("Provider") && name.includes("Context")) return false;
  return true;
};

export const getStack = async (
  element: Element,
): Promise<StackFrame[] | null> => {
  if (!isInstrumentationActive()) return [];

  try {
    const fiber = getFiberFromHostInstance(element);
    if (!fiber) return null;
    return await getOwnerStack(fiber);
  } catch {
    return null;
  }
};

export const getNearestComponentName = async (
  element: Element,
): Promise<string | null> => {
  if (!isInstrumentationActive()) return null;
  const stack = await getStack(element);
  if (!stack) return null;

  for (const frame of stack) {
    if (frame.functionName && checkIsSourceComponentName(frame.functionName)) {
      return frame.functionName;
    }
  }

  return null;
};

interface GetElementContextOptions {
  maxLines?: number;
}

export const getElementContext = async (
  element: Element,
  options: GetElementContextOptions = {},
): Promise<string> => {
  const { maxLines = 3 } = options;
  const stack = await getStack(element);
  const isNextProject = checkIsNextProject();

  const lines: string[] = [];
  
  // Get component name and file path
  let componentName = '';
  let filePath = '';
  let fileName = '';
  if (stack && stack.length > 0) {
    for (const frame of stack) {
      if (frame.functionName && checkIsSourceComponentName(frame.functionName)) {
        componentName = frame.functionName;
        if (frame.fileName && isSourceFile(frame.fileName)) {
          filePath = cleanFilePath(normalizeFileName(frame.fileName));
          fileName = filePath.split('/').pop() || '';
          if (isNextProject && frame.lineNumber && frame.columnNumber) {
            filePath += `:${frame.lineNumber}:${frame.columnNumber}`;
          }
        }
        break;
      }
    }
  }
  
  // COMPONENT
  if (componentName) {
    lines.push(`COMPONENT: ${componentName}${filePath ? ` (${filePath})` : ''}`);
  }
  
  // ROUTE (with dynamic segments as :id)
  const routePattern = getRoutePattern(window.location.pathname);
  lines.push(`ROUTE: ${routePattern}`);
  
  // PAGE
  const pageTitle = document.title;
  if (pageTitle) {
    lines.push(`PAGE: ${pageTitle}`);
  }
  
  lines.push('');
  
  // DOM PATH
  const domPath = getDomPath(element);
  lines.push(`DOM PATH: ${domPath}`);
  
  // ELEMENT (opening tag with full class, no content)
  const elementTag = getElementTagFull(element);
  lines.push(`ELEMENT: ${elementTag}`);
  
  lines.push('');
  
  // SEARCH FOR
  const searchTerms: string[] = [];
  if (componentName) {
    searchTerms.push(componentName);
  }
  if (fileName) {
    searchTerms.push(fileName);
  }
  
  const dataAttrs = extractSearchableDataAttrs(element);
  for (const attr of dataAttrs) {
    searchTerms.push(attr);
  }
  
  if (searchTerms.length > 0) {
    lines.push('SEARCH FOR:');
    for (const term of searchTerms) {
      lines.push(`- ${term}`);
    }
    lines.push('');
  }
  
  // TEXT (key text content for searching)
  const textHints = extractUniqueText(element, 3);
  if (textHints.length > 0) {
    const quotedTexts = textHints.map(t => `"${t}"`).join(', ');
    lines.push(`TEXT: ${quotedTexts}`);
  }

  return lines.join('\n');
};

// Generate DOM path like: div#root > div.container > ul > li[2]
const getDomPath = (element: Element, maxDepth: number = 6): string => {
  const path: string[] = [];
  let current: Element | null = element;
  let depth = 0;
  
  while (current && depth < maxDepth) {
    const tag = current.tagName.toLowerCase();
    if (tag === 'html') break;
    
    let selector = tag;
    
    // Add id if present
    if (current.id) {
      selector += `#${current.id}`;
    } else {
      // Add meaningful class (first non-utility class)
      const className = current.className;
      if (className && typeof className === 'string') {
        const classes = className.split(' ').filter(c => c.trim());
        const meaningfulClass = classes.find(c => 
          !c.startsWith('p-') && !c.startsWith('px-') && !c.startsWith('py-') &&
          !c.startsWith('m-') && !c.startsWith('mx-') && !c.startsWith('my-') &&
          !c.startsWith('pt-') && !c.startsWith('pb-') && !c.startsWith('pl-') && !c.startsWith('pr-') &&
          !c.startsWith('mt-') && !c.startsWith('mb-') && !c.startsWith('ml-') && !c.startsWith('mr-') &&
          !c.startsWith('w-') && !c.startsWith('h-') && !c.startsWith('min-') && !c.startsWith('max-') &&
          !c.startsWith('flex') && !c.startsWith('grid') && !c.startsWith('block') &&
          !c.startsWith('text-') && !c.startsWith('bg-') && !c.startsWith('border') &&
          !c.startsWith('rounded') && !c.startsWith('shadow') && !c.startsWith('overflow') &&
          !c.startsWith('absolute') && !c.startsWith('relative') && !c.startsWith('fixed') &&
          !c.startsWith('top-') && !c.startsWith('left-') && !c.startsWith('right-') && !c.startsWith('bottom-') &&
          !c.startsWith('z-') && !c.startsWith('opacity-') && !c.startsWith('cursor-') &&
          !c.startsWith('transition') && !c.startsWith('duration-') && !c.startsWith('ease-') &&
          !c.startsWith('hover:') && !c.startsWith('focus:') && !c.startsWith('active:') &&
          !c.startsWith('dark:') && !c.startsWith('sm:') && !c.startsWith('md:') && !c.startsWith('lg:') &&
          c.length > 2
        );
        if (meaningfulClass) {
          selector += `.${meaningfulClass}`;
        }
      }
      
      // Add index if there are siblings of same type
      const parent = current.parentElement;
      if (parent && tag !== 'body') {
        const siblings = Array.from(parent.children).filter(c => c.tagName.toLowerCase() === tag);
        if (siblings.length > 1) {
          const index = siblings.indexOf(current);
          selector += `[${index}]`;
        }
      }
    }
    
    path.unshift(selector);
    current = current.parentElement;
    depth++;
  }
  
  return path.join(' > ');
};

// Clean up file paths to remove noise prefixes
const cleanFilePath = (filePath: string): string => {
  let cleaned = filePath;
  // Remove Vite's /@fs/ prefix and Windows/Unix full paths
  cleaned = cleaned.replace(/^\/@fs\/[A-Za-z]:/, '');
  cleaned = cleaned.replace(/^\/[A-Za-z]:/, '');
  // Try to extract just the meaningful part (from src/, components/, app/, pages/, etc.)
  const meaningfulPaths = ['src/', 'components/', 'app/', 'pages/', 'lib/', 'utils/', 'hooks/'];
  for (const prefix of meaningfulPaths) {
    const index = cleaned.indexOf(prefix);
    if (index !== -1) {
      return cleaned.slice(index);
    }
  }
  // Fallback: just get the last few path segments
  const segments = cleaned.split('/').filter(Boolean);
  if (segments.length > 3) {
    return segments.slice(-3).join('/');
  }
  return cleaned;
};

// Attributes to exclude from output (internal/noise)
const EXCLUDED_ATTRIBUTES = new Set([
  'data-cursor-element-id',
  'data-radix-collection-item',
  'data-radix-scroll-area-viewport',
  'data-state',
  'data-orientation',
  'data-slot',
  'data-sidebar',
  'data-collapsible',
  'data-variant',
  'data-side',
  'data-rac',
  'data-testid',
  'data-sentry-component',
  'data-sentry-source-file',
  'data-sentry-element',
]);

// Important attributes that should show full value
const IMPORTANT_ATTRIBUTES = new Set([
  'href',
  'src',
  'action',
  'name',
  'id',
  'type',
  'value',
  'placeholder',
  'aria-label',
  'title',
  'alt',
  'for',
  'method',
]);

// Get ancestor path for context
const getAncestorPath = (element: Element, maxDepth: number = 3): string => {
  const ancestors: string[] = [];
  let current = element.parentElement;
  let depth = 0;
  
  while (current && depth < maxDepth) {
    const tag = current.tagName.toLowerCase();
    if (tag === 'body' || tag === 'html') break;
    
    let identifier = tag;
    if (current.id) {
      identifier += `#${current.id}`;
    } else if (current.className && typeof current.className === 'string') {
      const mainClass = current.className.split(' ').find(c => 
        !c.startsWith('px-') && !c.startsWith('py-') && !c.startsWith('p-') &&
        !c.startsWith('mx-') && !c.startsWith('my-') && !c.startsWith('m-') &&
        !c.startsWith('w-') && !c.startsWith('h-') && !c.startsWith('flex') &&
        !c.startsWith('grid') && !c.startsWith('text-') && !c.startsWith('bg-') &&
        c.length > 2
      );
      if (mainClass) {
        identifier += `.${mainClass}`;
      }
    }
    ancestors.unshift(identifier);
    current = current.parentElement;
    depth++;
  }
  
  return ancestors.length > 0 ? ancestors.join(' > ') : '';
};

// Format Tailwind classes for better readability
const formatClasses = (classString: string): string => {
  if (!classString || classString.length <= 60) return classString;
  
  const classes = classString.split(' ').filter(c => c.trim());
  if (classes.length <= 5) return classString;
  
  // Group by type
  const layout = classes.filter(c => /^(flex|grid|block|inline|hidden|w-|h-|min-|max-|overflow-)/.test(c));
  const spacing = classes.filter(c => /^(p[xytblr]?-|m[xytblr]?-|gap-|space-)/.test(c));
  const visual = classes.filter(c => /^(bg-|text-|border|rounded|shadow|opacity-)/.test(c));
  const other = classes.filter(c => 
    !layout.includes(c) && !spacing.includes(c) && !visual.includes(c)
  );
  
  const parts: string[] = [];
  if (layout.length) parts.push(layout.join(' '));
  if (spacing.length) parts.push(spacing.join(' '));
  if (visual.length) parts.push(visual.join(' '));
  if (other.length) parts.push(other.join(' '));
  
  return parts.join(' | ');
};

export const getHTMLPreview = (element: Element): string => {
  const tagName = element.tagName.toLowerCase();
  if (!(element instanceof HTMLElement)) {
    return `<${tagName} />`;
  }
  const text = element.innerText?.trim() ?? element.textContent?.trim() ?? "";

  let attrsText = "";
  const attributes = Array.from(element.attributes);
  for (const attribute of attributes) {
    const name = attribute.name;
    
    // Skip excluded attributes
    if (EXCLUDED_ATTRIBUTES.has(name)) continue;
    if (name.startsWith('data-cursor-')) continue;
    if (name.startsWith('x-') && !['x-data', 'x-show', 'x-if', 'x-for'].includes(name)) continue;
    
    let value = attribute.value;
    
    // Handle class attribute specially
    if (name === 'class') {
      value = formatClasses(value);
    } else if (!IMPORTANT_ATTRIBUTES.has(name) && value.length > 50) {
      value = `${value.slice(0, 50)}...`;
    }
    
    attrsText += ` ${name}="${value}"`;
  }

  const topElements: Array<Element> = [];
  const bottomElements: Array<Element> = [];
  let foundFirstText = false;

  const childNodes = Array.from(element.childNodes);
  for (const node of childNodes) {
    if (node.nodeType === Node.COMMENT_NODE) continue;

    if (node.nodeType === Node.TEXT_NODE) {
      if (node.textContent && node.textContent.trim().length > 0) {
        foundFirstText = true;
      }
    } else if (node instanceof Element) {
      if (!foundFirstText) {
        topElements.push(node);
      } else {
        bottomElements.push(node);
      }
    }
  }

  const formatElements = (elements: Array<Element>): string => {
    if (elements.length === 0) return "";
    if (elements.length <= 2) {
      return elements
        .map((el) => {
          const tag = el.tagName.toLowerCase();
          const childText = el instanceof HTMLElement ? el.innerText?.trim() : '';
          if (childText && childText.length <= 30 && !childText.includes('\n')) {
            return `<${tag}>${childText}</${tag}>`;
          }
          const id = el.id ? ` id="${el.id}"` : '';
          const cls = el.className && typeof el.className === 'string' 
            ? ` class="${el.className.split(' ').slice(0, 2).join(' ')}${el.className.split(' ').length > 2 ? '...' : ''}"` 
            : '';
          return `<${tag}${id}${cls} ...>`;
        })
        .join("\n  ");
    }
    return `(${elements.length} elements)`;
  };

  let content = "";
  const topElementsStr = formatElements(topElements);
  if (topElementsStr) content += `\n  ${topElementsStr}`;
  if (text.length > 0) {
    const truncatedText = text.length > 150 ? `${text.slice(0, 150)}...` : text;
    content += `\n  ${truncatedText}`;
  }
  const bottomElementsStr = formatElements(bottomElements);
  if (bottomElementsStr) content += `\n  ${bottomElementsStr}`;

  if (content.length > 0) {
    return `<${tagName}${attrsText}>${content}\n</${tagName}>`;
  }
  return `<${tagName}${attrsText} />`;
};

// Get element tag with full class (no content)
const getElementTagFull = (element: Element): string => {
  const tagName = element.tagName.toLowerCase();
  
  const attrs: string[] = [];
  for (const attr of Array.from(element.attributes)) {
    if (EXCLUDED_ATTRIBUTES.has(attr.name) || attr.name.startsWith('data-cursor-')) {
      continue;
    }
    
    if (attr.name === 'class') {
      if (attr.value.trim()) {
        attrs.push(`class="${attr.value}"`);
      }
    } else if (IMPORTANT_ATTRIBUTES.has(attr.name)) {
      attrs.push(`${attr.name}="${attr.value}"`);
    } else if (attr.name.startsWith('data-') && attr.value.length <= 50) {
      attrs.push(`${attr.name}="${attr.value}"`);
    }
  }
  
  const attrsText = attrs.length > 0 ? ' ' + attrs.join(' ') : '';
  return `<${tagName}${attrsText}>`;
};

// Convert URL path to route pattern (e.g., /qs-surveys/5/plan -> /qs-surveys/:id/plan)
const getRoutePattern = (pathname: string): string => {
  if (!pathname || pathname === '/') return '/';
  
  const segments = pathname.split('/').filter(Boolean);
  
  const pattern = segments.map(segment => {
    if (/^\d+$/.test(segment)) return ':id';
    if (/^[a-f0-9-]{20,}$/i.test(segment)) return ':id';
    return segment;
  }).join('/');
  
  return '/' + pattern;
};

// Extract searchable data-* attribute names
const extractSearchableDataAttrs = (element: Element): string[] => {
  const attrs: string[] = [];
  
  const excludedPrefixes = [
    'data-cursor-',
    'data-radix-',
    'data-state',
    'data-orientation',
    'data-slot',
    'data-sentry-',
    'data-testid',
    'data-rac',
  ];
  
  const isExcluded = (name: string): boolean => {
    return excludedPrefixes.some(prefix => name.startsWith(prefix));
  };
  
  if (element.id && element.id.length > 2) {
    attrs.push(`id="${element.id}"`);
  }
  
  for (const attr of Array.from(element.attributes)) {
    if (attrs.length >= 5) break;
    
    if (attr.name.startsWith('data-') && !isExcluded(attr.name)) {
      attrs.push(attr.name);
    }
  }
  
  return attrs;
};

// Extract unique searchable text from element
const extractUniqueText = (element: Element, maxItems: number = 3): string[] => {
  const texts: string[] = [];
  
  if (element instanceof HTMLElement) {
    const placeholder = element.getAttribute('placeholder');
    if (placeholder && placeholder.length > 3 && placeholder.length < 50) {
      texts.push(placeholder);
    }
    
    const ariaLabel = element.getAttribute('aria-label');
    if (ariaLabel && ariaLabel.length > 3 && ariaLabel.length < 50) {
      texts.push(ariaLabel);
    }
  }
  
  const headings = Array.from(element.querySelectorAll('h1, h2, h3, h4, h5, h6'));
  for (const heading of headings) {
    const text = heading.textContent?.trim();
    if (text && text.length > 2 && text.length < 40 && !texts.includes(text)) {
      texts.push(text);
      if (texts.length >= maxItems) return texts;
    }
  }
  
  const buttons = Array.from(element.querySelectorAll('button, [role="button"]'));
  for (const btn of buttons) {
    const text = btn.textContent?.trim();
    if (text && text.length > 2 && text.length < 30 && !texts.includes(text)) {
      texts.push(text);
      if (texts.length >= maxItems) return texts;
    }
  }
  
  const labels = Array.from(element.querySelectorAll('label'));
  for (const label of labels) {
    const text = label.textContent?.trim();
    if (text && text.length > 2 && text.length < 40 && !texts.includes(text)) {
      texts.push(text);
      if (texts.length >= maxItems) return texts;
    }
  }
  
  if (texts.length === 0 && element instanceof HTMLElement) {
    const innerText = element.innerText?.trim();
    if (innerText) {
      const firstLine = innerText.split('\n')[0]?.trim();
      if (firstLine && firstLine.length > 3 && firstLine.length < 50) {
        texts.push(firstLine);
      }
    }
  }
  
  return texts.slice(0, maxItems);
};

