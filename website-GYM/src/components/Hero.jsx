import axios from 'axios';
import React, { useEffect, useState } from 'react'
import heroImage from '../images/hero.jpg';
import { Link } from 'react-router-dom';
export default function Hero() {

    const sectionStyle = {
        // استدعاء الصورة التي قمنا بعمل Import لها
        backgroundImage: `url(${heroImage})`,

        // أهم الخصائص لضبط الخلفية
        backgroundSize: 'cover',      // تجعل الصورة تغطي المساحة بالكامل دون تشويه
        backgroundPosition: 'center', // تضمن بقاء منتصف الصورة في المنتصف دائماً
        backgroundRepeat: 'no-repeat',// تمنع تكرار الصورة إذا كانت الشاشة كبيرة

        // ضبط الأبعاد
        width: '100%',
        minHeight: '100vh',           // تجعل الخلفية بطول الشاشة بالكامل
        display: 'flex',              // (اختياري) لتوسيط المحتوى داخلها
        alignItems: 'center',
        justifyContent: 'center'
    }

    return (
        <>
            <div style={sectionStyle} className="container-fluid">
                <div className="container">
                    <div className="row">
                        <div className="col-6">
                            <h1 className="display-1 text-light fw-bold">
                                Welcome To <br /> <span className='text-warning'>
                                    EgyGYM
                                </span>

                            </h1>
                        </div>

                        <div className="col-md-6">
                            <div className="p-4 rounded-4 shadow-lg" style={{ backgroundColor: 'rgba(255, 255, 255, 0.1)', backdropFilter: 'blur(10px)' }}>
                                <div className="d-flex gap-2 mb-4">
                                    <Link to={"/joinNow"} className="btn btn-warning flex-grow-1 fw-bold text-white">Join Now</Link>
                                    <button className="btn btn-primary flex-grow-1 fw-bold">Contact Center</button>
                                </div>

                                <div className="row g-3">
                                    {/* كارت الأسعار */}
                                    <div className="col-6">
                                        <div className="bg-white text-dark p-3 rounded-3 text-center">
                                            <h6 className="fw-bold">Price Cards</h6>
                                            <div className="d-flex justify-content-between mt-2">
                                                <span>3,60</span>
                                                <span>3,00</span>
                                            </div>
                                        </div>
                                    </div>
                                    {/* كارت آخر */}
                                    <div className="col-6">
                                        <div className="bg-white text-dark p-3 rounded-3 text-center">
                                            <h6 className="fw-bold">Gym Tools</h6>
                                            <div className="d-flex justify-content-between mt-2">
                                                <span>2,60</span>
                                                <span>3,00</span>
                                            </div>
                                        </div>
                                    </div>
                                    {/* كارت كبير أسفلهم */}
                                    <div className="col-12">
                                        <div className="bg-white text-dark p-3 rounded-3">
                                            <h6 className="fw-bold text-center">Membership Details</h6>
                                            <p className="small text-muted mb-0 mt-2">Get access to all gym facilities and private trainers.</p>
                                            <a href='#p' className="btn btn-primary w-100 mt-3">Subscribe</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</>
)
}