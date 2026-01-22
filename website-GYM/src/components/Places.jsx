import axios from 'axios'
import React, { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'

export default function Places() {
    const [places, setPackages] = useState([])
    
    async function getPackages() {
        
            const response = await axios.get('/api/gym/places')
            setPackages(response.data)
        
    }

    useEffect(() => {
        getPackages()
    }, [])

    return (
        <div style={{ marginTop: "120px"}} className="container">
            {/* Header Section */}
            <div className="row align-items-center mb-5 text-center text-md-start">
                <div className="col-md-7">
                    <h2 className="display-4 fw-bold mb-3">
                        Your Fitness Hub, <br />
                        <span className="text-primary text-uppercase">Anywhere in Egypt</span>
                    </h2>
                    <p className="lead text-secondary pr-md-5">
                        Experience world-class training facilities right in your neighborhood. 
                        We bring elite equipment and expert coaching closer to you.
                    </p>
                </div>
                <div className="col-md-5">
                    <div className="bg-light p-4 rounded-4 shadow-sm">
                        <ul className="list-unstyled fw-bold mb-0">
                            <li className="mb-2"><i className="bi bi-geo-alt-fill text-primary me-2"></i> 15+ Branches in Cairo & Giza</li>
                            <li className="mb-2"><i className="bi bi-geo-alt-fill text-primary me-2"></i> Now Open in Alexandria</li>
                            <li><i className="bi bi-geo-alt-fill text-primary me-2"></i> Coming Soon to Upper Egypt</li>
                        </ul>
                    </div>
                </div>
            </div>

            {/* Places Grid */}
            <div className="row g-4">
                {places.map((place) => (
                    <div className="col-md-6 col-lg-4" >
                        <div className="card h-100 border-0 shadow-sm custom-card p-4 text-center transition">
                            <div className="icon-box mb-3 shadow-sm mx-auto d-flex align-items-center justify-content-center" 
                                 style={{ width: '70px', height: '70px', borderRadius: '50%', backgroundColor: '#f8f9fa' }}>
                                <i className="fa-solid fa-map-location-dot fs-3 text-primary"></i>
                            </div>
                            <h4 className="fw-bold mb-2">{place.title}</h4>
                            <p className="text-muted mb-3">
                                <i className="fa-solid fa-location-dot me-1"></i> {place.governorate}
                            </p>
                            <Link to={`/place-details/${place.id}`} className="btn btn-outline-primary btn-sm rounded-pill px-4">
                                View Location
                            </Link>
                        </div>
                    </div>
                ))}
            </div>

            {/* CSS inline for quick styling */}
            <style>{`
                .custom-card {
                    transition: all 0.3s ease;
                    border-radius: 20px !important;
                }
                .custom-card:hover {
                    transform: translateY(-10px);
                    shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
                    border: 1px solid #0d6efd !important;
                }
                .transition { transition: 0.3s; }
            `}</style>
        </div>
    )
}