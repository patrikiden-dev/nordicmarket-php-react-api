import { useQuery } from '@tanstack/react-query'
import { Link, useParams } from 'react-router'
import { Badge } from '@/components/ui/badge'
import { Skeleton } from '@/components/ui/skeleton'
import { ApiError } from '@/shared/api/client'
import { ErrorMessage } from '@/shared/components/ErrorMessage'
import { NotFoundPage } from '@/shared/components/NotFoundPage'
import { useLanguage } from '@/shared/i18n/language'
import { formatNumber } from '@/shared/lib/format'
import { ProductGallery } from '../components/ProductGallery'
import { ProductPrice } from '../components/ProductPrice'
import { productDetailQuery } from '../queries'

export function ProductPage() {
  const { slug = '' } = useParams()
  const { language, locale, t } = useLanguage()
  const { data: product, isPending, error, refetch } = useQuery(productDetailQuery(locale, slug))

  if (isPending) {
    return (
      <div role="status" className="grid gap-8 md:grid-cols-2">
        <span className="sr-only">{t.loading}</span>
        <Skeleton className="aspect-square w-full" />
        <Skeleton className="h-10 w-2/3" />
      </div>
    )
  }

  if (error) {
    return error instanceof ApiError && error.status === 404 ? (
      <NotFoundPage />
    ) : (
      <ErrorMessage onRetry={() => void refetch()} />
    )
  }

  return (
    <article className="flex flex-col gap-6">
      <title>{product.seo.title}</title>
      {product.seo.description && <meta name="description" content={product.seo.description} />}
      <Link to={`/${language}/products`} className="self-start text-sm text-muted-foreground hover:underline">
        ← {t.backToProducts}
      </Link>
      <div className="grid gap-8 md:grid-cols-2">
        <ProductGallery key={product.id} images={product.images} title={product.title} />
        <div className="flex flex-col items-start gap-4">
          <p className="text-sm text-muted-foreground">{product.brand ?? product.category.name}</p>
          <h1 className="text-3xl font-semibold tracking-tight" lang={product.contentLocale}>
            {product.title}
          </h1>
          {product.rating !== null && (
            <p className="text-sm">{t.rating(formatNumber(product.rating, locale), product.reviewCount)}</p>
          )}
          <div className="text-2xl">
            <ProductPrice price={product.price} />
          </div>
          <Badge variant="secondary">{t[product.availability]}</Badge>
          <p className="max-w-prose leading-relaxed" lang={product.contentLocale}>
            {product.description}
          </p>
          <ul className="text-sm text-muted-foreground">
            <li>{t.minOrder(product.minOrderQuantity)}</li>
            <li>{t.returns(product.returnDays)}</li>
          </ul>
        </div>
      </div>
    </article>
  )
}
