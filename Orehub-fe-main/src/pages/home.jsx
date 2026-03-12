import axios from "axios";
import { useNavigate } from "react-router-dom";
import { motion } from "framer-motion";
import { FaStar } from "react-icons/fa";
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
import Layout from "../components/Header.jsx";
import Testimonial from "../components/testimonial.jsx";
import Footer from "../components/Footer.jsx";
import shop from "../assets/image/shop.png";
import customer from "../assets/image/customer.png";
import Steel from "../assets/image/Iron-Steel.png";
import bannerImage from "../assets/image/banner.png";
import IronOre from "../assets/image/products.png";

const { Content } = AntLayout;
const { Text, Title } = Typography;

const contentStyle = {
  height: "300px",
  color: "#fff",
  lineHeight: "160px",
  textAlign: "center",
  background: "#364d79",
};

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

const onChange = (currentSlide) => {};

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

const text = `
Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempora ducimus possimus voluptatum similique! Provident ad a perferendis aperiam rem quo culpa, rerum ipsum accusamus explicabo obcaecati nemo hic iste tempore nisi laboriosam fugiat saepe sapiente repellendus similique! Repellat magni quod, reprehenderit quibusdam est expedita nam consequatur fugiat necessitatibus natus ut.
`;

const items = [
  {
    key: "1",
    label: "Global Reach",
    children: <p>{text}</p>,
  },
  {
    key: "2",
    label: "Extensive Industry Experience",
    children: <p>{text}</p>,
  },
  {
    key: "3",
    label: "Commitment to Quality",
    children: <p>{text}</p>,
  },
  {
    key: "4",
    label: "Global Reach",
    children: <p>{text}</p>,
  },
  {
    key: "5",
    label: "Extensive Industry Experience",
    children: <p>{text}</p>,
  },
  {
    key: "6",
    label: "Commitment to Quality",
    children: <p>{text}</p>,
  },
];

const Home = () => {
  const navigate = useNavigate();
  const [products, setProducts] = useState([]);
  const [loadingProducts, setLoadingProducts] = useState(true);
  const [errorProducts, setErrorProducts] = useState(null);

  const handleNavigate = (productId) => {
    if (productId) {
      navigate(`/product_details/${productId}`);
    } else {
      console.error("Product ID is not defined.");
    }
  };

  const handleAddToCart = async (product, e) => {
    e.stopPropagation();
    try {
      await axios.post("/public/api/cart", {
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

        const [productsResponse, testimonialsResponse] = await Promise.all([
          axios.get("/public/api/products"),
          axios.get("/public/api/testimonials"),
        ]);

        const formattedProducts = productsResponse.data.map((item) => ({
          id: item.id,
          title: item.title,
          rating: item.rating,
          pricing: item.price,
          discount: item.discount,
          image: `/public/images/ProductMainImages/${item.image}`,
          category: item.category,
          cat_id: item.cat_id,
        }));

        const formattedTestimonials = testimonialsResponse.data.map((item) => ({
          id: item.id,
          name: item.name,
          designation: item.designation,
          company: item.company,
          testimonial: item.testimonial,
          image: `http://localhost:5173/src/assets/image/${item.image}`, // Updated path
        }));

        setProducts(formattedProducts);
      } catch (err) {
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

  console.log(products);
  return (
    <>
      <Layout />
      <section
        className="hero--bg"
        style={{
          backgroundImage: `url('${bannerImage}')`,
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
                    onClick={() => navigate("/contact")}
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
              src={shop}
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
              src={customer}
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
        <div data-aos="fade-up">
          {loadingProducts ? (
            <Spin size="large" style={{ display: "block" }} />
          ) : errorProducts ? (
            <Text type="danger">{errorProducts}</Text>
          ) : (
            <Row gutter={0}>
              {products
                .filter((product) => parseFloat(product.discount) >= 50)
                .slice(0, 3)
                .map((product, index) => {
                  const rawPrice =
                    parseFloat(product.pricing.replace(/[₹,]/g, "")) || 0;
                  const discountPercent = parseFloat(product.discount) || 0;
                  const hasDiscount = discountPercent > 0;
                  const discountedPrice = hasDiscount
                    ? rawPrice - rawPrice * (discountPercent / 100)
                    : null;

                  return (
                    <Col xs={24} md={8} key={index}>
                      <div
                        className="iro--ore--fines"
                        style={{
                          backgroundImage: `url('${product.image}')`,
                          backgroundSize: "cover",
                          backgroundRepeat: "no-repeat",
                          height: "330px",
                        }}
                      >
                        <div className="iron--box--card">
                          <h3
                            style={{ cursor: "pointer" }}
                            onClick={() => handleNavigate(product.id)}
                          >
                            {product.title}
                          </h3>
                          <h5>
                            {product.category || "N/A"} {product.discount}% Off
                          </h5>
                          <ul>
                            {Array.from({ length: product.rating || 0 }).map(
                              (_, i) => (
                                <li key={i}>
                                  <FaStar color="#FFD700" fontSize="20px" />
                                </li>
                              ),
                            )}
                          </ul>

                          <div className="hover--box">
                            <div className="price-info">
                              {hasDiscount ? (
                                <p>
                                  Discount Price -{" "}
                                  <strong>₹{discountedPrice.toFixed(2)}</strong>{" "}
                                  <br />
                                  MRP - <del>₹{rawPrice.toFixed(2)}</del>
                                </p>
                              ) : (
                                <p>
                                  Price -{" "}
                                  <strong>₹{rawPrice.toFixed(2)}</strong>
                                </p>
                              )}
                            </div>

                            <Flex gap="small" wrap>
                              <Button
                                className="contact--btn"
                                aria-label={`Order a quote for ${product.title}`}
                                onClick={() => handleNavigate(product.id)}
                              >
                                ORDER A QUOTE
                              </Button>
                            </Flex>
                          </div>
                        </div>
                      </div>
                    </Col>
                  );
                })}
            </Row>
          )}
        </div>

        <div
          className="new--arrivals"
          data-aos="fade-right"
          data-aos-anchor-placement="center-center"
        >
          <h2>New Arrivals</h2>
          {loadingProducts ? (
            <Spin
              size="large"
              style={{ display: "block", margin: "50px auto" }}
            />
          ) : errorProducts ? (
            <Text type="danger">{errorProducts}</Text>
          ) : (
            <Carousel afterChange={onChange} {...settings}>
              {products.map((item, index) => {
                const rawPrice =
                  parseFloat(item.pricing.replace(/[₹,]/g, "")) || 0;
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
                        <h5 className="discount-price">{item.discount}% OFF</h5>
                      )}

                      <div className="card--body">
                        <Flex
                          gap="small"
                          wrap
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
                        {hasDiscount ? (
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
                        wrap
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

        <div className="new--arrivals best--product">
          <h2>Best Choice Products</h2>
          {loadingProducts ? (
            <Spin
              size="large"
              style={{ display: "block", margin: "50px auto" }}
            />
          ) : errorProducts ? (
            <Text type="danger">{errorProducts}</Text>
          ) : (
            <Row gutter={[16, 16]}>
              {/* Left Static Column */}
              <Col xs={24} sm={24} md={24} lg={12} xl={12}>
                <div
                  className="products--bg"
                  style={{
                    backgroundImage: `url('${IronOre}')`,
                    backgroundPosition: "center",
                    backgroundSize: "cover",
                    backgroundRepeat: "no-repeat",
                    height: "530px",
                    borderRadius: 10,
                    position: "relative",
                  }}
                >
                  <Button
                    className="contact--btn btn"
                    aria-label="Order a quote for Iron Ore Fines"
                  >
                    ORDER A QUOTE
                  </Button>
                </div>

                <Row gutter={[16, 16]} style={{ marginTop: 15 }}>
                  <Col xs={24} sm={12} md={12} lg={12} xl={12}>
                    <div className="experience" style={{ height: "380px" }}>
                      <h5>22 +</h5>
                      <hr />
                      <h6>
                        Years <br /> Experience <br /> Working
                      </h6>
                    </div>
                  </Col>

                  <Col xs={24} sm={12} md={12} lg={12} xl={12}>
                    <div
                      className="products--bg"
                      style={{
                        backgroundImage: `url('${Steel}')`,
                        backgroundSize: "cover",
                        backgroundRepeat: "no-repeat",
                        height: "380px",
                        position: "relative",
                        backgroundPosition: "center",
                      }}
                    >
                      <div className="iron--ore--fines">
                        <h5>Grey Iron Ore</h5>
                        <Button
                          className="contact--btn"
                          aria-label="Order a quote for Grey Iron Ore"
                        >
                          ORDER A QUOTE
                        </Button>
                      </div>
                    </div>
                  </Col>
                </Row>
              </Col>
              {/* Right Product Cards */}

              <Col xs={24} sm={24} md={24} lg={12} xl={12} className="mob-view">
                <Row gutter={[16, 16]}>
                  {products
                    .filter((item) => item.rating >= 4)
                    .slice(0, 4)
                    .map((item, index) => {
                      const rawPrice =
                        parseFloat(item.pricing.replace(/[₹,]/g, "")) || 0;
                      const discountPercent = parseFloat(item.discount) || 0;
                      const hasDiscount = discountPercent > 0;
                      const discountedPrice = hasDiscount
                        ? rawPrice - rawPrice * (discountPercent / 100)
                        : null;

                      return (
                        <Col
                          xs={24}
                          sm={12}
                          md={12}
                          lg={12}
                          xl={12}
                          key={index}
                        >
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
                                wrap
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
                              {hasDiscount ? (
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
                              wrap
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
                        </Col>
                      );
                    })}
                </Row>
              </Col>
            </Row>
          )}
        </div>
      </AntLayout>

      <div
        data-aos="zoom-in"
        className="mob--h6ff6d"
        style={{
          backgroundImage: `url('${Steel}')`,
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
            <Carousel afterChange={onChange} {...settings}>
              {products
                .filter((item) => item.cat_id === 1)
                .map((item, index) => {
                  const rawPrice =
                    parseFloat(item.pricing.replace(/[₹,]/g, "")) || 0;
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
                            wrap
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
                          {hasDiscount ? (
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
                          wrap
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
