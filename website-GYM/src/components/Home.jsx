import React from 'react'
import Hero from './Hero'
import Packages from './Packages'
import { Link } from 'react-router-dom'

export default function Home() {
    return (
        <div>
            <Hero />
            <Packages />

            <div className="container-fluid py-5 mt-2 bg-primary">
                <h1 className="text-center text-light text-primary">
                    IMPORTANT LINKS
                </h1>
                <div className="row mx-5">
                    <div className="text-center">
                        <Link to={'/places'} className="btn me-5 btn-outline-light btn-sm rounded-pill px-4">
                            <h1><b>Places</b></h1>
                        </Link>
                        <Link to={'/store'} className="btn btn-outline-light btn-sm rounded-pill px-4">
                            <h1><b>Store</b></h1>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    )
}
