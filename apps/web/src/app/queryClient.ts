import { QueryClient } from '@tanstack/react-query'
import { ApiError } from '@/shared/api/client'

export const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      staleTime: 60_000,
      // Trying again will not help when the request itself was wrong (4xx).
      retry: (failures, error) => !(error instanceof ApiError && error.status < 500) && failures < 2,
    },
  },
})
