import { useLanguage } from '@/shared/i18n/language'
import { formatMoney } from '@/shared/lib/format'
import type { Price } from '../schemas'

export function ProductPrice({ price }: { price: Price | null }) {
  const { locale, t } = useLanguage()

  if (!price) {
    return <p className="text-muted-foreground">{t.priceMissing}</p>
  }

  return (
    <p className="flex flex-wrap items-baseline gap-x-2">
      <span className="font-semibold">{formatMoney(price.amount, price.currency, locale)}</span>
      {price.originalAmount > price.amount && (
        <s className="text-sm text-muted-foreground">
          <span className="sr-only">{t.originalPrice}: </span>
          {formatMoney(price.originalAmount, price.currency, locale)}
        </s>
      )}
    </p>
  )
}
