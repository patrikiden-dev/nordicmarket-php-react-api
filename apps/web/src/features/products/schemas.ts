import { z } from 'zod'

const priceSchema = z.object({
  amount: z.number().int(),
  originalAmount: z.number().int(),
  discountPercentage: z.number(),
  currency: z.string(),
})

const productSummarySchema = z.object({
  id: z.number().int(),
  title: z.string(),
  slug: z.string(),
  brand: z.string().nullable(),
  category: z.object({ code: z.string(), name: z.string(), slug: z.string() }),
  thumbnail: z.string(),
  price: priceSchema.nullable(),
  availability: z.enum(['in_stock', 'low_stock', 'out_of_stock']),
  rating: z.number().nullable(),
  reviewCount: z.number().int(),
})

export const productListSchema = z.object({
  data: z.array(productSummarySchema),
  meta: z.object({
    page: z.number().int(),
    perPage: z.number().int(),
    total: z.number().int(),
    totalPages: z.number().int(),
  }),
})

export const productDetailSchema = z.object({
  data: productSummarySchema.extend({
    contentLocale: z.string(),
    sku: z.string(),
    description: z.string(),
    images: z.array(z.string()),
    minOrderQuantity: z.number().int(),
    warrantyCode: z.string(),
    shippingCode: z.string(),
    returnDays: z.number().int(),
    seo: z.object({
      title: z.string(),
      description: z.string().nullable(),
      ogTitle: z.string(),
      ogDescription: z.string().nullable(),
      ogImage: z.string().nullable(),
    }),
  }),
})

export type ProductSummary = z.infer<typeof productSummarySchema>
export type ProductDetail = z.infer<typeof productDetailSchema>['data']
export type Price = z.infer<typeof priceSchema>
