import axios from "axios";
import React, { useState, useEffect } from "react";
import {
  Carousel,
  Layout as AntLayout,
  Collapse,
  Spin,
  Typography,
  message,
} from "antd";
import coat from "../assets/image/double-coat.png";
import defaultimage from "../assets/image/user-1.png";
import { useNavigate } from "react-router-dom";
const { Text } = Typography;

const testimonial = {
  dots: false,
  infinite: true,
  speed: 500,
  slidesToShow: 2,
  slidesToScroll: 2,
  autoplay: true,
  autoplaySpeed: 3000,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
  ],
};

const Testimonial = () => {
  const onChange = (currentSlide) => {
    // console.log("Slide changed to:", currentSlide);
  };

  const [testimonials, setTestimonials] = useState([]);
  const [loadingTestimonials, setLoadingTestimonials] = useState(true);
  const [errorTestimonials, setErrorTestimonials] = useState(null);
  const [expanded, setExpanded] = useState({}); // 👈 Add state for Read More

  useEffect(() => {
    const fetchTestimonials = async (retries = 3) => {
      try {
        setLoadingTestimonials(true);

        const response = await axios.get("/public/api/testimonials");

        const formattedTestimonials = response.data.map((item) => ({
          id: item.id,
          name: item.name,
          designation: item.designation,
          company: item.company,
          testimonial: item.testimonial,
          image: `http://localhost:5173/src/assets/image/${item.image}`,
        }));

        setTestimonials(formattedTestimonials);
      } catch (err) {
        if (retries > 0) {
          console.warn(
            `Retrying fetchTestimonials... Attempts left: ${retries}`,
          );
          return fetchTestimonials(retries - 1);
        }
        setErrorTestimonials(err.message || "Failed to fetch testimonials");
        message.error("Failed to load testimonials. Please try again later.");
      } finally {
        setLoadingTestimonials(false);
      }
    };

    fetchTestimonials();
  }, []);

  const [faqs, setFaqs] = useState([]);
  const [loadingFaqs, setLoadingFaqs] = useState(true);
  const [errorFaqs, setErrorFaqs] = useState(null);

  useEffect(() => {
    const fetchFaqs = async (retries = 3) => {
      try {
        setLoadingFaqs(true);
        const response = await axios.get("/public/api/fetch-faqs");

        const formattedFaqs = response.data.map((faq) => ({
          key: faq.id.toString(),
          label: faq.question,
          children: <p>{faq.answer}</p>,
        }));

        setFaqs(formattedFaqs);
      } catch (err) {
        if (retries > 0) {
          console.warn(`Retrying fetchFaqs... Attempts left: ${retries}`);
          return fetchFaqs(retries - 1);
        }
        setErrorFaqs(err.message || "Failed to fetch FAQs");
      } finally {
        setLoadingFaqs(false);
      }
    };

    fetchFaqs();
  }, []);

  return (
    <>
      <div className="Collapsible">
        <h2>Frequently Asked Questions</h2>
        <AntLayout className="fixed-content">
          {loadingFaqs ? (
            <Spin />
          ) : errorFaqs ? (
            <Text type="danger">{errorFaqs}</Text>
          ) : (
            <Collapse accordion items={faqs} />
          )}
        </AntLayout>
      </div>

      <AntLayout
        className="fixed-content"
        data-aos-anchor-placement="bottom-bottom"
      >
        <div className="new--arrivals">
          <h2>What Our Customers Say</h2>
          <p className="small--text">
            Mauris ornare tellus et cursus volutpat. Praesent neque justo,
            dapibus id vestibulum nec, accumsan vitae sapien. Curabitur tempus
            tortor sit amet sapien.
          </p>
        </div>

        <div className="testimonials">
          <Carousel afterChange={onChange} {...testimonial}>
            {testimonials.map((item, index) => {
              const wordCount = item.testimonial.split(" ").length;
              const isExpanded = expanded[index];

              const displayText =
                wordCount > 30 && !isExpanded
                  ? item.testimonial.split(" ").slice(0, 16).join(" ") + "..."
                  : item.testimonial;

              return (
                <div className="testimonial--box" key={index}>
                  <img className="coat" src={coat} alt="quote" loading="lazy" />
                  <p>
                    {displayText}{" "}
                    {wordCount > 30 && (
                      <span
                        onClick={() =>
                          setExpanded((prev) => ({
                            ...prev,
                            [index]: !prev[index],
                          }))
                        }
                        style={{
                          color: "#ffffff",
                          cursor: "pointer",
                          marginLeft: 5,
                          fontWeight: 500,
                          textDecoration: "none",
                        }}
                      >
                        {isExpanded ? "Read Less" : "Read More"}
                      </span>
                    )}
                  </p>
                  <div className="user">
                    <img
                      src={item.image || defaultimage}
                      alt={item.name}
                      loading="lazy"
                      onError={(e) => {
                        e.target.onerror = null; // prevent loop
                        e.target.src = defaultimage;
                      }}
                    />
                    <div>
                      <h5>{item.name}</h5>
                      <h6>
                        {item.designation}, {item.company}
                      </h6>
                    </div>
                  </div>
                </div>
              );
            })}
          </Carousel>
        </div>
      </AntLayout>
    </>
  );
};

export default Testimonial;
