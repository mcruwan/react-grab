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
  const html = getHTMLPreview(element);
  const stack = await getStack(element);
  const isNextProject = checkIsNextProject();

  // Build context parts
  const contextParts: string[] = [];
  
  // Add page context
  const pageContext = getPageContext();
  if (pageContext) {
    contextParts.push(pageContext);
  }
  
  // Add ancestor context  
  const ancestorContext = getAncestorContext(element);
  if (ancestorContext) {
    contextParts.push(ancestorContext);
  }

  const stackContext: string[] = [];
  if (stack && stack.length > 0) {
    for (const frame of stack) {
      if (stackContext.length >= maxLines) break;

      if (
        frame.isServer &&
        (!frame.functionName || checkIsSourceComponentName(frame.functionName))
      ) {
        stackContext.push(
          `in ${frame.functionName || "<anonymous>"} (at Server)`,
        );
        continue;
      }
      if (frame.fileName && isSourceFile(frame.fileName)) {
        let line = "in ";
        const hasComponentName =
          frame.functionName && checkIsSourceComponentName(frame.functionName);

        if (hasComponentName) {
          line += `${frame.functionName} (at `;
        }

        line += cleanFilePath(normalizeFileName(frame.fileName));

        // HACK: bundlers like vite mess up the line number and column number
        if (isNextProject && frame.lineNumber && frame.columnNumber) {
          line += `:${frame.lineNumber}:${frame.columnNumber}`;
        }

        if (hasComponentName) {
          line += `)`;
        }

        stackContext.push(line);
      }
    }
  }
  
  if (stackContext.length > 0) {
    contextParts.push(stackContext.join('\n'));
  }

  // Combine all parts
  const contextSection = contextParts.length > 0 
    ? `\n\n---\n${contextParts.join('\n')}`
    : '';

  return `${html}${contextSection}`;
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

// Get current page context
export const getPageContext = (): string => {
  const url = window.location.pathname;
  const title = document.title;
  return `Page: ${url}${title ? ` (${title})` : ''}`;
};

// Get ancestor context for the element
export const getAncestorContext = (element: Element): string => {
  const path = getAncestorPath(element);
  return path ? `Location: ${path}` : '';
};
