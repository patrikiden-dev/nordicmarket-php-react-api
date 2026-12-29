import { useEffect } from 'react'
import { Link, Outlet, useParams } from 'react-router'
import { NotFoundPage } from '@/shared/components/NotFoundPage'
import { isLanguage, useLanguage } from '@/shared/i18n/language'
import { useScrollToTop } from './useScrollToTop'

export function RootLayout() {
  const { lang } = useParams()
  const { language, locale } = useLanguage()
  useScrollToTop()

  // Tells browsers and screen readers which language the page uses.
  useEffect(() => {
    document.documentElement.lang = locale
  }, [locale])

  return (
    <div className="flex min-h-svh flex-col">
      <header className="border-b">
        <div className="mx-auto flex h-16 w-full max-w-6xl items-center px-4">
          <Link to={`/${language}/products`} className="text-lg font-semibold tracking-tight">
            NordicMarket
          </Link>
        </div>
      </header>
      <main className="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        {isLanguage(lang) ? <Outlet /> : <NotFoundPage />}
      </main>
    </div>
  )
}
