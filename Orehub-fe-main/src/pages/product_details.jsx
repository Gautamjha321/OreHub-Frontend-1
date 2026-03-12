import axios from "axios";
import Slider from "react-slick";
import "ckeditor5/ckeditor5.css";
import "slick-carousel/slick/slick.css";
import { useState, useEffect } from "react";
import "slick-carousel/slick/slick-theme.css";
import { CKEditor } from "@ckeditor/ckeditor5-react";
import { useParams, useNavigate } from "react-router-dom";
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";
import {
  Tabs,
  Layout as AntLayout,
  Row,
  Col,
  Flex,
  Card,
  Select,
  Rate,
  message,
  Spin,
  Carousel,
  Input,
  Button,
  Tooltip,
  Avatar,
} from "antd";
import { FaStar, FaInfoCircle } from "react-icons/fa";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import Testimonial from "../components/testimonial.jsx";

const { Content } = AntLayout;
const { TabPane } = Tabs;

const steps = [
  {
    number: "01",
    title: "DISCUSSIONS ABOUT RAW MATERIALS",
    desc: "Lorem ipsum sed do eiusmod tempor incididunt Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt",
  },
  {
    number: "02",
    title: "START WORK WITH WORKERS",
    desc: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt adipiscing elit, sed do eiusmod tempor incididunt",
  },
  {
    number: "03",
    title: "HANDOVER & SAVE WORLD",
    desc: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt Lorem ipsum dolor sit amet, consectetur adipiscing elit",
  },
];

const text = `
Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempora ducimus possimus voluptatum similique! Provident ad a perferendis aperiam rem quo culpa, rerum ipsum accusamus explicabo obcaecati nemo hic iste tempore nisi laboriosam fugiat saepe sapiente repellendus similique! Repellat magni quod, reprehenderit quibusdam est expedita nam consequatur fugiat necessitatibus natus ut.
`;

const items = [
  { key: "1", label: "Global Reach", children: <p>{text}</p> },
  { key: "2", label: "Extensive Industry Experience", children: <p>{text}</p> },
  { key: "3", label: "Commitment to Quality", children: <p>{text}</p> },
  { key: "4", label: "Global Reach", children: <p>{text}</p> },
  { key: "5", label: "Extensive Industry Experience", children: <p>{text}</p> },
  { key: "6", label: "Commitment to Quality", children: <p>{text}</p> },
];

const testimonialSettings = {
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

const carouselSettings = {
  dots: true,
  infinite: true,
  speed: 500,
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 3000,
  responsive: [
    { breakpoint: 1024, settings: { slidesToShow: 2, slidesToScroll: 1 } },
    { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1 } },
  ],
};

const specs = [
  { label: "Sales Package", value: "40 blue | 7 black | 3 red" },
  { label: "Ink Color", value: "Blue, Black & Red" },
  { label: "Model Number", value: "XO Pack of 50" },
  { label: "Nib Finish", value: "TC" },
  { label: "Nib Grade", value: "MEDIUM" },
  { label: "Mechanism", value: "Snap On" },
  { label: "Width", value: "7 mm" },
  { label: "Length", value: "15 mm" },
  { label: "Weight", value: "900.90 g" },
  { label: "Net Quantity", value: "50" },
];

const gallerySettings = {
  dots: true,
  infinite: true,
  speed: 300,
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: false,
  cssEase: "ease-in-out",
  responsive: [
    { breakpoint: 1024, settings: { slidesToShow: 2, slidesToScroll: 1 } },
    { breakpoint: 768, settings: { slidesToShow: 1, slidesToScroll: 1 } },
  ],
};

const ProductDetails = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const [quantity, setQuantity] = useState(1);
  const [product, setProduct] = useState(null);
  const [relatedProducts, setRelatedProducts] = useState([]);
  const [productLoading, setProductLoading] = useState(true);
  const [relatedProductsLoading, setRelatedProductsLoading] = useState(true);
  const [error, setError] = useState(null);
  const [mainImage, setMainImage] = useState(null);
  const [isZoomed, setIsZoomed] = useState(false);
  const [zoomPosition, setZoomPosition] = useState({ x: 0, y: 0 });
  const [editorData, setEditorData] = useState("");
  const [tonOptions, setTonOptions] = useState([]);

  const handleNavigate = (productId) => {
    if (productId) {
      navigate(`/product/${productId}`);
      window.scrollTo(0, 0);
    } else {
      console.error("Product ID is undefined");
    }
  };

  useEffect(() => {
    const fetchProduct = async () => {
      try {
        setProductLoading(true);
        const response = await axios.get(`/public/api/productsDetails/${id}`);
        const item = response.data;
        setProduct(item);
        setMainImage(
          item.product_image
            ? `/public/images/ProductMainImages/${item.product_image}`
            : null,
        );
        const compositionsText = item.compositions
          ? item.compositions
          : "<p>No compositions available</p>";
        setEditorData(compositionsText);
        fetchRelatedProducts(item.catg_id);
      } catch (err) {
        setError(err.message || "Failed to fetch product");
        message.error("Failed to load product. Please try again later.");
      } finally {
        setProductLoading(false);
      }
    };

    const fetchRelatedProducts = async (catId) => {
      try {
        setRelatedProductsLoading(true);
        const response = await axios.get(
          `/public/api/relatedProducts/${catId}`,
        );
        const formattedProducts = response.data.map((item) => ({
          id: item.id,
          title: item.title,
          rating: item.rating,
          pricing: item.price,
          discount: item.discount,
          image: `/public/images/ProductMainImages/${item.image}`,
          category: item.category,
          cat_id: item.cat_id,
        }));
        setRelatedProducts(formattedProducts);
      } catch (err) {
        setError(err.message || "Failed to fetch related products");
        message.error(
          "Failed to load related products. Please try again later.",
        );
      } finally {
        setRelatedProductsLoading(false);
      }
    };

    fetchProduct();
  }, [id]);

  useEffect(() => {
    const fetchTonValues = async () => {
      try {
        const response = await axios.get("/public/api/tonValue");

        // Extract both formatted options and raw values
        const rawTonValues = response.data.map((item) =>
          parseFloat(item.ton_value),
        );
        const formattedOptions = rawTonValues.map((val) => ({
          value: `${val} Ton`,
          label: `${val} Ton`,
        }));

        // Set dropdown options
        setTonOptions([
          ...formattedOptions,
          { value: "Custom...", label: "Custom..." },
        ]);

        // Save raw numeric values in another state
        setRawTonList(rawTonValues);
      } catch (error) {
        console.error("Error fetching ton options", error);
      }
    };

    fetchTonValues();
  }, []);

  const handleQuantityChange = (action) => {
    if (action === "decrease" && quantity > 1) setQuantity(quantity - 1);
    if (action === "increase") setQuantity(quantity + 1);
  };

  const handleAddToCart = (item, e) => {
    e.stopPropagation();
    message.success(`${item.title} added to cart`);
  };

  const handleImageHover = (img) => {
    setMainImage(img);
    setIsZoomed(false); // Reset zoom when changing image
  };

  const handleImageClick = () => {
    setIsZoomed(!isZoomed);
  };

  const handleMouseMove = (e) => {
    if (isZoomed) {
      const { left, top, width, height } = e.target.getBoundingClientRect();
      const x = ((e.clientX - left) / width) * 100;
      const y = ((e.clientY - top) / height) * 100;
      setZoomPosition({ x, y });
    }
  };

  const handleMouseLeave = () => {
    setIsZoomed(false);
  };

  // Only show error if no product data is available
  if (error && !product && !productLoading) {
    return (
      <div style={{ textAlign: "center", padding: "50px" }}>
        {error || "Product not found"}
      </div>
    );
  }

  const [tonValue, setTonValue] = useState(1); // default to 1 ton

  const basePricePerTon =
    parseFloat(product?.price_per_unit?.replace(/[₹,]/g, "")) || 0;

  const rawPriceFp = basePricePerTon * tonValue;

  const discountPercentFp = product?.percentage
    ? parseFloat(product.percentage.toString().replace(/[^0-9.]/g, "")) || 0
    : 0;

  const hasDiscountFp = discountPercentFp > 0;

  const discountedPriceFp = hasDiscountFp
    ? rawPriceFp - rawPriceFp * (discountPercentFp / 100)
    : rawPriceFp;

  const galleryImages = product?.gallery
    ? product.gallery
        .map((img) => img && `/public/images/ProductGalleryImages/${img}`)
        .filter(Boolean)
    : [
        product?.product_image
          ? `/public/images/ProductMainImages/${product.product_image}`
          : "",
      ].filter(Boolean);
  const [selectedValue, setSelectedValue] = useState("");
  const [isCustom, setIsCustom] = useState(false);
  const [customValue, setCustomValue] = useState("");

  const onChange = (value) => {
    if (value === "Custom...") {
      setIsCustom(true);
      setSelectedValue("");
      setCustomValue("");
      setTonValue(1); // default
    } else {
      setIsCustom(false);
      setSelectedValue(value);
      const numericTon = parseFloat(value); // "10 Ton" => 10
      setTonValue(isNaN(numericTon) ? 1 : numericTon);
    }
  };

  const onSearch = (value) => {
    console.log("search:", value);
  };

  const handleCustomChange = (e) => {
    const val = e.target.value;
    setCustomValue(val);
    const parsed = parseFloat(val);
    setTonValue(parsed > 0 ? parsed : 1);
  };
  return (
    <>
      <Layout />
      <section className="banner--h5k8g63n9">
        <Content className="fixed-content">
          <div className="hero-content">
            <h1>OUR MATERIALS</h1>
          </div>
        </Content>
      </section>

      <Content className="fixed-content">
        <div className="product--details">
          <Row gutter={[16, 16]}>
            <Col xs={24} sm={9} md={9} lg={9} xl={9}>
              {productLoading ? (
                <div style={{ textAlign: "center", padding: "50px" }}>
                  <Spin size="large" />
                </div>
              ) : error && !product ? (
                <div style={{ textAlign: "center", padding: "50px" }}>
                  {error || "Failed to load product images"}
                </div>
              ) : (
                <>
                  <div
                    className="main-image-container"
                    style={{
                      position: "relative",
                      overflow: "hidden",
                      width: "100%",
                      height: "380px",
                    }}
                    onClick={handleImageClick}
                    onMouseMove={handleMouseMove}
                    onMouseLeave={handleMouseLeave}
                  >
                    <img
                      src={mainImage || "https://via.placeholder.com/400"}
                      alt={
                        product?.name ? `${product.name} Main` : "Product Main"
                      }
                      style={{
                        width: "99%",
                        height: "95%",
                        objectFit: "contain",
                        transition: "transform 0.3s ease",
                        transform: isZoomed
                          ? `scale(2) translate(-${zoomPosition.x / 2}%, -${
                              zoomPosition.y / 2
                            }%)`
                          : "scale(1)",
                        cursor: isZoomed ? "zoom-out" : "zoom-in",
                      }}
                    />
                  </div>
                  <div className="product-gallery screenshot-style">
                    <Slider {...gallerySettings}>
                      {galleryImages.map((img, index) => (
                        <div key={index} className="screenshot-image-container">
                          <img
                            src={img || "https://via.placeholder.com/80"}
                            alt={
                              product?.name
                                ? `${product.name} ${index + 1}`
                                : `Product ${index + 1}`
                            }
                            className="screenshot-image"
                            onMouseEnter={() => handleImageHover(img)}
                            onClick={() => setMainImage(img)}
                          />
                        </div>
                      ))}
                    </Slider>
                  </div>
                </>
              )}
            </Col>
            <Col xs={24} sm={15} md={15} lg={15} xl={15}>
              {product && (
                <div className="product-container">
                  <h2 className="product-title">
                    Materials: {product.name}{" "}
                    <span>
                      <Tooltip
                        placement="left"
                        title="Minimum Order Quantity: 10 Ton"
                        color="blue"
                        className="Tooltip"
                      >
                        <Button>
                          <FaInfoCircle />
                        </Button>
                      </Tooltip>
                    </span>
                    <br />
                    <span className="sub-title">
                      {product.catName ||
                        "IRON ORE PEBBLES | IRON ORE RAW MATERIALS"}
                    </span>
                  </h2>
                  <span className="rating">
                    <Rate
                      allowHalf
                      defaultValue={product.ratings || 0}
                      disabled
                    />
                  </span>
                  <p>{product.description || "No description available."}</p>
                  <p className="inr">INR (incl. of all taxes):</p>
                  <div className="price-section">
                    <span className="price">
                      ₹{discountedPriceFp.toFixed(2)}
                    </span>{" "}
                    /ton
                    {discountedPriceFp && (
                      <>
                        <span className="original-price">
                          <del>₹{rawPriceFp.toFixed(2)}</del>
                        </span>
                        <span className="discount-badge">
                          {discountPercentFp}% OFF
                        </span>
                      </>
                    )}
                    <div className="input--box">
                      <div
                        className="input--box"
                        style={{
                          display: "flex",
                          gap: "10px",
                          alignItems: "center",
                        }}
                      >
                        <Select
                          showSearch
                          placeholder="Select a quantity"
                          optionFilterProp="label"
                          onChange={onChange}
                          onSearch={onSearch}
                          value={
                            selectedValue ||
                            (isCustom ? "Custom..." : undefined)
                          }
                          style={{ width: 200 }}
                          options={tonOptions}
                        />
                      </div>

                      <div>
                        {isCustom && (
                          <Input
                            placeholder="Enter your required ton"
                            value={customValue}
                            onChange={handleCustomChange}
                            style={{ width: 200 }}
                          />
                        )}
                      </div>
                    </div>
                  </div>

                  <hr style={{ margin: "20px 0" }} />
                  <div className="product_details_btn">
                    <Flex style={{ marginTop: 20 }} gap="small" wrap>
                      <Button className="request--brn">Order A Quote</Button>
                      <Button className="contact--btn">Add to Cart</Button>
                    </Flex>
                  </div>
                </div>
              )}
            </Col>
          </Row>
        </div>
      </Content>

      <AntLayout className="fixed-content">
        <Tabs defaultActiveKey="1" className="description">
          <TabPane tab="Description" key="1">
            <p>{product?.description || "No description available."}</p>
          </TabPane>
          <TabPane tab="Specification" key="2">
            <div className="specs-box">
              <CKEditor
                editor={ClassicEditor}
                data={editorData}
                config={{
                  isReadOnly: true,
                  toolbar: [],
                }}
                onReady={(editor) => {
                  console.log("CKEditor is ready!", editor);
                }}
              />
            </div>
          </TabPane>
          <TabPane tab="Reviews" key="3">
            <div className="reviews-container">
              <Card className="review-card">
                <div className="review-header">
                  <div className="user--name">
                    <Avatar
                      size="large"
                      src="https://i.pravatar.cc/150?img=1"
                    />
                    <div>
                      <h4 className="reviewer-name">Rohit Mehta</h4>
                      <p className="review-text">
                        Great experience! The support team was really responsive
                        and helpful. Would definitely recommend this platform to
                        others.
                      </p>
                    </div>
                  </div>
                  <div>
                    <Rate disabled defaultValue={4} />
                    <p className="review-date">June 20, 2025</p>
                  </div>
                </div>
              </Card>

              <Card className="review-card">
                <div className="review-header">
                  <div className="user--name">
                    <Avatar
                      size="large"
                      src="https://i.pravatar.cc/150?img=1"
                    />
                    <div>
                      <h4 className="reviewer-name">Rohit Mehta</h4>
                      <p className="review-text">
                        Great experience! The support team was really responsive
                        and helpful. Would definitely recommend this platform to
                        others.
                      </p>
                    </div>
                  </div>
                  <div>
                    <Rate disabled defaultValue={4} />
                    <p className="review-date">June 20, 2025</p>
                  </div>
                </div>
              </Card>
            </div>
          </TabPane>
        </Tabs>

        <div className="new--arrivals">
          <h2>Related Producst</h2>
          {relatedProductsLoading ? (
            <div style={{ textAlign: "center", padding: "50px" }}>
              <Spin size="large" />
            </div>
          ) : error && relatedProducts.length === 0 ? (
            <div style={{ color: "red", textAlign: "center" }}>
              {error || "Failed to load related products"}
            </div>
          ) : (
            <Carousel autoplay {...carouselSettings}>
              {relatedProducts.map((item, index) => {
                const rawPrice =
                  parseFloat(item.pricing?.replace(/[₹,]/g, "")) || 0;
                const discountPercent = parseFloat(item.discount) || 0;
                const hasDiscount = discountPercent > 0;
                const discountedPrice = hasDiscount
                  ? rawPrice - rawPrice * (discountPercent / 100)
                  : rawPrice;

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
      </AntLayout>

      <Testimonial />
      <Footer />
    </>
  );
};

export default ProductDetails;
