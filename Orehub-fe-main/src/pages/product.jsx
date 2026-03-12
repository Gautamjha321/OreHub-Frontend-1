import axios from "axios";
import { useNavigate } from "react-router-dom";
import { motion } from "framer-motion";
import { useState, useEffect, useMemo } from "react";
import {
  Tabs,
  Row,
  Col,
  Flex,
  Button,
  Card,
  Collapse,
  Carousel,
  Layout as AntLayout,
  Typography,
  message,
  Spin,
} from "antd";
import { FaStar } from "react-icons/fa";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import boxIron from "../assets/image/boxIron.png";
import ironFour from "../assets/image/Iron-4.png";
import ironFive from "../assets/image/Iron-5.png";
import ironSix from "../assets/image/Iron-6.png";
import ironSeven from "../assets/image/Iron-7.png";
import Industry from "../assets/image/Industry.png";
import coat from "../assets/image/double-coat.png";
import user from "../assets/image/user-1.png";

const { Content } = AntLayout;
const { TabPane } = Tabs;

// Static products array for fallback
const staticProducts = [
  {
    id: 1,
    title: "Grey Iron Ore",
    physicalState: "Lump",
    material: "Fine Iron ore",
    form: "Powder",
    rating: 5,
    price1: "₹ 23.90",
    price2: "₹28.72",
    materialPercent: "57%",
    color: "Grey",
    image: ironFour,
    cat_id: 1,
    category: "Iron Ore",
  },
  {
    id: 2,
    discount: "off 20%",
    title: "Grey Iron Ore",
    physicalState: "Lump",
    material: "Fine Iron ore",
    form: "Powder",
    rating: 5,
    price1: "₹ 23.90",
    price2: "₹28.72",
    materialPercent: "57%",
    color: "Grey",
    image: ironFive,
    cat_id: 2,
    category: "Processed Ore",
  },
  {
    id: 3,
    title: "Grey Iron Ore",
    physicalState: "Lump",
    material: "Fine Iron ore",
    form: "Powder",
    rating: 5,
    price1: "₹ 23.90",
    price2: "₹28.72",
    materialPercent: "57%",
    color: "Grey",
    image: ironSix,
    cat_id: 1,
    category: "Iron Ore",
  },
  {
    id: 4,
    title: "Grey Iron Ore",
    physicalState: "Lump",
    material: "Fine Iron ore",
    form: "Powder",
    rating: 5,
    price1: "₹ 23.90",
    price2: "₹28.72",
    materialPercent: "57%",
    color: "Grey",
    image: ironSeven,
    cat_id: 2,
    category: "Processed Ore",
  },
  // Add more products as needed
];

const steps = [
  {
    number: "01",
    title: "DISCUSSIONS ABOUT RAW MATERIALS",
    desc: "Lorem ipsum sed do eiusmod tempor incididunt Lorem ipsum dolor sit amet, consectetur adipisic ing elit, sed do eiusmod tempor incididunt",
  },
  {
    number: "02",
    title: "START WORK WITH WORKERS",
    desc: "Lorem ipsum dolor sit amet, consectetur adipisic ing elit, sed do eiusmod tempor incididunt  adipisic ing elit, sed do eiusmod tempor incididunt",
  },
  {
    number: "03",
    title: "HANDOVER & SAVE WORLD",
    desc: "Lorem ipsum dolor sit amet, consectetur adipisic ing elit, sed do eiusmod tempor incididunt Lorem ipsum dolor sit amet, consectetur adipisic ing elit, ",
  },
];

const text = `
Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempora ducimus possimus voluptatum similique! Provident ad a perferendis aperiam rem quo culpa, rerum ipsum accusamus explicabo obcaecati nemo hic iste tempore nisi laboriosam fugiat saepe sapiente repellendus similique!
`;

const items = [
  { key: "1", label: "Global Reach", children: <p>{text}</p> },
  { key: "2", label: "Extensive Industry Experience", children: <p>{text}</p> },
  { key: "3", label: "Commitment to Quality", children: <p>{text}</p> },
  { key: "4", label: "Global Reach", children: <p>{text}</p> },
  { key: "5", label: "Extensive Industry Experience", children: <p>{text}</p> },
  { key: "6", label: "Commitment to Quality", children: <p>{text}</p> },
];

const testimonial = {
  dots: false,
  infinite: true,
  speed: 500,
  slidesToShow: 2,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 3000,
  responsive: [
    { breakpoint: 1024, settings: { slidesToShow: 2, slidesToScroll: 1 } },
    { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1 } },
  ],
};

const Product = () => {
  const navigate = useNavigate();
  const [products, setProducts] = useState([]);
  const [categories, setCategories] = useState([]);
  const [loadingProducts, setLoadingProducts] = useState(true);
  const [errorProducts, setErrorProducts] = useState(null);
  const [activeTab, setActiveTab] = useState("all");
  const [tabLoading, setTabLoading] = useState({});

  const handleNavigate = (productId) => {
    if (productId) {
      navigate(`/product_details/${productId}`);
    } else {
      console.error("Product ID is not defined.");
    }
  };

  const handleAddToCart = (item, e) => {
    e.stopPropagation();
    message.success(`${item.title} added to cart!`);
    // Add your cart logic here
  };

  useEffect(() => {
    const fetchData = async (retries = 3) => {
      try {
        setLoadingProducts(true);
        setTabLoading((prev) => ({ ...prev, all: true }));

        const [productsResponse, categoriesResponse] = await Promise.all([
          axios.get("/public/api/products"),
          axios.get("/public/api/categories"),
        ]);

        const formattedProducts = productsResponse.data.map((item) => ({
          id: item.id,
          title: item.title,
          rating: item.rating || 0,
          pricing: item.price,
          discount: item.discount,
          image: `/public/images/ProductMainImages/${item.image}`,
          category: item.category,
          cat_id: item.cat_id,
        }));

        setProducts(formattedProducts);
        setCategories(categoriesResponse.data);
      } catch (err) {
        if (retries > 0) {
          await new Promise((resolve) => setTimeout(resolve, 1000));
          return fetchData(retries - 1);
        }
        setProducts(staticProducts);
        setCategories([
          { id: 1, name: "Iron Ore" },
          { id: 2, name: "Processed Ore" },
        ]);
        setErrorProducts("Using fallback data due to API failure.");
      } finally {
        setLoadingProducts(false);
        setTabLoading((prev) => ({ ...prev, all: false }));
      }
    };

    fetchData();
  }, []);

  const handleTabChange = (key) => {
    setActiveTab(key);
    setTabLoading((prev) => ({ ...prev, [key]: true }));
    setTimeout(() => {
      setTabLoading((prev) => ({ ...prev, [key]: false }));
    }, 500);
  };

  const filteredProducts = useMemo(() => {
    if (activeTab === "all") {
      return products;
    }
    return products.filter((item) => item.cat_id === parseInt(activeTab));
  }, [products, activeTab]);

  return (
    <>
      <Layout />
      <section className="banner--h5k8g63n9">
        <Content className="fixed-content">
          <div className="hero-content">
            <h1>Materials</h1>
          </div>
        </Content>
      </section>

      <Content className="fixed-content">
        <div className="professionals">
          <h2>Our Category</h2>
        </div>

        <div className="new--arrivals">
          {loadingProducts ? (
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              transition={{ duration: 0.5 }}
            >
              <Flex
                justify="center"
                align="center"
                style={{ minHeight: "300px" }}
                role="alert"
                aria-live="polite"
              >
                <Spin size="large" tip="Loading products..." />
              </Flex>
            </motion.div>
          ) : errorProducts ? (
            <Flex
              justify="center"
              align="center"
              style={{ minHeight: "300px" }}
              role="alert"
              aria-live="polite"
            >
              <Typography.Text type="danger">
                Error: {errorProducts}
              </Typography.Text>
            </Flex>
          ) : (
            <Tabs defaultActiveKey="all" onChange={handleTabChange}>
              <TabPane tab="View All" key="all">
                {tabLoading["all"] ? (
                  <motion.div
                    initial={{ opacity: 0 }}
                    animate={{ opacity: 1 }}
                    transition={{ duration: 0.5 }}
                  >
                    <Flex
                      justify="center"
                      align="center"
                      style={{ minHeight: "300px" }}
                      role="alert"
                      aria-live="polite"
                    >
                      <Spin size="large" tip="Loading products..." />
                    </Flex>
                  </motion.div>
                ) : filteredProducts.length === 0 ? (
                  <Flex
                    justify="center"
                    align="center"
                    style={{ minHeight: "300px" }}
                    role="alert"
                    aria-live="polite"
                  >
                    <Typography.Text>
                      No data found for this category.
                    </Typography.Text>
                  </Flex>
                ) : (
                  <Row gutter={[16, 16]}>
                    {filteredProducts.map((item, index) => {
                      const rawPrice =
                        parseFloat(item.pricing?.replace(/[₹,]/g, "")) || 0;
                      const discountPercent = parseFloat(item.discount) || 0;
                      const hasDiscount = discountPercent > 0;
                      const discountedPrice = hasDiscount
                        ? rawPrice - rawPrice * (discountPercent / 100)
                        : null;

                      return (
                        <Col key={index} xs={24} sm={12} md={12} lg={6} xl={6}>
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
                                onClick={(e) => {
                                  e.stopPropagation();
                                  handleNavigate(item.id);
                                }}
                              >
                                ORDER A QUOTE
                              </Button>
                              <Button
                                className="request--brn"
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
                )}
              </TabPane>

              {categories.map((category) => (
                <TabPane tab={category.name} key={category.id}>
                  {tabLoading[category.id] ? (
                    <motion.div
                      initial={{ opacity: 0 }}
                      animate={{ opacity: 1 }}
                      transition={{ duration: 0.5 }}
                    >
                      <Flex
                        justify="center"
                        align="center"
                        style={{ minHeight: "300px" }}
                        role="alert"
                        aria-live="polite"
                      >
                        <Spin
                          size="large"
                          tip={`Loading ${category.name} products...`}
                        />
                      </Flex>
                    </motion.div>
                  ) : filteredProducts.length === 0 ? (
                    <Flex
                      justify="center"
                      align="center"
                      style={{ minHeight: "300px" }}
                      role="alert"
                      aria-live="polite"
                    >
                      <Typography.Text>
                        No data found for {category.name}.
                      </Typography.Text>
                    </Flex>
                  ) : (
                    <Row gutter={[16, 16]}>
                      {filteredProducts.map((item, index) => {
                        const rawPrice =
                          parseFloat(item.pricing?.replace(/[₹,]/g, "")) || 0;
                        const discountPercent = parseFloat(item.discount) || 0;
                        const hasDiscount = discountPercent > 0;
                        const discountedPrice = hasDiscount
                          ? rawPrice - rawPrice * (discountPercent / 100)
                          : null;

                        return (
                          <Col
                            key={index}
                            xs={24}
                            sm={12}
                            md={12}
                            lg={6}
                            xl={6}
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
                                    {Array.from({
                                      length: item.rating || 0,
                                    }).map((_, i) => (
                                      <li key={i}>
                                        <FaStar color="#FFD700" />
                                      </li>
                                    ))}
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
                                    Price:{" "}
                                    <strong>₹{rawPrice.toFixed(2)}</strong>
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
                                  onClick={(e) => {
                                    e.stopPropagation();
                                    handleNavigate(item.id);
                                  }}
                                >
                                  ORDER A QUOTE
                                </Button>
                                <Button
                                  className="request--brn"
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
                  )}
                </TabPane>
              ))}
            </Tabs>
          )}
        </div>
      </Content>

      <div
        className="Industry"
        style={{
          backgroundImage: `url('${Industry}')`,
          backgroundSize: "cover",
          backgroundRepeat: "no-repeat",
          height: "450px",
          margin: "50px 0",
          position: "relative",
        }}
      >
        <Content className="fixed-content">
          <div className="industry--G6J8F5">
            <h2>
              Gets an Quotation For <br />
              Your Industry
            </h2>
            <Flex gap="small" wrap>
              <Button className="contact--btn">Get Quote</Button>
              <h5>
                Call us Now <br /> +91 83288 93195
              </h5>
            </Flex>
          </div>
        </Content>
      </div>

      <Content className="fixed-content">
        <div className="new--arrivals">
          <h2></h2>
          <br />
          <Row gutter={[16, 16]}>
            <Col xs={{ span: 24, order: 2 }} md={{ span: 12, order: 1 }}>
              <div className="about">
                <h5>How It Work</h5>
                <h5>
                  Our Company Working <br /> Process
                </h5>
                <div className="steps-container">
                  {steps.map((step, index) => (
                    <div className="step-box" key={index}>
                      <div className="step-number">{step.number}</div>
                      <div className="step-content">
                        <h3
                          dangerouslySetInnerHTML={{
                            __html: step.title
                              .replace(/(&|AND|&)/gi, "&")
                              .replace(
                                /(RAW MATERIALS|WORK WITH WORKERS|SAVE WORLD)/g,
                                "<span>$1</span>",
                              ),
                          }}
                        />
                        <p>{step.desc}</p>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            </Col>
            <Col xs={{ span: 24, order: 1 }} md={{ span: 12, order: 2 }}>
              <div className="abou--image">
                <img alt="about" src={boxIron} />
              </div>
            </Col>
          </Row>
        </div>
      </Content>

      <div className="Collapsible">
        <h2>Frequently Asked Question</h2>
        <AntLayout className="fixed-content">
          <Collapse accordion items={items} />
        </AntLayout>
      </div>

      <AntLayout className="fixed-content">
        <div className="new--arrivals">
          <h2>What Our Customers Say</h2>
          <p className="small--text">
            Mauris ornare tellus et cursus volutpat. Praesent neque justo,
            dapibus id vestibulum nec, accumsan vitae sapien. Curabitur tempus
            tortor sit amet sapien.
          </p>
        </div>
        <div className="testimonials">
          <Carousel afterChange={() => {}} {...testimonial}>
            <div className="testimonial--box">
              <img className="coat" src={coat} alt="coat" />
              <p>
                Doloremque laudantium, totam rem aperiam, eaque ipsa quae ab
                illo inventore veritatis et quasi architecto beatae vitae dicta
                sunt explicabo. Nemo enim ipsam voluptatem quia.
              </p>
              <div className="user">
                <img src={user} alt="user" />
                <div>
                  <h5>Marcus Finn</h5>
                  <h6>CEO, Axura</h6>
                </div>
              </div>
            </div>
            <div className="testimonial--box">
              <img className="coat" src={coat} alt="coat" />
              <p>
                Doloremque laudantium, totam rem aperiam, eaque ipsa quae ab
                illo inventore veritatis et quasi architecto beatae vitae dicta
                sunt explicabo. Nemo enim ipsam voluptatem quia.
              </p>
              <div className="user">
                <img src={user} alt="user" />
                <div>
                  <h5>Marcus Finn</h5>
                  <h6>CEO, Axura</h6>
                </div>
              </div>
            </div>
          </Carousel>
        </div>
      </AntLayout>
      <Footer />
    </>
  );
};

export default Product;
