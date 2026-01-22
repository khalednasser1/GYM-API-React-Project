import React, { useState } from 'react'
import { createContext } from 'react'
export const CounterContext = createContext()
export default function CounterProvider({children}) {
    const [count, setCount] = useState(0)
    const inc = ()=> setCount(count+1)

    const value = {inc, count}
  return (
    <div>
      <CounterContext.Provider value={value}>
        {children}
      </CounterContext.Provider>
    </div>
  )
}
