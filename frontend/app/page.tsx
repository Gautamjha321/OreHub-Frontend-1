"use client";

import axios from "axios";
import { useRouter } from "next/navigation";
import { motion } from "framer-motion";
import { FaStar } from "react-icons/fa";
import { FaCircleArrowRight, FaArrowRight } from "react-icons/fa6";
import { useState, useEffect } from "react";
import {
  Col,
  Row,
  Card,
  Button,
  Carousel,
  Flex,
  Layout as AntLayout,
  Typography,
  message,
  Spin,
} from "antd";
import Header from "@/components/Navbar"; // Renamed Navbar to avoid confusion, but filename is Navbar
import Testimonial from "@/components/TestimonialSlider";
import Footer from "@/components/Footer";

const { Content } = AntLayout;
const { Text, Title } = Typography;

const leftToRight = {
  hidden: { opacity: 0, x: -50 },
  visible: { opacity: 1, x: 0, transition: { duration: 0.6 } },
};

const bottomFadeIn = {
  hidden: { opacity: 0, y: 20 },
  visible: { opacity: 1, y: 0, transition: { delay: 0.3, duration: 0.6 } },
};

const buttonGroup = {
  hidden: { opacity: 0, y: 40 },
  visible: { opacity: 1, y: 0, transition: { delay: 0.6, duration: 0.6 } },
};

const settings = {
  dots: true,
  infinite: true,
  speed: 500,
  slidesToShow: 4,
  slidesToScroll: 4,
  autoplay: false,
  autoplaySpeed: 2000,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 2,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 3,
      },
    },
  ],
};

const Home = () => {
  const router = useRouter();
  const [products, setProducts] = useState<any[]>([]);
  const [loadingProducts, setLoadingProducts] = useState(true);
  const [errorProducts, setErrorProducts] = useState<string | null>(null);

  const handleNavigate = (productId: any) => {
    if (productId) {
      router.push(`/product_details/${productId}`);
    } else {
      console.error("Product ID is not defined.");
    }
  };

  const handleAddToCart = async (product: any, e: any) => {
    e.stopPropagation();
    try {
      const API_URL = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8000/api";
      await axios.post(`${API_URL}/cart`, {
        productId: product.id,
        quantity: 1,
      });
      message.success(`${product.title} added to cart!`);
    } catch (err) {
      message.error("Failed to add to cart. Please try again.");
    }
  };

  useEffect(() => {
    const fetchData = async (retries = 3) => {
      try {
        setLoadingProducts(true);
        const API_URL = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8000/api";

        const productsResponse = await axios.get(`${API_URL}/products`);

        const BACKEND_URL = process.env.NEXT_PUBLIC_API_URL?.replace('/api', '') || "http://127.0.0.1:8000";

        const formattedProducts = productsResponse.data.map((item: any) => ({
          id: item.id,
          title: item.title,
          rating: item.rating,
          pricing: item.price,
          discount: item.discount,
          image: item.image
            ? `${BACKEND_URL}/images/ProductMainImages/${item.image}`
            : `/images/Iron-1.png`,
          category: item.category,
          cat_id: item.cat_id,
        }));

        setProducts(formattedProducts);
      } catch (err: any) {
        if (retries > 0) {
          console.warn(`Retrying fetchData... Attempts left: ${retries}`);
          return fetchData(retries - 1);
        }
        setErrorProducts(err.message || "Failed to fetch data");
      } finally {
        setLoadingProducts(false);
      }
    };

    fetchData();
  }, []);

  return (
    <>
      <Header />
      <section
        className="hero--bg"
        style={{
          backgroundImage: `url('/images/banner.png')`,
          backgroundSize: "cover",
          backgroundRepeat: "no-repeat",
          height: "600px",
          margin: "-113px 0px 26px",
        }}
      >
        <Content className="fixed-content">
          <div className="hero-content">
            <div className="left-content">
              <motion.h5
                variants={leftToRight}
                initial="hidden"
                animate="visible"
              >
                Up to 40% off selected products.
              </motion.h5>
              <motion.h1
                variants={bottomFadeIn}
                initial="hidden"
                animate="visible"
              >
                upgrade your <br /> workwear
              </motion.h1>
              <motion.div
                variants={buttonGroup}
                initial="hidden"
                animate="visible"
              >
                <Flex gap="small" wrap>
                  <Button
                    className="contact--btn"
                    aria-label="Contact us"
                    onClick={() => router.push("/contact")}
                  >
                    CONTACT US
                  </Button>
                  <Button className="request--brn" aria-label="Request a quote">
                    REQUEST A QUOTE
                  </Button>
                </Flex>
              </motion.div>
            </div>
            <div className="right-content">
              {loadingProducts ? (
                <Spin size="large" style={{ marginTop: "100px" }} />
              ) : errorProducts ? (
                <Text type="danger">{errorProducts}</Text>
              ) : (
                <Carousel autoplay arrows dots={false}>
                  {products.map((item, index) => (
                    <div key={index}>
                      <div
                        className="sliderImage"
                        style={{
                          backgroundImage: `url('${item.image}')`,
                          backgroundSize: "cover",
                          backgroundRepeat: "no-repeat",
                          backgroundPosition: "center",
                          height: "300px",
                          width: "100%",
                          display: "flex",
                          alignItems: "center",
                          justifyContent: "center",
                        }}
                      >
                        <h5
                          style={{
                            color: "#fff",
                            background: "rgba(0,0,0,0.5)",
                            padding: "8px 16px",
                            borderRadius: "8px",
                            cursor: "pointer",
                          }}
                          onClick={() => handleNavigate(item.id)}
                        >
                          {item.title}
                        </h5>
                      </div>
                    </div>
                  ))}
                </Carousel>
              )}
            </div>
          </div>
        </Content>
      </section>

      <Row
        align="middle"
        justify="center"
        className="free--delivery"
        gutter={[16, 24]}
        data-aos="fade-up"
      >
        <Col xs={24} sm={12} md={12} lg={8} xl={6}>
          <Flex wrap align="center" style={{ justifyContent: "center" }}>
            <img
              style={{ width: "62px", height: "63px" }}
              alt="Worldwide Shipping"
              src="/images/shop.png"
              loading="lazy"
            />
            <Flex vertical style={{ paddingLeft: 20 }}>
              <Title level={5}>Worldwide Shipping</Title>
              <Text type="secondary">Enjoy free delivery on every order.</Text>
            </Flex>
          </Flex>
        </Col>

        <Col xs={24} sm={12} md={12} lg={8} xl={6}>
          <Flex wrap align="center" style={{ justifyContent: "center" }}>
            <img
              style={{ width: "62px", height: "63px" }}
              alt="Online Customer Service"
              src="/images/customer.png"
              loading="lazy"
            />
            <Flex vertical style={{ paddingLeft: 20 }}>
              <Title level={5}>Online Customer Service</Title>
              <Text type="secondary">
                Call our expert{" "}
                <span className="ph--number">+91 83288 93195</span>
              </Text>
            </Flex>
          </Flex>
        </Col>
      </Row>

      <AntLayout className="fixed-content">
        <div data-aos="fade-up" style={{ padding: "0" }}>
          {loadingProducts ? (
            <Spin size="large" style={{ display: "block", margin: "50px auto" }} />
          ) : errorProducts ? (
            <Text type="danger">{errorProducts}</Text>
          ) : (
            <Row gutter={0}>
              {products.slice(0, 3).map((product, index) => {
                const labels = ["SPECIAL OFFER", "BEST OFFER PRODUCT", "RECENT SELLING PRODUCTS"];
                const label = labels[index] || "FEATURED";

                return (
                  <Col xs={24} md={8} key={index}>
                    <div
                      style={{
                        backgroundImage: `url('${product.image}')`,
                        backgroundSize: "cover",
                        backgroundRepeat: "no-repeat",
                        backgroundPosition: "center",
                        height: "380px",
                        position: "relative",
                        overflow: "hidden",
                        cursor: "pointer",
                      }}
                      onClick={() => handleNavigate(product.id)}
                    >
                      {/* Dark overlay */}
                      <div style={{ position: "absolute", inset: 0, background: "rgba(0,0,0,0.45)" }} />

                      {/* Content */}
                      <div style={{ position: "absolute", inset: 0, display: "flex", flexDirection: "column", justifyContent: "flex-end", padding: "20px" }}>
                        <p style={{ color: "rgba(255,255,255,0.8)", fontSize: "11px", textTransform: "uppercase", fontWeight: 600, letterSpacing: "1px", margin: "0 0 4px" }}>{label}</p>
                        <h3 style={{ color: "#fff", textTransform: "uppercase", fontWeight: 800, fontSize: "22px", margin: "0 0 10px", lineHeight: "1.2" }}>
                          {product.title}
                        </h3>

                        {/* Only show specs on first panel (Special Offer) */}
                        {index === 0 && (
                          <div style={{ marginBottom: "12px" }}>
                            <p style={{ color: "rgba(255,255,255,0.85)", fontSize: "11px", margin: "2px 0" }}>USAGE/APPLICATION– CONSTRUCTION</p>
                            <p style={{ color: "rgba(255,255,255,0.85)", fontSize: "11px", margin: "2px 0" }}>COLOR– GREY</p>
                            <p style={{ color: "rgba(255,255,255,0.85)", fontSize: "11px", margin: "2px 0" }}>GRADE FE– 57%</p>
                            <p style={{ color: "rgba(255,255,255,0.85)", fontSize: "11px", margin: "2px 0" }}>FORM– POWDER</p>
                            <p style={{ color: "rgba(255,255,255,0.85)", fontSize: "11px", margin: "2px 0" }}>MATERIAL– FINES IRON ORE</p>
                          </div>
                        )}

                        <Button
                          style={{
                            backgroundColor: "#0008B2",
                            color: "#fff",
                            border: "none",
                            height: "36px",
                            padding: "0 24px",
                            borderRadius: "20px",
                            fontWeight: 700,
                            fontSize: "12px",
                            width: "fit-content",
                          }}
                          onClick={(e) => { e.stopPropagation(); handleNavigate(product.id); }}
                        >
                          ORDER A QUOTE
                        </Button>
                      </div>
                    </div>
                  </Col>
                );
              })}
            </Row>
          )}
        </div>

        <div
          className="new--arrivals figma-new-arrivals"
          data-aos="fade-up"
          style={{ padding: "50px 0" }}
        >
          <h2 style={{ color: "#000825", textAlign: "center", textTransform: "uppercase", fontWeight: 900, fontSize: "36px", letterSpacing: "2px", marginBottom: "40px" }}>
            NEW ARRIVALS
          </h2>
          {loadingProducts ? (
            <Spin
              size="large"
              style={{ display: "block", margin: "50px auto" }}
            />
          ) : errorProducts ? (
            <Text type="danger">{errorProducts}</Text>
          ) : (
            <Carousel {...settings} dots autoplay>
              {products.map((item, index) => {
                const rawPrice =
                  parseFloat(item.pricing?.replace(/[₹,]/g, "") ?? "0") || 0;
                const discountPercent = parseFloat(item.discount) || 0;
                const hasDiscount = discountPercent > 0;
                const discountedPrice = hasDiscount
                  ? rawPrice - rawPrice * (discountPercent / 100)
                  : null;

                return (
                  <div key={index} style={{ padding: "0 8px" }}>
                    <div
                      style={{
                        backgroundColor: "#fff",
                        borderRadius: "8px",
                        overflow: "hidden",
                        position: "relative",
                        border: "1px solid #ebebeb",
                        cursor: "pointer",
                        height: "auto",
                      }}
                      onClick={() => handleNavigate(item.id)}
                    >
                      {/* Discount Badge */}
                      {hasDiscount && (
                        <div style={{
                          position: "absolute",
                          top: "10px",
                          left: "10px",
                          backgroundColor: "#0008B2",
                          color: "#fff",
                          padding: "3px 10px",
                          fontSize: "12px",
                          fontWeight: 700,
                          borderRadius: "3px",
                          zIndex: 10,
                        }}>
                          -{item.discount}%
                        </div>
                      )}

                      {/* Image */}
                      <div style={{ width: "100%", height: "200px", overflow: "hidden" }}>
                        <img
                          src={item.image}
                          alt={item.title}
                          style={{ width: "100%", height: "100%", objectFit: "cover" }}
                        />
                      </div>

                      {/* Card Content */}
                      <div style={{ padding: "14px" }}>
                        {/* Title + Price row */}
                        <div style={{ display: "flex", justifyContent: "space-between", alignItems: "flex-start", marginBottom: "8px" }}>
                          <h4 style={{ margin: 0, color: "#000825", fontSize: "14px", fontWeight: 800, textTransform: "uppercase", lineHeight: "1.2", flex: 1 }}>
                            {item.title}
                          </h4>
                          <div style={{ textAlign: "right", marginLeft: "8px" }}>
                            <span style={{ color: "#0008B2", fontSize: "14px", fontWeight: 800 }}>
                              ₹{discountedPrice ? discountedPrice.toFixed(2) : rawPrice.toFixed(2)}
                            </span>
                            <span style={{ color: "#999", fontSize: "10px" }}> c₹ /per ton</span>
                            {hasDiscount && (
                              <div>
                                <del style={{ color: "#e44", fontSize: "11px" }}>₹{rawPrice.toFixed(2)}</del>
                                <span style={{ color: "#999", fontSize: "10px" }}> c₹ /per ton</span>
                              </div>
                            )}
                          </div>
                        </div>

                        {/* Physical State */}
                        <p style={{ margin: "4px 0 8px", color: "#888", fontSize: "11px" }}>Physical State: <span style={{ color: "#000825", fontWeight: 600 }}>Lump</span></p>

                        {/* Stars */}
                        <div style={{ display: "flex", gap: "2px", marginBottom: "10px" }}>
                          {Array.from({ length: 5 }).map((_, i) => (
                            <FaStar key={i} color={i < (item.rating || 0) ? "#FFD700" : "#f0f0f0"} size={12} />
                          ))}
                        </div>

                        {/* Specs row */}
                        <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: "4px 10px", fontSize: "11px", marginBottom: "12px" }}>
                          <span style={{ color: "#999" }}>MATERIAL: <span style={{ color: "#0008B2", fontWeight: 600 }}>Fine Iron ore</span></span>
                          <span style={{ color: "#999" }}>GRADE FE: <span style={{ color: "#0008B2", fontWeight: 600 }}>57%</span></span>
                          <span style={{ color: "#999" }}>FORM: <span style={{ color: "#0008B2", fontWeight: 600 }}>Powder</span></span>
                          <span style={{ color: "#999" }}>COLOR: <span style={{ color: "#0008B2", fontWeight: 600 }}>Grey</span></span>
                        </div>

                        {/* Buttons */}
                        <div style={{ display: "flex", gap: "8px" }}>
                          <Button
                            style={{ flex: 1, backgroundColor: "#000825", color: "#fff", border: "none", height: "36px", borderRadius: "20px", fontSize: "11px", fontWeight: 700 }}
                            onClick={(e) => { e.stopPropagation(); handleNavigate(item.id); }}
                          >
                            ORDER A QUOTE
                          </Button>
                          <Button
                            style={{ flex: 1, backgroundColor: "#2ECC71", color: "#fff", border: "none", height: "36px", borderRadius: "20px", fontSize: "11px", fontWeight: 700 }}
                            onClick={(e) => handleAddToCart(item, e)}
                          >
                            ADD TO CART
                          </Button>
                        </div>
                      </div>
                    </div>
                  </div>
                );
              })}
            </Carousel>
          )}

          {/* VIEW MORE Button */}
          <div style={{ textAlign: "center", marginTop: "35px" }}>
            <Button
              style={{ backgroundColor: "#000825", color: "#fff", border: "2px solid #000825", height: "46px", padding: "0 50px", borderRadius: "25px", fontWeight: 700, fontSize: "14px", letterSpacing: "1px" }}
              onClick={() => router.push("/products")}
            >
              VIEW MORE
            </Button>
          </div>
        </div>

        <div style={{ padding: "60px 0" }}>
          <h2 style={{ color: "#000825", textAlign: "center", textTransform: "uppercase", fontWeight: 900, fontSize: "32px", letterSpacing: "2px", marginBottom: "40px" }}>
            OUR BEST CHOICE PRODUCTS
          </h2>
          {loadingProducts ? (
            <Spin
              size="large"
              style={{ display: "block", margin: "50px auto" }}
            />
          ) : errorProducts ? (
            <Text type="danger">{errorProducts}</Text>
          ) : (
            <Row gutter={[20, 20]}>
              {/* Left Featured Product - Large Card */}
              <Col xs={24} lg={14}>
                {products.slice(0, 1).map((product) => {
                  const rawPrice = parseFloat(product.pricing?.replace(/[₹,]/g, "") ?? "0") || 0;
                  const discountPercent = parseFloat(product.discount) || 0;
                  const hasDiscount = discountPercent > 0;
                  const discountedPrice = hasDiscount ? rawPrice - rawPrice * (discountPercent / 100) : null;

                  return (
                    <div key={product.id}
                      style={{
                        backgroundImage: `url('${product.image}')`,
                        backgroundSize: "cover",
                        backgroundPosition: "center",
                        height: "500px",
                        borderRadius: "8px",
                        position: "relative",
                        overflow: "hidden",
                        cursor: "pointer",
                      }}
                      onClick={() => handleNavigate(product.id)}
                    >
                      {/* Dark Overlay at bottom */}
                      <div style={{
                        position: "absolute",
                        bottom: 0,
                        left: 0,
                        right: 0,
                        background: "rgba(0,8,34,0.82)",
                        padding: "30px",
                        color: "#fff",
                      }}>
                        <h3 style={{ color: "#fff", textTransform: "uppercase", fontWeight: 800, margin: "0 0 8px" }}>{product.title}</h3>
                        <p style={{ color: "rgba(255,255,255,0.8)", fontSize: "13px", marginBottom: "15px", lineHeight: "1.6" }}>
                          Our dedicated team of metallurgical experts works closely with clients to understand their unique needs and challenges. Whether you require spec...
                        </p>
                        <Button
                          style={{ backgroundColor: "#0008B2", color: "#fff", border: "none", height: "40px", padding: "0 30px", borderRadius: "5px", fontWeight: 700 }}
                          onClick={(e) => { e.stopPropagation(); handleNavigate(product.id); }}
                        >
                          ORDER A QUOTE
                        </Button>
                        <div style={{ display: "flex", flexWrap: "wrap", gap: "20px", marginTop: "20px" }}>
                          <span style={{ fontSize: "12px" }}>MATERIAL: <strong>Fine Iron ore</strong></span>
                          <span style={{ fontSize: "12px" }}>GRADE FE: <strong>57%</strong></span>
                          <span style={{ fontSize: "12px" }}>FORM: <strong>Powder</strong></span>
                          <span style={{ fontSize: "12px" }}>COLOR: <strong>Grey</strong></span>
                        </div>
                      </div>
                      {/* Arrow indicator */}
                      <div style={{ position: "absolute", bottom: "30px", right: "30px", width: "36px", height: "36px", border: "2px solid rgba(255,255,255,0.5)", borderRadius: "50%", display: "flex", alignItems: "center", justifyContent: "center" }}>
                        <FaArrowRight color="#fff" size={14} style={{ transform: "rotate(90deg)" }} />
                      </div>
                    </div>
                  );
                })}
              </Col>

              {/* Right 2x2 Product Cards Grid */}
              <Col xs={24} lg={10}>
                <Row gutter={[16, 16]}>
                  {products.slice(1, 5).map((item, index) => {
                    const rawPrice = parseFloat(item.pricing?.replace(/[₹,]/g, "") ?? "0") || 0;
                    const discountPercent = parseFloat(item.discount) || 0;
                    const hasDiscount = discountPercent > 0;
                    const discountedPrice = hasDiscount ? rawPrice - rawPrice * (discountPercent / 100) : null;

                    return (
                      <Col xs={24} sm={12} key={index}>
                        <div style={{ backgroundColor: "#fff", borderRadius: "8px", overflow: "hidden", border: "1px solid #ebebeb", cursor: "pointer" }}
                          onClick={() => handleNavigate(item.id)}>
                          <div style={{ height: "160px", overflow: "hidden" }}>
                            <img src={item.image} alt={item.title} style={{ width: "100%", height: "100%", objectFit: "cover" }} />
                          </div>
                          <div style={{ padding: "10px" }}>
                            <div style={{ display: "flex", justifyContent: "space-between", alignItems: "flex-start", marginBottom: "4px" }}>
                              <h5 style={{ margin: 0, color: "#000825", fontSize: "12px", fontWeight: 800, textTransform: "uppercase" }}>{item.title}</h5>
                              <div style={{ textAlign: "right" }}>
                                <div style={{ color: "#0008B2", fontSize: "12px", fontWeight: 700 }}>₹{discountedPrice ? discountedPrice.toFixed(2) : rawPrice.toFixed(2)}</div>
                                {hasDiscount && <del style={{ color: "#e44", fontSize: "10px" }}>₹{rawPrice.toFixed(2)}</del>}
                              </div>
                            </div>
                            <p style={{ margin: "2px 0 6px", color: "#888", fontSize: "10px" }}>Physical State: <span style={{ color: "#000825", fontWeight: 600 }}>Lump</span></p>
                            <div style={{ display: "flex", gap: "1px", marginBottom: "8px" }}>
                              {Array.from({ length: 5 }).map((_, i) => (
                                <FaStar key={i} color={i < (item.rating || 0) ? "#FFD700" : "#f0f0f0"} size={10} />
                              ))}
                            </div>
                            <div style={{ fontSize: "10px", color: "#888", marginBottom: "8px" }}>
                              <div>MATERIAL: <span style={{ color: "#0008B2" }}>Fine Iron ore</span>  GRADE FE: <span style={{ color: "#0008B2" }}>57%</span></div>
                              <div>FORM: <span style={{ color: "#0008B2" }}>Powder</span>  COLOR: <span style={{ color: "#0008B2" }}>Grey</span></div>
                            </div>
                            <div style={{ display: "flex", gap: "6px" }}>
                              <Button style={{ flex: 1, backgroundColor: "#000825", color: "#fff", border: "none", height: "28px", borderRadius: "14px", fontSize: "9px", fontWeight: 700, padding: 0 }}
                                onClick={(e) => { e.stopPropagation(); handleNavigate(item.id); }}>
                                ORDER A QUOTE
                              </Button>
                              <Button style={{ flex: 1, backgroundColor: "#2ECC71", color: "#fff", border: "none", height: "28px", borderRadius: "14px", fontSize: "9px", fontWeight: 700, padding: 0 }}
                                onClick={(e) => handleAddToCart(item, e)}>
                                ADD TO CART
                              </Button>
                            </div>
                          </div>
                        </div>
                      </Col>
                    );
                  })}
                </Row>
              </Col>
            </Row>
          )}
        </div>
      </AntLayout>

      {/* About Us Section */}
      <div style={{ backgroundColor: "#f8f9fb", padding: "80px 0" }}>
        <div className="fixed-content" style={{ maxWidth: "1200px", margin: "0 auto", padding: "0 20px" }}>
          <Row gutter={[40, 40]} align="middle">
            {/* Left: Text */}
            <Col xs={24} lg={12}>
              <div>
                <p style={{ color: "#0008B2", fontWeight: 600, textTransform: "uppercase", fontSize: "12px", letterSpacing: "2px", marginBottom: "10px" }}>About Us</p>
                <h2 style={{ color: "#000825", fontWeight: 800, fontSize: "32px", lineHeight: "1.3", marginBottom: "20px" }}>
                  Your Trusted Source for Metal Transformation
                </h2>
                <p style={{ color: "#666", lineHeight: "1.8", fontSize: "15px", marginBottom: "25px" }}>
                  Our dedicated team of metallurgical experts works closely with clients to understand their unique needs and challenges. Whether you require specialized alloys for aerospace applications or high-strength metals for automotive components, we&apos;re here to craft tailored solutions that meet and exceed your expectations. Your success is our success, and we take pride in being a trusted ally in your industry.
                </p>
                <div style={{ display: "flex", flexDirection: "column", gap: "14px" }}>
                  {[
                    "This Is How Steel Industry Will Look Like In 10 Years Time.",
                    "The Rank Of Steel Industry In Consumer's Market.",
                    "You Will Never Believe These Bizarre Truth Of Steel Industry."
                  ].map((point, i) => (
                    <div key={i} style={{ display: "flex", alignItems: "center", gap: "14px" }}>
                      <div style={{ width: "32px", height: "32px", backgroundColor: "#000825", borderRadius: "50%", display: "flex", alignItems: "center", justifyContent: "center", flexShrink: 0 }}>
                        <FaCircleArrowRight color="#fff" size={16} />
                      </div>
                      <p style={{ margin: 0, color: "#444", fontSize: "14px" }}>{point}</p>
                    </div>
                  ))}
                </div>
              </div>
            </Col>

            {/* Right: 3-image collage (Figma layout) */}
            <Col xs={24} lg={12}>
              <div style={{ position: "relative", height: "420px" }}>
                {/* Large image - bottom left */}
                <div style={{
                  position: "absolute",
                  left: 0,
                  bottom: 0,
                  width: "55%",
                  height: "85%",
                  borderRadius: "8px",
                  overflow: "hidden",
                  boxShadow: "0 8px 24px rgba(0,0,0,0.15)",
                }}>
                  <img src="/images/about.png" alt="Iron ore mining" style={{ width: "100%", height: "100%", objectFit: "cover" }} />
                </div>
                {/* Top right image */}
                <div style={{
                  position: "absolute",
                  right: 0,
                  top: 0,
                  width: "42%",
                  height: "48%",
                  borderRadius: "8px",
                  overflow: "hidden",
                  boxShadow: "0 8px 24px rgba(0,0,0,0.15)",
                }}>
                  <img src="/images/Industry.png" alt="Industry" style={{ width: "100%", height: "100%", objectFit: "cover" }} />
                </div>
                {/* Bottom right image */}
                <div style={{
                  position: "absolute",
                  right: 0,
                  bottom: 0,
                  width: "42%",
                  height: "48%",
                  borderRadius: "8px",
                  overflow: "hidden",
                  boxShadow: "0 8px 24px rgba(0,0,0,0.15)",
                }}>
                  <img src="/images/Iron-Steel.png" alt="Iron Steel" style={{ width: "100%", height: "100%", objectFit: "cover" }} />
                </div>
              </div>
            </Col>
          </Row>
        </div>
      </div>

      <div
        data-aos="zoom-in"
        className="mob--h6ff6d"
        style={{
          backgroundImage: `url('/images/Iron-Steel.png')`,
          height: "630px",
          margin: "50px 0 0",
          textAlign: "center",
          position: "relative",
          backgroundSize: "cover",
          backgroundRepeat: "no-repeat",
          backgroundAttachment: "fixed",
        }}
      >
        <div className="offer--h6ff6d">
          <h5>up to</h5>
          <h2>70% off</h2>
          <h6>On Iron & Steel Ore materials</h6>
          <Button
            className="contact--btn"
            aria-label="Order a quote for Iron & Steel"
          >
            ORDER A QUOTE
          </Button>
        </div>
      </div>

      <AntLayout className="fixed-content">
        <div className="new--arrivals">
          <h2>Iron Ore Products In Market</h2>
          {loadingProducts ? (
            <Spin
              size="large"
              style={{ display: "block", margin: "50px auto" }}
            />
          ) : errorProducts ? (
            <Text type="danger">{errorProducts}</Text>
          ) : (
            <Carousel {...settings}>
              {products
                .filter((item) => item.cat_id === 1)
                .map((item, index) => {
                  const rawPrice =
                    parseFloat(item.pricing?.replace(/[₹,]/g, "") ?? "0") || 0;
                  const discountPercent = parseFloat(item.discount) || 0;
                  const hasDiscount = discountPercent > 0;
                  const discountedPrice = hasDiscount
                    ? rawPrice - rawPrice * (discountPercent / 100)
                    : null;

                  return (
                    <div key={index}>
                      <Card
                        cover={
                          <div className="product--item">
                            <img
                              alt={item.title}
                              src={item.image}
                              loading="lazy"
                            />
                          </div>
                        }
                        style={{ width: "95%", height: "455px" }}
                        hoverable
                        onClick={() => handleNavigate(item.id)}
                      >
                        {hasDiscount && (
                          <h5 className="discount-price">
                            {item.discount}% OFF
                          </h5>
                        )}

                        <div className="card--body">
                          <Flex
                            gap="small"
                            wrap="wrap"
                            justify="space-between"
                            align="center"
                          >
                            <h5
                              style={{ cursor: "pointer" }}
                              onClick={(e) => {
                                e.stopPropagation();
                                handleNavigate(item.id);
                              }}
                            >
                              {item.title}
                            </h5>
                            <ul>
                              {Array.from({ length: item.rating || 0 }).map(
                                (_, i) => (
                                  <li key={i}>
                                    <FaStar color="#FFD700" />
                                  </li>
                                ),
                              )}
                            </ul>
                          </Flex>

                          <p>Category: {item.category || "N/A"}</p>
                          {hasDiscount && discountedPrice !== null ? (
                            <>
                              <p>
                                MRP: <del>₹{rawPrice.toFixed(2)}</del>
                              </p>
                              <p>
                                Discount Price:{" "}
                                <strong className="discountedPrice">
                                  ₹{discountedPrice.toFixed(2)}
                                </strong>
                              </p>
                            </>
                          ) : (
                            <p>
                              Price: <strong>₹{rawPrice.toFixed(2)}</strong>
                            </p>
                          )}
                        </div>
                        <Flex
                          style={{
                            marginTop: 20,
                            justifyContent: "space-between",
                          }}
                          gap="small"
                          wrap="wrap"
                        >
                          <Button
                            className="contact--btn"
                            aria-label={`Order a quote for ${item.title}`}
                            onClick={(e) => {
                              e.stopPropagation();
                              handleNavigate(item.id);
                            }}
                          >
                            ORDER A QUOTE
                          </Button>
                          <Button
                            className="request--brn"
                            aria-label={`Add ${item.title} to cart`}
                            onClick={(e) => handleAddToCart(item, e)}
                          >
                            ADD TO CART
                          </Button>
                        </Flex>
                      </Card>
                    </div>
                  );
                })}
            </Carousel>
          )}
        </div>
      </AntLayout>

      <Testimonial />
      <Footer />
    </>
  );
};

export default Home;
