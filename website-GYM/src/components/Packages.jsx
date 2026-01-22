import axios from 'axios';
import React, { useContext, useEffect, useState } from 'react'
import { CounterContext } from './CounterProvider';

export default function Packages() {
    const [packages, setPackages] = useState([])
    const {inc} = useContext(CounterContext)
    async function getPackages() {
        // '/api' هنا هتحل محل 'http://127.0.0.1:8000'
        const response = await axios.get('/api/gym/prices');
        setPackages(response.data);
        console.log(response.data);
    }
    useEffect(() => {
        getPackages()
    }, [])

    return (
        <div>
            <div className="container my-5" id='p'>
                <h1 className="text-center text-primary">
                    Push Your Limits With EgyGYM
                </h1>
                <div className="row bg-bg-body-tertiary">
                    {
                        packages.map((item) => (
                            <div className="col-4">
                                <div className="card p-3 m-2 text-center">
                                    <div className="display-6 ">
                                        <i className={`fa-solid ${item.fontawesome}  text-primary `}></i>
                                    </div>
                                    <h2 className="text-primary">
                                        {item.title}
                                    </h2>
                                    <h4>
                                        {item.description}
                                    </h4>
                                    <h5>Price: {item.price}$</h5>
                                    <button className='btn btn-primary' onClick={inc}>Add To Cart</button>
                                </div>
                            </div>
                        ))
                    }
                </div>
            </div>
        </div>
    )
}
