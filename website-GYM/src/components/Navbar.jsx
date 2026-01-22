import React, { useContext } from 'react'
import { Link, NavLink } from 'react-router-dom'
import { CounterContext } from './CounterProvider'

export default function Navbar() {
  const { count } = useContext(CounterContext)
  return (
    <nav className="navbar fixed-top navbar-expand-sm navbar-dark bg-dark">
      <div className="container">
        <Link className="navbar-brand" to="/">EgyGYM</Link>
        <button className="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation">
          <span className="navbar-toggler-icon" />
        </button>
        <div className="collapse navbar-collapse" id="collapsibleNavId">
          <ul className="navbar-nav me-auto mt-2 mt-lg-0 align-items-center">
            <li className="nav-item">
              <NavLink className="nav-link " to="/" aria-current="page">Home
              </NavLink>
            </li>
            <li className="nav-item">
              <NavLink className="nav-link" to="/places">Places</NavLink>
            </li>
            <li className="nav-item">
              <NavLink className="nav-link" to="/store">GYM Store</NavLink>
            </li>
            <li className="nav-item">
              <button type="button" class="btn btn-primary position-relative">
                <i class="fa-solid fa-basket-shopping text-light"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  {count}
                  <span class="visually-hidden">unread messages</span>
                </span>
              </button>
            </li>
          </ul>
          <form className="d-flex my-2 my-lg-0">
            <input className="form-control me-sm-2" type="text" placeholder="Search" />
            <button className="btn btn-outline-success my-2 my-sm-0" type="submit">
              Search
            </button>
          </form>
        </div>
      </div>
    </nav>


  )
}
