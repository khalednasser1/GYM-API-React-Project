export default function JoinNow() {
  return (
    <div className="container mt-5 pt-5 text-center">
      <h2 className="display-4 fw-bold">Join <span className="text-primary">EgyGYM</span> Today</h2>
      <p className="lead">Fill the form below and our team will contact you within 24 hours.</p>
      <form className="mx-auto mt-4" style={{maxWidth: '500px'}}>
        <input type="text" className="form-control mb-3" placeholder="Full Name" />
        <input type="email" className="form-control mb-3" placeholder="Email Address" />
        <button className="btn btn-primary w-100 py-2 fw-bold">Submit Application</button>
      </form>
    </div>
  );
}