import { useQuery } from '@tanstack/react-query'
import axios from 'axios'
import { z } from 'zod'

const healthSchema = z.object({
  data: z.object({ status: z.literal('ok'), php: z.string() }),
})

async function getHealth() {
  const response = await axios.get('/api/v1/health')
  return healthSchema.parse(response.data).data
}

export default function App() {
  const { data, isPending, isError } = useQuery({
    queryKey: ['health'],
    queryFn: getHealth,
  })

  return (
      <main className="p-8">
        <h1 className="text-3xl font-bold">NordicMarket</h1>
        {isPending && <p>Checking API…</p>}
        {isError && <p className="text-red-600">API not reachable</p>}
        {data && <p className="text-green-700">API ok, PHP {data.php}</p>}
      </main>
  )
}