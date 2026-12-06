import { useState } from 'react'

interface Props {
  url: string | null
  title: string
}

/**
 * Real cover art. If the image fails to load, the fallback is a
 * designed tile: solid panel colour with the full title set in
 * strong type. No gradient, no initials.
 */
export default function CoverImage({ url, title }: Props) {
  const [failed, setFailed] = useState(false)

  if (!url || failed) {
    return (
      <div className="flex aspect-[2/3] w-full items-end bg-panel p-3">
        <span className="text-base font-extrabold leading-tight text-ink">{title}</span>
      </div>
    )
  }

  return (
    <img
      src={url}
      alt={title}
      loading="lazy"
      onError={() => setFailed(true)}
      width={600}
      height={900}
      decoding="async"
      className="aspect-[2/3] w-full object-cover transition-transform duration-300 group-hover:scale-105"
    />
  )
}
