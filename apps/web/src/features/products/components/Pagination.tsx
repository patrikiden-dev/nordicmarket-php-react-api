import { Link } from 'react-router'
import { buttonVariants } from '@/components/ui/button'
import { useLanguage } from '@/shared/i18n/language'

export function Pagination({ page, totalPages }: { page: number; totalPages: number }) {
  const { t } = useLanguage()

  if (totalPages <= 1) {
    return null
  }

  const linkStyle = buttonVariants({ variant: 'outline' })

  return (
    <nav aria-label={t.pagination} className="flex items-center justify-center gap-4">
      {page > 1 && (
        <Link to={`?page=${page - 1}`} className={linkStyle}>
          {t.previous}
        </Link>
      )}
      <span className="text-sm">{t.page(page, totalPages)}</span>
      {page < totalPages && (
        <Link to={`?page=${page + 1}`} className={linkStyle}>
          {t.next}
        </Link>
      )}
    </nav>
  )
}
