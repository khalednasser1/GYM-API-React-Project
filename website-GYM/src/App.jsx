import React from 'react'
import Navbar from './components/Navbar'
import Home from './components/Home'
import { Route, Routes } from 'react-router-dom'
import Places from './components/Places'
import Store from './components/Store'
import PlaceDetails from './components/PlaceDetails'
import ProductDetails from './components/ProductDetails'
import JoinNow from './components/JoinNow'

export default function App() {
  return (
    <div>
      <Navbar/>
      <Routes>
        <Route path='/' element={<Home/>} />
        <Route path='/places' element={<Places/>} />
        <Route path='/place-details/:id' element={<PlaceDetails/>} />
        <Route path='/store' element={<Store/>} />
        <Route path='/product-details/:id' element={<ProductDetails/>} />
        <Route path='/joinNow' element={<JoinNow/>} />
      </Routes>
    </div>
  )
}
