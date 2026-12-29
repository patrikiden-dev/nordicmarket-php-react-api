import { Button } from '@/components/ui/button'
import { useLanguage } from '@/shared/i18n/language'

export function ErrorMessage({ onRetry }: { onRetry: () => void }) {
  const { t } = useLanguage()

  return (
    <div role="alert" className="flex flex-col items-start gap-4 py-12">
      <p>{t.somethingWrong}</p>
      <Button variant="outline" onClick={onRetry}>
        {t.tryAgain}
      </Button>
    </div>
  )
}
