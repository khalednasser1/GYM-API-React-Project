import axios from 'axios'
import React, { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'

export default function ProductDetails() {
    const { id } = useParams()
    const [product, setProduct] = useState({})
    async function getProduct() {
        const responce = await axios.get(`/api/gym/store/${id}`)
        setProduct(responce.data)
        console.log(responce.data);
    }
    useEffect(() => { getProduct() }, [])
    return (
        <div style={{marginTop:"120px"}} className='container'>
            <div className="row align-items-center">
                <div className="col-6">
                    <img src={product.image_url} width={"300px"} alt="" /> <br /> <br />
                    <Link to={"/"} className='btn btn-outline-dark'>&larr; Back To Home</Link>
                </div>
                <div className="col-6">
                    <h1>{product.name}</h1>
                    <h3>Category: <span className="text-primary">{product.category}</span></h3>
                    <p>{product.description}</p>
                    <h4>Price {product.price}$</h4>

                </div>
            </div>
        </div>
    )
}
