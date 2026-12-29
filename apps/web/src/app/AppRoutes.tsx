import { Navigate, Route, Routes } from 'react-router'
import { ProductListPage } from '@/features/products/pages/ProductListPage'
import { ProductPage } from '@/features/products/pages/ProductPage'
import { NotFoundPage } from '@/shared/components/NotFoundPage'
import { browserLanguage } from '@/shared/i18n/language'
import { RootLayout } from './RootLayout'

export function AppRoutes() {
  return (
    <Routes>
      <Route path="/" element={<Navigate to={`/${browserLanguage()}/products`} replace />} />
      <Route path="/:lang" element={<RootLayout />}>
        <Route index element={<Navigate to="products" replace />} />
        <Route path="products" element={<ProductListPage />} />
        <Route path="products/:slug" element={<ProductPage />} />
        <Route path="*" element={<NotFoundPage />} />
      </Route>
    </Routes>
  )
}
