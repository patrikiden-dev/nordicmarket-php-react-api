import { useParams } from 'react-router'
import { messages } from './messages'

export type Language = 'en' | 'sv'
export type Locale = 'en-IE' | 'sv-SE'

const locales: Record<Language, Locale> = { en: 'en-IE', sv: 'sv-SE' }

export function isLanguage(value: string | undefined): value is Language {
  return value === 'en' || value === 'sv'
}

/** The language is always the first part of the URL: /en/products */
export function useLanguage() {
  const { lang } = useParams()
  const language: Language = isLanguage(lang) ? lang : 'en'

  return { language, locale: locales[language], t: messages[language] }
}

export function browserLanguage(): Language {
  return navigator.language.toLowerCase().startsWith('sv') ? 'sv' : 'en'
}
