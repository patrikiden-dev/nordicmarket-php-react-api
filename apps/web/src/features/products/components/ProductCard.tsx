import { Link } from 'react-router'
import { Badge } from '@/components/ui/badge'
import { useLanguage } from '@/shared/i18n/language'
import { thumbnailUrl } from '../images'
import type { ProductSummary } from '../schemas'
import { ProductPrice } from './ProductPrice'

export function ProductCard({ product }: { product: ProductSummary }) {
  const { language, t } = useLanguage()

  return (
    <article className="group relative flex flex-col gap-3">
      <div className="aspect-square overflow-hidden rounded-lg bg-muted">
        <img
          src={thumbnailUrl(product.thumbnail)}
          alt=""
          width={300}
          height={300}
          loading="lazy"
          className="size-full object-contain p-4 transition-transform group-hover:scale-105 motion-reduce:transition-none"
        />
      </div>
      {product.availability !== 'in_stock' && (
        <Badge variant="secondary" className="absolute top-2 left-2">
          {t[product.availability]}
        </Badge>
      )}
      <div className="flex flex-col gap-1">
        <p className="text-sm text-muted-foreground">{product.brand ?? product.category.name}</p>
        <h2 className="font-medium">
          {/* after:inset-0 makes the whole card clickable with only one link */}
          <Link to={`/${language}/products/${product.slug}`} className="after:absolute after:inset-0 hover:underline">
            {product.title}
          </Link>
        </h2>
        <ProductPrice price={product.price} />
      </div>
    </article>
  )
}
