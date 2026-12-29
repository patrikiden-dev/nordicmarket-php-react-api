import type { ReactNode } from 'react'
import { Skeleton } from '@/components/ui/skeleton'
import { useLanguage } from '@/shared/i18n/language'
import type { ProductSummary } from '../schemas'
import { ProductCard } from './ProductCard'

function Grid({ children }: { children: ReactNode }) {
  return <ul className="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:grid-cols-4">{children}</ul>
}

export function ProductGrid({ products }: { products: ProductSummary[] }) {
  return (
    <Grid>
      {products.map((product) => (
        <li key={product.id}>
          <ProductCard product={product} />
        </li>
      ))}
    </Grid>
  )
}

export function ProductGridSkeleton() {
  const { t } = useLanguage()

  return (
    <div role="status">
      <span className="sr-only">{t.loading}</span>
      <div aria-hidden="true">
        <Grid>
          {Array.from({ length: 8 }, (_, index) => (
            <li key={index} className="flex flex-col gap-3">
              <Skeleton className="aspect-square w-full" />
              <Skeleton className="h-4 w-2/3" />
              <Skeleton className="h-4 w-1/3" />
            </li>
          ))}
        </Grid>
      </div>
    </div>
  )
}
