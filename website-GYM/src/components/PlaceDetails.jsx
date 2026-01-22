import axios from 'axios'
import React, { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'

export default function PlaceDetails() {
    const { id } = useParams()
    const [place, setPlace] = useState({})
    async function getPlace() {
        const responce = await axios.get(`/api/gym/places/${id}`)
        setPlace(responce.data)
    }
    useEffect(() => {
        getPlace()
    }, [])
    return (
        <div style={{ marginTop: "120px" }} className="container ">
            <span   ><Link className="btn btn-outline-dark" to={"/"}>&larr; Back To Home</Link> <p className="fw-bold  display-6">Find Place:</p></span>

            <div className="row">
                <div className="card w-75 m-auto p-3">
                    <div className="py-4">
                        <h1 className="display-4 fw-bold lh-base">
                            Explore <span className="text-primary">{place.title}</span>
                        </h1>
                        <p className="lead fs-3 text-muted">
                            Located in <span className="badge bg-primary-subtle text-primary rounded-pill px-3">{place.governorate}</span>
                            <span className="ms-2">at <b className="text-dark fw-bold">{place.location}</b></span>
                        </p>
                    </div>
                    <h2>Phone Number: <span className='text-primary'>{place.phone}</span></h2>
                    <h3>Open Time: <span className='text-primary'>{place.openTIme}</span></h3>
                    <h3>ClosingTime: <span className='text-primary'>{place.closingTime}</span></h3>
                </div>
            </div>
        </div>
    )
}
