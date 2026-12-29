import { keepPreviousData, queryOptions } from '@tanstack/react-query'
import { apiGet } from '@/shared/api/client'
import type { Locale } from '@/shared/i18n/language'
import { productDetailSchema, productListSchema } from './schemas'

const PER_PAGE = 20

export function productListQuery(locale: Locale, page: number) {
  return queryOptions({
    queryKey: ['products', 'list', locale, page],
    queryFn: ({ signal }) =>
      apiGet('/products', productListSchema, { params: { locale, page, perPage: PER_PAGE }, signal }),
    // Keep showing the old page while the next one loads.
    placeholderData: keepPreviousData,
  })
}

export function productDetailQuery(locale: Locale, slug: string) {
  return queryOptions({
    queryKey: ['products', 'detail', locale, slug],
    queryFn: async ({ signal }) => {
      const response = await apiGet(`/products/${encodeURIComponent(slug)}`, productDetailSchema, {
        params: { locale },
        signal,
      })
      return response.data
    },
  })
}
