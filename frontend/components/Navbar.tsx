"use client";

import React, { useEffect, useState } from "react";
import Link from "next/link";
import { Layout, Row, Col, Input, Select, Badge, Space } from "antd";
import {
  FaLocationArrow,
  FaPhone,
  FaMagnifyingGlass,
  FaUser,
  FaRegHeart,
  FaCartShopping,
  FaFacebookF,
  FaXTwitter,
  FaLinkedinIn,
} from "react-icons/fa6";

const { Content } = Layout;
const { Option } = Select;

const Navbar = () => {
  const [language, setLanguage] = useState("en");
  const handleLanguageChange = (value: string) => {
    setLanguage(value);
  };

  const languageOptions = [
    { value: "en", label: "English" },
    { value: "es", label: "Spanish" },
    { value: "fr", label: "French" },
    { value: "hi", label: "Hindi" },
    { value: "de", label: "German" },
    { value: "ja", label: "Japanese" },
    { value: "zh", label: "Chinese" },
    { value: "ar", label: "Arabic" },
  ];

  const userLinks = [
    { href: "/account", title: "User", icon: <FaUser /> },
    { href: "/wishlist", title: "Wishlist", icon: <FaRegHeart /> },
    {
      href: "/cart",
      title: "Cart",
      icon: (
        <Space size="middle">
          <Badge dot>
            <FaCartShopping />
          </Badge>
        </Space>
      ),
    },
  ];

  const socialLinks = [
    { href: "/facebook", title: "Facebook", icon: <FaFacebookF /> },
    { href: "/twitter", title: "Twitter", icon: <FaXTwitter /> },
    { href: "/linkedin", title: "LinkedIn", icon: <FaLinkedinIn /> },
  ];

  const navLinks = [
    { href: "/", label: "Home" },
    { href: "/about", label: "About Us" },
    { href: "/product", label: "Materials" },
    { href: "/project", label: "Our Projects" },
    { href: "/contact", label: "Contact Us" },
  ];

  const styles = {
    nav: {
      display: "flex",
      justifyContent: "space-between",
      alignItems: "center",
      background:
        "linear-gradient(to right, #000825 0%, #0511A9 39%, #000CB9 50%, #0511A9 61%, #000825 100%)",
      padding: "10px 20px",
      color: "white",
      marginTop: "20px",
      width: "98%",
      borderRadius: "7px",
      transform: "translateX(1%)",
      fontFamily: "Roboto, sans-serif",
    },

    logoImg: {
      width: "80px",
      borderRadius: "50%",
      marginRight: "10px",
    },

    navLinks: {
      display: "flex",
      listStyleType: "none",
      gap: "20px",
      margin: 0,
      padding: 0,
    },
    link: {
      color: "white",
      textDecoration: "none",
      fontSize: "15px",
      fontWeight: "400",
      textTransform: "uppercase" as const,
    },
    shopButton: {
      background:
        "linear-gradient(to right, #000825 0%, #0511A9 39%, #000CB9 50%, #0511A9 61%, #000825 100%)",
      color: "white",
      border: "1px solid white",
      padding: "12px 25px",
      borderRadius: "5px",
      cursor: "pointer",
      fontWeight: "500",
      textTransform: "uppercase" as const,
    },
  };

  const [isSticky, setIsSticky] = useState(false);
  useEffect(() => {
    const handleScroll = () => {
      setIsSticky(window.scrollY > 50);
    };

    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  return (
    <>
      <Layout>
        <div className="sub--header">
          <Content className="fixed-content">
            <Row gutter={[16, 16]} justify="space-between" align="middle">
              <Col xs={24} sm={12} md={7}>
                <div className="addresh--G3H6T4">
                  <h5>
                    <FaLocationArrow /> Bhubaneswar, Odisha
                  </h5>
                  <h5>
                    <FaPhone /> +91 83288 93195
                  </h5>
                </div>
              </Col>

              <Col xs={24} sm={12} md={10}>
                <Input
                  size="large"
                  placeholder="Search..."
                  suffix={<FaMagnifyingGlass />}
                />
              </Col>

              <Col xs={12} sm={12} md={7}>
                <div className="sosial--H3J9G5">
                  <Select
                    value={language}
                    onChange={handleLanguageChange}
                    style={{ width: 140, color: "#FFF", paddingLeft: 20 }}
                    styles={{ popup: { root: { backgroundColor: "#fff" } } }}
                    variant="borderless"
                  >
                    {languageOptions.map(({ value, label }) => (
                      <Option key={value} value={value}>
                        {label}
                      </Option>
                    ))}
                  </Select>

                  <div className="vl--line"></div>

                  <div className="svg--images">
                    {userLinks.map(({ href, title, icon }, index) => (
                      <Link key={index} href={href} title={title}>
                        {icon}
                      </Link>
                    ))}
                  </div>

                  <div className="vl--line"></div>

                  <div className="svg--images">
                    {socialLinks.map(({ href, title, icon }, index) => (
                      <Link key={index} href={href} title={title}>
                        {icon}
                      </Link>
                    ))}
                  </div>
                </div>
              </Col>
            </Row>
          </Content>
        </div>
        <div>
          <Content className="fixed-content" style={{ zIndex: 99999 }}>
            <nav style={styles.nav} className={isSticky ? "sticky-header" : ""}>
              <div>
                <Link href="/" style={styles.link}>
                  <img
                    src="/images/logo.png"
                    alt="Odisha Ore Hub Logo"
                    style={styles.logoImg}
                  />
                </Link>
              </div>

              <ul style={styles.navLinks}>
                {navLinks.map((link, index) => (
                  <li key={index}>
                    <Link href={link.href} style={styles.link}>
                      {link.label}
                    </Link>
                  </li>
                ))}
              </ul>

              <Link href="/shop">
                <button style={styles.shopButton}>Shop Now</button>
              </Link>
            </nav>
          </Content>
        </div>
      </Layout>
    </>
  );
};

export default Navbar;
