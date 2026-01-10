import type { Component } from "solid-js";

interface IconCropProps {
  size?: number;
  class?: string;
}

export const IconCrop: Component<IconCropProps> = (props) => {
  const size = () => props.size ?? 16;

  return (
    <svg
      width={size()}
      height={size()}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      stroke-width="2"
      stroke-linecap="round"
      stroke-linejoin="round"
      class={props.class}
    >
      <path d="M6 2v4" />
      <path d="M2 6h4" />
      <path d="M6 6h12v12" />
      <path d="M18 22v-4" />
      <path d="M22 18h-4" />
      <path d="M18 18H6V6" />
    </svg>
  );
};

