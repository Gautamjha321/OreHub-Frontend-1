import React from "react";
import { Routes, Route, Navigate } from "react-router-dom";
import Home from "../pages/home.jsx";
import About from "../pages/about.jsx";
import Login from "../pages/login.jsx";
import SignUp from "../pages/sign-up.jsx";
import Forgotpassword from "../pages/forgotpassword.jsx";
import ConfirmOtp from "../pages/confirm-otp.jsx";
import Otp from "../pages/otp.jsx";
import Newpassword from "../pages/newpassword.jsx";
import Successfully from "../pages/successfully.jsx";
import Product from "../pages/product.jsx";
import ProductDetails from "../pages/product_details.jsx";
import Contact from "../pages/contact.jsx";
import Profile from "../pages/dashboard/profile.jsx";
import Order from "../pages/dashboard/order.jsx";

// ✅ Check auth inline
const isAuthenticated = !!localStorage.getItem("token");
const AppRoutes = () => {
  return (
    <Routes>
      <Route path="/" element={<Home />} />
      <Route path="/about" element={<About />} />
      <Route path="/login" element={<Login />} />
      <Route path="/otp" element={<Otp />} />
      <Route path="/confirm-otp" element={<ConfirmOtp />} />
      <Route path="/sign-up" element={<SignUp />} />
      <Route path="/newpassword" element={<Newpassword />} />
      <Route path="/successfully" element={<Successfully />} />
      <Route path="/forgotpassword" element={<Forgotpassword />} />
      <Route path="/product" element={<Product />} />
      <Route path="/product_details/:id" element={<ProductDetails />} />
      <Route path="/contact" element={<Contact />} />

      {/* ✅ Secure dashboard routes */}
      <Route
        path="/dashboard/profile"
        element={isAuthenticated ? <Profile /> : <Navigate to="/login" />}
      />
      <Route
        path="/dashboard/order"
        element={isAuthenticated ? <Order /> : <Navigate to="/login" />}
      />

      {/* fallback for invalid routes */}
      <Route path="*" element={<Navigate to="/" />} />
    </Routes>
  );
};

export default AppRoutes;
