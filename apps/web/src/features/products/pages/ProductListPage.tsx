import { useQuery } from '@tanstack/react-query'
import { useSearchParams } from 'react-router'
import { ErrorMessage } from '@/shared/components/ErrorMessage'
import { useLanguage } from '@/shared/i18n/language'
import { Pagination } from '../components/Pagination'
import { ProductGrid, ProductGridSkeleton } from '../components/ProductGrid'
import { productListQuery } from '../queries'

function readPage(value: string | null): number {
  const page = Number(value)
  return Number.isInteger(page) && page >= 1 && page <= 10_000 ? page : 1
}

export function ProductListPage() {
  const { locale, t } = useLanguage()
  const [searchParams] = useSearchParams()
  const page = readPage(searchParams.get('page'))
  const { data, isPending, isError, isPlaceholderData, refetch } = useQuery(productListQuery(locale, page))

  return (
    <div className="flex flex-col gap-8">
      <title>{`${t.products} | NordicMarket`}</title>
      <h1 className="text-3xl font-semibold tracking-tight">{t.products}</h1>
      {isPending && <ProductGridSkeleton />}
      {isError && <ErrorMessage onRetry={() => void refetch()} />}
      {data && (
        <div className={isPlaceholderData ? 'opacity-60' : undefined} aria-busy={isPlaceholderData}>
          {data.data.length > 0 ? <ProductGrid products={data.data} /> : <p>{t.noProducts}</p>}
        </div>
      )}
      {data && <Pagination page={page} totalPages={data.meta.totalPages} />}
    </div>
  )
}
