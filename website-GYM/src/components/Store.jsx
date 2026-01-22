import axios from 'axios'
import React, { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'

export default function Store() {
  const [products, setProducts] = useState([])
  async function getProducts() {
    const responce = await axios.get('/api/gym/store')
    setProducts(responce.data)
    console.log(responce.data);
    
  }
  useEffect(()=>{getProducts()},[])
  
  return (
    <div style={{marginTop:"120px"}} className='container'>
      <h1 className="text-center display-6 fw-bold">WELCOME TO <span className="text-primary">EGY GYM</span> Shop Center 🛒</h1>
      <p className='text-center fw-bold'>here are all products that you can dream it!</p>
      <div className="row mt-5">
        {products.map((product)=>(
          <div className="col-6">
            <div className="card p-3 m-2">
              {/* <img src={product.image_url}  className='img-thumbnail h-50 w-50' alt="" /> */}
              <i className='fa-solid fa-dumbbell  text-primary'></i>
              <h3>{product.name}</h3>
              <h5>{product.description}</h5>
              <p>Category: <b>{product.category}</b></p>
              <h4>Price: {product.price}$</h4>
              <Link to={`/product-details/${product.id}`} className='btn btn-outline-primary'>See Details</Link>
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
