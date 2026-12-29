import { useState } from 'react'
import { cn } from '@/lib/utils'
import { useLanguage } from '@/shared/i18n/language'
import { imageUrl } from '../images'

export function ProductGallery({ images, title }: { images: string[]; title: string }) {
  const { t } = useLanguage()
  const [selected, setSelected] = useState(0)
  const current = images[selected]

  return (
    <div className="flex flex-col gap-4">
      <div className="aspect-square overflow-hidden rounded-lg bg-muted">
        {current && (
          <img src={imageUrl(current)} alt={title} width={1000} height={1000} className="size-full object-contain p-6" />
        )}
      </div>
      {images.length > 1 && (
        <div className="flex flex-wrap gap-2">
          {images.map((image, index) => (
            <button
              key={image}
              type="button"
              aria-label={t.showImage(index + 1)}
              aria-pressed={index === selected}
              onClick={() => setSelected(index)}
              className={cn(
                'size-16 cursor-pointer overflow-hidden rounded-md border-2 bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring',
                index === selected ? 'border-primary' : 'border-transparent',
              )}
            >
              <img src={imageUrl(image)} alt="" loading="lazy" className="size-full object-contain p-1" />
            </button>
          ))}
        </div>
      )}
    </div>
  )
}
