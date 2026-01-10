import { createSignal, createEffect, onCleanup, Show } from "solid-js";
import type { Component } from "solid-js";
import { Z_INDEX_OVERLAY_CANVAS } from "../constants.js";
import type { ElementBounds } from "../utils/capture-screenshot.js";

interface AreaSelectionOverlayProps {
  isActive: boolean;
  onSelectionComplete: (bounds: ElementBounds) => void;
  onCancel: () => void;
}

interface SelectionRect {
  startX: number;
  startY: number;
  endX: number;
  endY: number;
}

const OVERLAY_BG_COLOR = "rgba(0, 0, 0, 0.5)";
const SELECTION_BORDER_COLOR = "#d239c0";
const CROSSHAIR_COLOR = "rgba(210, 57, 192, 0.7)";

export const AreaSelectionOverlay: Component<AreaSelectionOverlayProps> = (props) => {
  const [isSelecting, setIsSelecting] = createSignal(false);
  const [selectionRect, setSelectionRect] = createSignal<SelectionRect | null>(null);
  const [mousePos, setMousePos] = createSignal({ x: 0, y: 0 });

  const getCanvasBounds = (): ElementBounds => {
    const rect = selectionRect();
    if (!rect) return { x: 0, y: 0, width: 0, height: 0 };

    const x = Math.min(rect.startX, rect.endX);
    const y = Math.min(rect.startY, rect.endY);
    const width = Math.abs(rect.endX - rect.startX);
    const height = Math.abs(rect.endY - rect.startY);

    return { x, y, width, height };
  };

  const handleMouseDown = (event: MouseEvent) => {
    if (event.button !== 0) return;
    
    setIsSelecting(true);
    setSelectionRect({
      startX: event.clientX,
      startY: event.clientY,
      endX: event.clientX,
      endY: event.clientY,
    });
  };

  const handleMouseMove = (event: MouseEvent) => {
    setMousePos({ x: event.clientX, y: event.clientY });
    
    if (isSelecting()) {
      setSelectionRect((prev) => {
        if (!prev) return null;
        return {
          ...prev,
          endX: event.clientX,
          endY: event.clientY,
        };
      });
    }
  };

  const handleMouseUp = () => {
    if (!isSelecting()) return;
    
    const bounds = getCanvasBounds();
    setIsSelecting(false);
    setSelectionRect(null);
    
    if (bounds.width > 10 && bounds.height > 10) {
      props.onSelectionComplete(bounds);
    }
  };

  createEffect(() => {
    if (!props.isActive) return;

    const handleKeyDown = (event: KeyboardEvent) => {
      if (event.key === "Escape") {
        event.preventDefault();
        event.stopPropagation();
        setIsSelecting(false);
        setSelectionRect(null);
        props.onCancel();
      }
    };

    window.addEventListener("keydown", handleKeyDown, { capture: true });

    onCleanup(() => {
      window.removeEventListener("keydown", handleKeyDown, { capture: true });
      setIsSelecting(false);
      setSelectionRect(null);
    });
  });

  const bounds = () => getCanvasBounds();

  return (
    <Show when={props.isActive}>
      {/* Full screen overlay to capture events */}
      <div
        style={{
          position: "fixed",
          top: "0",
          left: "0",
          width: "100vw",
          height: "100vh",
          cursor: "crosshair",
          "z-index": String(Z_INDEX_OVERLAY_CANVAS + 10),
          "user-select": "none",
        }}
        onMouseDown={handleMouseDown}
        onMouseMove={handleMouseMove}
        onMouseUp={handleMouseUp}
      >
        {/* Dark overlay with cutout for selection */}
        <svg
          width="100%"
          height="100%"
          style={{
            position: "absolute",
            top: "0",
            left: "0",
            "pointer-events": "none",
          }}
        >
          <defs>
            <mask id="area-selection-mask">
              <rect width="100%" height="100%" fill="white" />
              <Show when={selectionRect()}>
                <rect
                  x={bounds().x}
                  y={bounds().y}
                  width={bounds().width}
                  height={bounds().height}
                  fill="black"
                />
              </Show>
            </mask>
          </defs>
          
          {/* Dark overlay */}
          <rect
            width="100%"
            height="100%"
            fill={OVERLAY_BG_COLOR}
            mask="url(#area-selection-mask)"
          />
          
          {/* Selection rectangle border */}
          <Show when={selectionRect()}>
            <rect
              x={bounds().x}
              y={bounds().y}
              width={bounds().width}
              height={bounds().height}
              fill="none"
              stroke={SELECTION_BORDER_COLOR}
              stroke-width="2"
              stroke-dasharray="8 4"
            />
            
            {/* Corner handles */}
            <circle cx={bounds().x} cy={bounds().y} r="4" fill={SELECTION_BORDER_COLOR} />
            <circle cx={bounds().x + bounds().width} cy={bounds().y} r="4" fill={SELECTION_BORDER_COLOR} />
            <circle cx={bounds().x} cy={bounds().y + bounds().height} r="4" fill={SELECTION_BORDER_COLOR} />
            <circle cx={bounds().x + bounds().width} cy={bounds().y + bounds().height} r="4" fill={SELECTION_BORDER_COLOR} />
          </Show>
          
          {/* Crosshair when not selecting */}
          <Show when={!isSelecting()}>
            <line
              x1={mousePos().x}
              y1="0"
              x2={mousePos().x}
              y2="100%"
              stroke={CROSSHAIR_COLOR}
              stroke-width="1"
              stroke-dasharray="4 4"
            />
            <line
              x1="0"
              y1={mousePos().y}
              x2="100%"
              y2={mousePos().y}
              stroke={CROSSHAIR_COLOR}
              stroke-width="1"
              stroke-dasharray="4 4"
            />
          </Show>
        </svg>

        {/* Size indicator */}
        <Show when={selectionRect() && bounds().width > 20 && bounds().height > 20}>
          <div
            style={{
              position: "absolute",
              left: `${bounds().x + bounds().width / 2}px`,
              top: `${bounds().y + bounds().height / 2}px`,
              transform: "translate(-50%, -50%)",
              background: "rgba(0, 0, 0, 0.8)",
              color: "#fff",
              padding: "4px 8px",
              "border-radius": "4px",
              "font-size": "12px",
              "font-family": "system-ui, sans-serif",
              "pointer-events": "none",
              "white-space": "nowrap",
            }}
          >
            {Math.round(bounds().width)} × {Math.round(bounds().height)}
          </div>
        </Show>
      </div>

      {/* Help text */}
      <div
        style={{
          position: "fixed",
          bottom: "20px",
          left: "50%",
          transform: "translateX(-50%)",
          background: "rgba(0, 0, 0, 0.8)",
          color: "#fff",
          padding: "8px 16px",
          "border-radius": "8px",
          "font-size": "14px",
          "font-family": "system-ui, sans-serif",
          "z-index": String(Z_INDEX_OVERLAY_CANVAS + 11),
          "pointer-events": "none",
        }}
      >
        Drag to select area • Press <kbd style={{ 
          background: "rgba(255,255,255,0.2)", 
          padding: "2px 6px", 
          "border-radius": "4px",
          "font-family": "inherit"
        }}>Esc</kbd> to cancel
      </div>
    </Show>
  );
};
