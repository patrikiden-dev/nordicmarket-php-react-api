import { useEffect } from 'react'
import { useLocation, useNavigationType } from 'react-router'

/** Starts at the top after a link click, but not after Back or Forward. */
export function useScrollToTop() {
  const { pathname, search } = useLocation()
  const navigationType = useNavigationType()

  useEffect(() => {
    if (navigationType !== 'POP') {
      window.scrollTo(0, 0)
    }
  }, [pathname, search, navigationType])
}
