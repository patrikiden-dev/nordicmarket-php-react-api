import { Link } from 'react-router'
import { buttonVariants } from '@/components/ui/button'
import { useLanguage } from '@/shared/i18n/language'

export function NotFoundPage() {
  const { language, t } = useLanguage()

  return (
    <div className="flex flex-col items-start gap-4 py-12">
      <title>{`${t.notFoundTitle} | NordicMarket`}</title>
      <meta name="robots" content="noindex" />
      <h1 className="text-2xl font-semibold">{t.notFoundTitle}</h1>
      <Link to={`/${language}/products`} className={buttonVariants({ variant: 'outline' })}>
        {t.backToProducts}
      </Link>
    </div>
  )
}
