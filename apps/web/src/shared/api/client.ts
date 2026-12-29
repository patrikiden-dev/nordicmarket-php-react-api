import axios, { isAxiosError } from 'axios'
import { z } from 'zod'

const http = axios.create({
  baseURL: '/api/v1',
  timeout: 10_000,
  headers: { Accept: 'application/json' },
})

const errorSchema = z.object({
  error: z.object({ code: z.string(), message: z.string() }),
})

export class ApiError extends Error {
  readonly status: number
  readonly code: string

  constructor(status: number, code: string, message: string) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.code = code
  }
}

type GetOptions = {
  params?: Record<string, string | number>
  signal?: AbortSignal
}

/** Fetches JSON and checks that it has the shape we expect. */
export async function apiGet<T>(path: string, schema: z.ZodType<T>, options: GetOptions = {}): Promise<T> {
  try {
    const response = await http.get<unknown>(path, options)
    return schema.parse(response.data)
  } catch (error) {
    throw toApiError(error)
  }
}

function toApiError(error: unknown): unknown {
  if (!isAxiosError(error) || !error.response) {
    return error
  }

  const parsed = errorSchema.safeParse(error.response.data)
  return parsed.success
    ? new ApiError(error.response.status, parsed.data.error.code, parsed.data.error.message)
    : new ApiError(error.response.status, 'unknown', 'Unexpected answer from the server')
}
